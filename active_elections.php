<?php
include "includes/autoload.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

include "includes/header.php";

$student_id = $_SESSION['student_id'];

// Get active election
$election_query = mysqli_query($conn, "SELECT * FROM elections WHERE status = 'active' LIMIT 1");
$election = mysqli_fetch_assoc($election_query);
$has_election = $election ? true : false;
?>
<style>
    main {
        margin-top:50px;
    }
    .election-card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
.election-card h2 {
    padding:15px 0;
}
.election-card p {
    padding:10px;
}
.election-card i {
  font-size: 24px
}
.election-header p {
  padding: 0 10px;
  margin-left: 25px;
  font-size: 12px;
  letter-spacing: 1px;
  color: gray;
}
.countdown-box {
    font-size: 1.2rem;
    margin: 10px 0;
    background-color: #f5f7fa;
    padding:15px;
}

.btn, .view-ballot-btn {
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    display: inline-block;
    margin-top: 10px;
    border:none;
}

.btn-primary, .view-ballot-btn {
    background-color: #0d6efd;
    color: white;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.alert {
    margin-top: 10px;
    padding: 18px;
    border-radius: 5px;
}

.alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
}

.alert-warning {
    background-color: #fff3cd;
    /* background: #fff8e1; */
  border-left: 6px solid #fbbc04;
    color: #664d03;
}

.alert-warning i {
    font-size: 24px;
}

#countdown {
    font-size:26px;
    font-weight:600;
    color: #1b7c2bff;
}

.election-card-ui {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.05);
  padding: 24px;
  margin-bottom: 30px;
  transition: 0.3s ease;
  max-width: 600px;
}

.election-card-ui:hover {
  box-shadow: 0 12px 28px rgba(0,0,0,0.1);
}

.election-card-header h2 {
  font-size: 22px;
  color: #2c3e50;
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.election-dates p {
  margin: 6px 0;
  font-size: 14px;
  color: #555;
  letter-spacing:1px;
}

.election-dates i {
  color: #4a90e2;
  margin-right: 6px;
}

.countdown-section {
  background-color: #f5f7fa;
  padding: 12px 16px;
  border-radius: 10px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 18px 0;
}

.countdown-label {
  font-weight: 600;
  color: #333;
}

.countdown-timer {
  font-weight: bold;
  font-size: 18px;
  color: #e74c3c;
}

.btn-vote {
  background: #4a90e2;
  color: #fff;
  padding: 12px 20px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  display: inline-block;
  transition: background 0.3s;
}

.btn-vote:hover {
  background: #357ab8;
}

.vote-status {
  color: #27ae60;
  background-color: #ecf9f0;
  padding: 10px 16px;
  border-radius: 8px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
}

.btn-view-ballot {
  margin-top: 12px;
  background: #f4f4f4;
  color: #2c3e50;
  padding: 10px 16px;
  border: 1px solid #ccc;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: 0.3s ease;
}

.btn-view-ballot:hover {
  background: #e2e2e2;
}
.progress-container {
    margin-top: 15px;
}

.progress-bar-bg {
    background: #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    height: 12px;
}

.progress-bar-fill {
    background: #28a745;
    height: 100%;
    transition: width 0.4s ease;
}
#countdown {
    background-color: #eaf8fb;
    color: #0c5460;
    font-weight: 600;
    font-size: 1.2rem;
    padding: 6px 12px;
    border-radius: 8px;
    display: inline-block;
}
.tooltip-wrapper {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.tooltip-wrapper .tooltip {
    visibility: hidden;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 5px;
    padding: 6px 10px;
    position: absolute;
    z-index: 1;
    bottom: 125%; /* position above */
    left: 50%;
    transform: translateX(-50%);
    opacity: 0;
    transition: opacity 0.3s;
    white-space: nowrap;
}

.tooltip-wrapper:hover .tooltip {
    visibility: visible;
    opacity: 1;
}

</style>
<main>
    <div class="page-header">
        <h1>Active Elections</h1>
        <small>Home <i class="las la-angle-right"></i> <a href="active_elections.php">active elections</a></small>
    </div>

    <div class="page-content">
        <?php if ($has_election): ?>
            <?php
                $election_id = $election['election_id'];
                $title = htmlspecialchars($election['title']);
                $description = htmlspecialchars($election['description']);
                $now = new DateTime();
                $start_date = new DateTime($election['start_date']);
                $end_date = new DateTime($election['end_date']);

                // Check if student already voted
                $vote_check = mysqli_query($conn, "SELECT * FROM votes WHERE student_id = $student_id AND election_id = $election_id LIMIT 1");
                $has_voted = mysqli_num_rows($vote_check) > 0;
            ?>

            <div class="election-card">
              <div class="election-header">
                  <h2><i class="las la-vote-yea"></i> <?= $title ?></h2>
                  <p><?= nl2br(truncateString($description, 50)) ?></p>
              </div>

              <div class="election-dates">
                  <p><strong><i class="las la-calendar-check"></i> Started:</strong> <?= $start_date->format('M d, Y h:i A') ?></p>
                  <p><strong><i class="las la-calendar-times"></i> Ends:</strong> <?= $end_date->format('M d, Y h:i A') ?></p>
              </div>

              <div class="countdown-box">
                  <strong><i class="las la-clock"></i> Time left:</strong> 
                  <span id="countdown">loading...</span>
              </div>
    
              <?php
                $sql = "
                SELECT
                    (SELECT COUNT(DISTINCT student_id) FROM votes WHERE election_id = $election_id) AS votes_cast,
                    (SELECT COUNT(*) FROM students) AS total_voters
                ";

                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $votes_cast = $row['votes_cast'];
                    $total_voters = max(1, $row['total_voters']); // prevent division by zero
                    $percentage = round((($votes_cast / $total_voters) * 100), 2);
                } else {
                    $votes_cast = 0;
                    $total_voters = 1;
                    $percentage = 0;
                }
              ?> 

              <!-- <div class="progress-container">
                  <label title="<?= $votes_cast ?> out of <?= $total_voters ?> students have voted">
                      <i class="las la-chart-bar"></i>General Participation: <?= $percentage ?>%
                  </label>
                  <div class="progress-bar-bg">
                      <div class="progress-bar-fill"
                          style="width: <?= $percentage ?>%;"
                          title="<?= $votes_cast ?> out of <?= $total_voters ?> students have voted">
                      </div>
                  </div>
              </div> -->
              <div class="progress-container">
                <div class="tooltip-wrapper">
                  <label>
                      <i class="las la-chart-bar"></i> Participation: <?= $percentage ?>%
                  </label>
                  <span class="tooltip"><?= $votes_cast ?> out of <?= $total_voters ?> students</span>
                </div>
                <div class="progress-bar-bg" title="<?= $votes_cast ?> out of <?= $total_voters ?> students have voted">
                    <div class="progress-bar-fill" style="width: <?= $percentage ?>%;"></div>
                </div>
              </div>


              <div class="election-actions">
                  <?php if (!$has_voted): ?>
                    <?php if ($now <= $end_date): ?>
                      <a href="cast_vote.php?election_id=<?= encryptor('encrypt', $election_id) ?>" class="btn btn-primary">
                          <i class="las la-check-circle"></i> Participate Now
                      </a>
                    <?php endif; ?>
                  <?php else: ?>
                      <div class="alert alert-success">
                          <i class="las la-check-double"></i> You have already voted in this election.
                      </div>
                      <button onclick="viewBallot(<?= $student_id ?>, <?= $election_id ?>)" class="btn btn-secondary view-ballot-btn">
                          <i class="las la-eye"></i> View Ballot
                      </button>
                  <?php endif; ?>
              </div>
            </div>
            
            <script>
                // Countdown Timer
                // const endTime = new Date("<?= $end_date->format('Y-m-d H:i:s') ?>").getTime();
                // const countdown = document.getElementById("countdown");

                // const x = setInterval(function () {
                //     const now = new Date().getTime();
                //     const distance = endTime - now;

                //     if (distance < 0) {
                //         clearInterval(x);
                //         countdown.innerHTML = "Election ended";
                //         return;
                //     }

                //     const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                //     const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                //     const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                //     const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                //     countdown.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
                // }, 1000);

                // Countdown Timer with Color Transition
                const endTime = new Date("<?= $end_date->format('Y-m-d H:i:s') ?>").getTime();
                const countdown = document.getElementById("countdown");

                const x = setInterval(function () {
                    const now = new Date().getTime();
                    const distance = endTime - now;

                    if (distance < 0) {
                        clearInterval(x);
                        countdown.innerHTML = "Election ended";
                        countdown.style.color = "#6c757d";
                        countdown.style.background = "#f1f1f1";
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    countdown.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;

                    // Dynamic styling
                    if (distance <= 60000) {
                        // less than 1 minute
                        countdown.style.color = "#dc3545";
                        countdown.style.background = "#f8d7da";
                    } else if (distance <= 300000) {
                        // less than 5 minutes
                        countdown.style.color = "#856404";
                        countdown.style.background = "#fff3cd";
                    } else {
                        // more than 5 minutes
                        countdown.style.color = "#0c5460";
                        countdown.style.background = "#eaf8fb";
                    }
                }, 1000);
                
            </script>
        <?php else: ?>
            <div class="alert alert-warning"><i class="las la-exclamation-circle"></i> No active election at the moment.</div>
        <?php endif; ?>
    </div>

    <!-- Ballot Modal -->
<div id="ballotModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close-btn" onclick="closeBallotModal()">&times;</span>
    <h2 style="padding:10px 0;">Your Ballot</h2>
    <div id="ballotContent">
      <!-- Ballot details will be loaded here -->
    </div>
  </div>
</div>

</main>
<script>
    function viewBallot(studentId, electionId) {
  fetch('ajax/view_ballot.php', {
    method: 'POST',
    body: new URLSearchParams({
      student_id: studentId,
      election_id: electionId
    })
  })
  .then(res => res.text())
  .then(html => {
    document.getElementById('ballotContent').innerHTML = html;
    document.getElementById('ballotModal').style.display = 'flex';
  })
  .catch(() => {
    alert('Could not load ballot. Try again.');
  });
}

function closeBallotModal() {
  document.getElementById('ballotModal').style.display = 'none';
}
</script>