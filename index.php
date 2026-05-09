<?php
    include "includes/autoload.php";
    if (!isset($_SESSION['student_id'])) {
        header("Location: login.php");
        exit;
    }

    include "includes/header.php";
?>
<style>
    .candidate-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    }    
    .btn {
        border:none;
    }
</style>
<main>
    <div class="dashboard-header">
        <i class="las la-user-alt user-icon"></i>
        <div>
            <div class="welcome">
                <h2>Welcome, <?= $_SESSION["surname"], " ", $_SESSION["othername"] ?></h2>
            </div>
            <div class="navigations">
                <a href=""><i class="fa fa-shop"></i> Home</a> /
                <span>Dashboard</span>
            </div>
        </div>
    </div>
            
    <div class="page-content">
        <?php
            $student_id = $_SESSION['id'] ?? 0;

            $electionSql = "SELECT * FROM elections WHERE status = 'active' ORDER BY start_date DESC LIMIT 1";
            $electionResult = mysqli_query($conn, $electionSql);

            if (mysqli_num_rows($electionResult) > 0) {
                $election = mysqli_fetch_assoc($electionResult);
                $election_id = $election['election_id'];
                date_default_timezone_set('Africa/Lagos'); // or your location
                $startTime = new DateTime($election['start_date']);
                $endTime = new DateTime($election['end_date']);
                $now = new DateTime();

                $status = $election['status'];

                // Format for JS
                $startDateJs = $startTime->format('Y-m-d H:i:s');
                $endDateJs = $endTime->format('Y-m-d H:i:s');

                // Check if student has voted
                $voteSql = "SELECT * FROM votes WHERE student_id = $student_id AND election_id = $election_id";
                $voteResult = mysqli_query($conn, $voteSql);
                $hasVoted = mysqli_num_rows($voteResult) > 0;

                // Get candidates
                $candidatesSql = "SELECT c.*, 
                                    s.surname, s.othername, s.department, 
                                    p.title AS position_title
                            FROM candidates c
                            JOIN students s ON c.student_id = s.id
                            JOIN positions p ON c.position_id = p.position_id
                            WHERE c.election_id = $election_id";

                $candidatesResult = mysqli_query($conn, $candidatesSql);
        ?>  
        <!-- Countdown Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const startDate = new Date("<?= $startDateJs ?>").getTime();
                const endDate = new Date("<?= $endDateJs ?>").getTime();
                const now = new Date().getTime();

                let countdownTarget;
                let labelText;

                if (now < startDate) {
                    countdownTarget = startDate;
                    labelText = "Election starts in:";
                } else if (now >= startDate && now <= endDate) {
                    countdownTarget = endDate;
                    labelText = "Election has started — ends in:";
                } else {
                    countdownTarget = null;
                    labelText = "Election has ended.";
                }

                const countdownEl = document.getElementById('countdown-timer');
                const statusText = document.getElementById('election-status-text');

                if (!countdownTarget) {
                    statusText.innerHTML = labelText;
                    countdownEl.innerHTML = '';
                    return;
                }

                statusText.innerHTML = labelText;

                let x = setInterval(function () {
                    const now = new Date().getTime();
                    const distance = countdownTarget - now;

                    if (distance < 0) {
                        clearInterval(x);
                        location.reload(); // Reload to update election phase automatically
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    countdownEl.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
                }, 1000);
            });
        </script>

        <!-- Election Status -->
        <div class="grid-cards">
            <div class="card">
                <h4><i class="fas fa-bullhorn"></i> Election Status</h4>
                <p id="election-status-text"></p>
                <p id="countdown-timer" style="font-weight: bold; font-size: 18px;">loading...</p>
            </div>
            <div class="card">
                <h4><i class="fas fa-vote-yea"></i> Voting Status</h4>
                <p><?= $hasVoted ? 'You have already voted' : 'You have not voted yet' ?></p>
                <?php if (!$hasVoted && $now >= $startTime && $now <= $endTime): ?>
                    <a href="cast_vote.php?election_id=<?= encryptor("encrypt", $election_id); ?>" class="vote-btn">Vote Now</a>
                <?php else: ?>
                    <button class="vote-btn not-allowed" style="background: lightgray; cursor: not-allowed;" disabled>Vote Now</button>
                <?php endif; ?>
            </div>
            <?php
                // Fetch the next upcoming election
                $sql = "SELECT * FROM elections WHERE start_date > NOW() AND status = 'upcoming' ORDER BY start_date ASC LIMIT 1";
                $e_result = $conn->query($sql);

                if ($e_result->num_rows > 0):
                    $event = $e_result->fetch_assoc();
            ?>
            <div class="card">
                <h4><i class="fas fa-calendar-alt"></i> Upcoming Events</h4>
                <p><?= htmlspecialchars($event['title']) ?>: 
                    <strong><?= date('M d, Y', strtotime($event['start_date'])) ?></strong>
                </p>
                <button class="btn"><i class="fa fa-bell-o"></i> Notify Me</button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Candidate List -->
        <section class="candidate-section">
            <h2 style="margin-bottom: 20px;"><?= $election["title"]; ?> Candidates</h2>
            <div class="candidate-list">
                <?php while ($row = mysqli_fetch_assoc($candidatesResult)): ?>
                    <div class="candidate">
                        <img src="admin/uploads/<?= $row['image_path']?>" alt="Candidate">
                        <div class="candidate-info">
                            <h5><?= htmlspecialchars($row['surname'] . ' ' . $row['othername']) ?></h5>
                            <small>For <?= htmlspecialchars($row['position_title']) ?></small><br>
                            <button class="btn view-manifesto-btn" data-id="<?= encryptor('encrypt', $row['candidate_id']); ?>" id="view-manifesto">View Manifesto</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section class="news">
            <h3><i class="las la-bullhorn"></i> Announcements</h3>
            <?php
                $sql = "SELECT message, title FROM announcements ORDER BY created_at ASC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0): ?>
                    <ul>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <li><b><?= htmlspecialchars($row['title']) ?>: </b><?= htmlspecialchars($row['message']) ?></li>
                        <?php endwhile; ?>
                    </ul>
            <?php else: ?>
                <p>No current announcements.</p>
            <?php endif; ?>
        </section>

        <?php } else { ?>
            <!-- No Active Election -->
            <div class="no-election">
                <h2>No Active Elections</h2>
                <p>There is currently no ongoing election.</p>
                <p>Stay tuned for upcoming events and announcements.</p>
            </div>

            <div class="card-grid">
                <?php
                    // Fetch the next upcoming election
                    $sql = "SELECT * FROM elections WHERE start_date > NOW() AND status = 'upcoming' ORDER BY start_date ASC LIMIT 1";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0):
                        $election = $result->fetch_assoc();
                    ?>
                        <div class="card">
                            <h4><i class="fas fa-calendar-alt"></i> Upcoming Events</h4>
                            <p><?= htmlspecialchars($election['title']) ?>: 
                                <strong><?= date('M d, Y', strtotime($election['start_date'])) ?></strong>
                            </p>
                            <button class="btn"><i class="fa fa-bell-o"></i> Notify Me</button>
                        </div>
                    <?php endif; ?>
        
                <div class="card">
                    <h4><i class="fas fa-user-plus"></i> Want to Contest?</h4>
                    <p>Registration opens soon. Start preparing!</p>
                    <a href="#" class="btn disabled">Register (Coming Soon)</a>
                </div>
            </div>

            <section class="past-results" id="past-results-section" style="display: none;">
            <h3>Previous Election Results</h3>
            <div id="ongoing-election"></div>
            <h4 id="past-election-title"></h4>
            <ul class="results-list" id="past-results-list" style="list-style: none; padding: 0;"></ul>
            </section>

            <section class="news">
                <h3><i class="las la-bullhorn"></i> Announcements</h3>
                <?php
                    $sql = "SELECT message, title FROM announcements ORDER BY created_at ASC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0): ?>
                        <ul>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <li><b><?= htmlspecialchars($row['title']) ?>: </b><?= htmlspecialchars($row['message']) ?></li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>No current announcements.</p>
                    <?php endif; ?>
            </section>
        <?php } ?>
    </div>
  
    <!-- View Manifesto Modal -->
    <div id="manifestoModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Manifesto</h2>
            <p id="manifesto"></p>
        </div>
    </div>
</main>  
</div>
    
<script>

    // Close modal on click of X
    $('#view-manifesto').on('click', function () {
        alert()
        // $('#manifestoModal').fadeOut();
    });

    // Optional: Close modal if clicking outside modal-content
    // $(window).on('click', function (e) {
    //     if ($(e.target).is('#manifestoModal')) {
    //         $('#manifestoModal').fadeOut();
    //     }
    // });

    fetch('ajax/get_past_results.php')
    .then(res => res.json())
    .then(data => {
        const section = document.getElementById('past-results-section');
        const list = document.getElementById('past-results-list');
        const title = document.getElementById('past-election-title');
        const ongoing = document.getElementById('ongoing-election');

        if (data.ongoing) {
            const ongoingText = `<p><strong>${data.ongoing.title}</strong> (${new Date(data.ongoing.created_at).getFullYear()}) is currently ongoing.</p>`;
            ongoing.innerHTML = ongoingText;
        }

        if (data.past && data.past.winners && data.past.winners.length > 0) {
        title.innerText = `${data.past.year} ${data.past.title}`;

        data.past.winners.forEach(winner => {
            const li = document.createElement('li');
            li.style.display = 'flex';
            li.style.alignItems = 'center';
            li.style.marginBottom = '10px';

            li.innerHTML = `
            <img src="admin/uploads/${winner.image}" alt="${winner.winner}" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; object-fit: cover;">
            <span><strong>${winner.position}:</strong> ${winner.winner} (${winner.percentage}%)</span>
            `;

            list.appendChild(li);
        });

        section.style.display = 'block';
        }
    })
    .catch(err => console.error('Error fetching past election results:', err));
  
  
    // $(document).on('click', '.view-manifesto-btn', function () {
    //     alert()
    // const candidateId = $(this).data('id');

    // $.ajax({
    //     url: 'ajax/get_manifesto.php',
    //     method: 'POST',
    //     data: { candidate_id: candidateId },
    //     dataType: 'json',
    //     success: function (res) {
    //     if (res.status === 'success') {
    //         $('#manifesto').text(res.manifesto);
    //         $('#manifestoModal').fadeIn();
    //     } else {
    //         Swal.fire('Error', res.message, 'error');
    //     }
    //     },
    //     error: function () {
    //     Swal.fire('Error', 'Something went wrong fetching manifesto.', 'error');
    //     }
    // });
    // });
</script>
</body>
</html>