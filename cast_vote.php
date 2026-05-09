<?php
  require 'includes/autoload.php';

  if (!isset($_SESSION['student_id'])) {
      header("Location: login.php");
      exit;
  }

  $student_id = $_SESSION['id'] ?? null;
  $election_id = (int) encryptor("decrypt", $_GET['election_id']) ?? null;

  if (!$student_id || !$election_id) {
    header("Location: index.php");
    exit;
  }

  // Check if elections table is empty
  $election_check = $conn->query("SELECT * FROM elections");
  if ($election_check->num_rows === 0) {
    $no_election = true;
  } else {
    $no_election = false;

    // Get election
    $check_election = $conn->prepare("SELECT * FROM elections WHERE election_id = ?");
    $check_election->bind_param("i", $election_id);
    $check_election->execute();
    $election_result = $check_election->get_result();

    if ($election_result->num_rows === 0) {
        header("Location: index.php");
        exit;
    }

    date_default_timezone_set('Africa/Lagos'); // or your location

    $election = $election_result->fetch_assoc();
    $start_date = new DateTime($election['start_date']);
    $end_date = new DateTime($election['end_date']);
    $now = new DateTime();

    $election_status = '';
    if ($now < $start_date) {
        $election_status = 'upcoming';
    } elseif ($now >= $start_date && $now <= $end_date) {
        $election_status = 'active';
    } else {
        $election_status = 'ended';
    }

    $positions = mysqli_query($conn, "SELECT * FROM positions ORDER BY title ASC");
  }
  include "includes/header.php";
?>
<style>
  main {
    margin-top:50px
  }
  #voting-form {
    background: white;
    padding:15px
  }
  .status-msg {
    text-align: center;
    padding: 15px;
    font-weight: bold;
    border-radius: 8px;
    margin-bottom: 20px;
  }
  .upcoming {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
  }
  .ended {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
  }
  .active-voting {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
  }
  .position-block {
    margin-bottom: 40px;
    padding: 20px;
    background: #f1f4f9;
    ;
    width:100%;
    /* overflow: auto; */
  }
  .position-block h3 {
    color: #555;
    margin-bottom: 20px;
  }
  .candidates {
    display: flex;
    align-items:center;
    /* justify-content:center; */
    /* flex-direction: column; */
    gap: 15px;
    flex-wrap:wrap;

  }
  .candidate-card {
    min-width:335px;
    display: flex;
    background: #fff;
    box-shadow: 3px 5px 5px -5px rgb(0 0 0 / 10%);
    border-radius: 8px;
    padding: 15px;
    cursor: pointer;
    align-items: center;
    /* border: 1px solid #ddd; */
    transition: background 0.3s;
  }

  /* .candidate-card:hover {
    background: #eef3f9;
  } */
  .candidate-card input[type="radio"] {
    margin-right: 15px;
    transform: scale(1.4);
    accent-color: #155724;
  }
  .candidate-info {
    display: flex;
    align-items: center;
    gap: 15px;
  }
  .candidate-img {
    width: 70px;
    height: 70px;
    border-radius: 70px;
    display:flex;
    align-items:center;
    justify-content:center;
    border: 2px solid gray;
  }
  .candidate-img img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
  }
  .details {
    display: flex;
    flex-direction: column;
  }
  .details h4 {
    letter-spacing:1px;
  }
  .details p {
    margin:5px;
  }
  .manifesto {
    margin: 5px 0 0;
    color: #555;
    font-size: 14px;
  }
  .submit-btn {
    /* width: 100%; */
    padding: 12px;
    background: #007bff;
    color: white;
    border: none;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 20px;
    display:inline-block;
  }
  .submit-btn:hover {
    background: #0056b3;
  }
  .no-candidates {
    color: #999;
    font-style: italic;
  }
  .voted-message {
    text-align: center;
    padding: 2rem;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    margin: 2rem auto;
    max-width: 600px;
  }

  .voted-img {
    max-width: 150px;
    margin-bottom: 1rem;
  }

  .view-ballot-btn {
    display: inline-block;
    margin-top: 1rem;
    padding: 10px 20px;
    background-color: var(--main-color);
    color: white;
    border: none;
    font-weight: bold;
    border-radius: 5px;
    transition: background-color 0.3s ease;
  }

  .view-ballot-btn:hover {
    background-color:#1b43f3;
  }

  @media only screen and (max-width: 768px) {
      .candidate-card {
          min-width:260px;
    }
  }
  .candidate-card.selected {
    border: 3px solid #155724;
      background-color: #c3e6cb;
  }
</style>

<main>
  <div class="page-header">
    <h1>Cast Your Vote</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="cast_vote.php?election_id=<?= encryptor('encrypt', $election_id) ?>">cast vote</a></small>
  </div>

  <div class="page-content">
    <?php
      $has_voted = false;

      if (isset($student_id, $election_id)) {
        $vote_check = mysqli_query($conn, "SELECT * FROM votes WHERE student_id = $student_id AND election_id = $election_id LIMIT 1");
        $has_voted = mysqli_num_rows($vote_check) > 0;
      }
    ?>
    <?php if ($no_election): ?>
      <p class="error-msg">No election is currently available.</p>

    <?php elseif ($has_voted): ?>
      <div class="voted-message">
        <h3>You have already voted in this election.</h3>
        <img src="img/voted.jpeg" alt="Already Voted" class="voted-img">
        <p>Thank you for participating in the democratic process!</p>
        
        <button onclick="viewBallot('<?= encryptor('encrypt', $student_id) ?>', '<?= encryptor('encrypt', $election_id) ?>')" class="view-ballot-btn">View Ballot</button>
      </div>

    <?php elseif ($election_status === 'upcoming'): ?>
      <div class="status-msg upcoming">
        Voting has not started yet. Starts on <?= $start_date->format('M d, Y h:i A') ?>
        
      </div>

    <?php elseif ($election_status === 'ended'): ?>
      <div class="status-msg ended">
        <i class="las la-flag-checkered"></i> Voting has ended. Thanks for participating.
      </div>

    <?php elseif ($election_status === 'active'): ?>
      <div class="status-msg active-voting">
        <p>Voting is currently active.</p> 
        <p>Ends on <?= $end_date->format('M d, Y h:i A') ?></p>
      </div>
    
      <div class="vote-note" style="background: #fff3cd; border-left: 5px solid #ffc107;line-height:1.6; padding: 15px; margin-bottom: 20px; border-radius: 5px;letter-spacing:1px">
        <strong>Note:</strong> Select your preferred candidate and then click on the submit button to vote. You can only vote once and must atleat select and vote one(1) candidate in any position and also you may decide not to vote in a particular election position. Make sure you review your selections carefully before submitting.
      </div>
  
      <form id="voting-form">
      <input type="hidden" name="student_id" value="<?= encryptor('encrypt', $student_id) ?>">
      <input type="hidden" name="election_id" value="<?= encryptor('encrypt', $election_id) ?>">

      <?php
      $positions = mysqli_query($conn, "SELECT * FROM positions WHERE election_id = $election_id ORDER BY title ASC");
      while ($pos = mysqli_fetch_assoc($positions)): ?>
        <div class="position-block">
          <h3><?= htmlspecialchars($pos['title']) ?></h3>

          <div class="candidates">
            <?php
            $position_id = $pos['position_id'];
            $candidates = mysqli_query($conn, "
              SELECT c.*, s.surname, s.othername, s.department, s.level, s.id AS student_id 
              FROM candidates c 
              JOIN students s ON c.student_id = s.id 
              WHERE c.position_id = $position_id AND c.election_id = $election_id
            ");

            if (mysqli_num_rows($candidates) > 0):
              while ($cand = mysqli_fetch_assoc($candidates)):
                $full_name = $cand['surname'] . ' ' . $cand['othername'];
                $img_file = "admin/uploads/" . $cand['image_path'];
            ?>
              <label class="candidate-card">
                <input type="radio" name="votes[<?= $position_id ?>]" value="<?= $cand['candidate_id'] ?>">
                <div class="candidate-info">
                  <div class="candidate-img">

                    <img src="<?= $img_file ?>" alt="<?= $full_name ?>">
                  </div>
                  <div class="details">
                    <h4><?= htmlspecialchars($full_name) ?></h4>
                    <p><?= htmlspecialchars(ucfirst($cand['department'])) ?></p>
                    <p><?= htmlspecialchars(strtoupper($cand['level'])) ?></p>
                    <!-- <p class="manifesto"><?= nl2br(htmlspecialchars($cand['manifesto'])) ?></p> -->
                  </div>
                </div>
              </label>
            <?php endwhile; else: ?>
              <p class="no-candidates">No candidates available.</p>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>

      <button type="submit" class="submit-btn">Submit Vote</button>
      </form>
    <?php endif; ?>
  </div>

  <!-- Ballot Modal -->
  <div id="ballotModal" class="modal" style="display:none;">
    <div class="modal-content">
      <span class="close-btn" onclick="closeBallotModal()">&times;</span>
      <h2>Your Ballot</h2>
      <div id="ballotContent">
        <!-- Ballot details will be loaded here -->
      </div>
    </div>
  </div>
</main>
</div>

<script>
  /* Submitting Vote form */
  document.getElementById('voting-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to change your vote later!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#aaa',
      confirmButtonText: 'Yes, submit my vote'
    }).then((result) => {
      if (result.isConfirmed) {
        fetch('ajax/process_vote.php', {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(data => {
          Swal.fire({
            icon: data.status,
            title: data.message,
            timer: 3000,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
          });

          if (data.status === 'success') {
            form.reset();
            setTimeout(() => location.reload(), 2000);
          }
        })
        .catch(() => {
          Swal.fire({
            icon: 'error',
            title: 'An error occurred',
            toast: true,
            timer: 3000,
            position: 'top-end',
            showConfirmButton: false
          });
        });
      }
    });
  });

  /* Viewing ballot after voting */
  function viewBallot(studentId, electionId) {
    //alert(studentId)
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

  /* Closing Ballot */
  function closeBallotModal() {
    document.getElementById('ballotModal').style.display = 'none';
  }

  /* Highlighting selected candidate to vote */
  document.querySelectorAll('input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
      const groupName = radio.name; // e.g., votes[1], votes[2], etc.
      
      // Find all radios in the same group
      document.querySelectorAll(`input[name="${CSS.escape(groupName)}"]`).forEach(r => {
        const card = r.closest('.candidate-card');
        if (card) card.classList.remove('selected');
      });

      // Add .selected to the currently checked one
      const selectedCard = radio.closest('.candidate-card');
      if (radio.checked && selectedCard) {
        selectedCard.classList.add('selected');
      }
    });
  });

</script>
</body>
</html>