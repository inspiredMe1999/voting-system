<?php
require 'includes/autoload.php';

if (!isset($_GET['election_id']) || !isset($_SESSION['student_id'])) {
    echo "<p class='error-msg'>Invalid request.</p>";
    exit;
}

$election_id = intval($_GET['election_id']);
$student_id = intval($_SESSION['student_id']);

// Get election title
$election_q = mysqli_query($conn, "SELECT title FROM elections WHERE election_id = $election_id LIMIT 1");
$election = mysqli_fetch_assoc($election_q);
$election_title = $election ? htmlspecialchars($election['title']) : "Election";

echo "<h2>Your Ballot - $election_title</h2>";

$votes_q = mysqli_query($conn, "
  SELECT 
    p.title AS position, 
    s.surname, s.othername, s.department, s.level, 
    c.manifesto, c.image_path
  FROM votes v
  JOIN candidates c ON v.candidate_id = c.candidate_id
  JOIN students s ON c.student_id = s.id
  JOIN positions p ON c.position_id = p.position_id
  WHERE v.election_id = $election_id AND v.student_id = $student_id
");

if (mysqli_num_rows($votes_q) > 0) {
    while ($row = mysqli_fetch_assoc($votes_q)) {
        $full_name = htmlspecialchars($row['surname'] . ' ' . $row['othername']);
        $img_file = "admin/uploads/" . htmlspecialchars($row['image_path']);
        ?>
        <div class="ballot-item">
            <h3><?= htmlspecialchars($row['position']) ?></h3>
            <div class="ballot-card">
                <img src="<?= $img_file ?>" alt="<?= $full_name ?>">
                <div>
                    <strong>Name:</strong> <?= $full_name ?><br>
                    <strong>Department:</strong> <?= htmlspecialchars($row['department']) ?><br>
                    <strong>Level:</strong> <?= htmlspecialchars($row['level']) ?><br>
                    <strong>Manifesto:</strong><br>
                    <p><?= nl2br(htmlspecialchars($row['manifesto'])) ?></p>
                </div>
            </div>
        </div>
        <hr>
        <?php
    }
} else {
    echo "<p>You have not voted in this election.</p>";
}
?>