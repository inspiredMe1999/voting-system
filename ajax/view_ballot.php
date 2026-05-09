<?php
  require '../includes/autoload.php';

  if (isset($_POST['student_id'], $_POST['election_id'])) {
    $student_id = encryptor("decrypt", $_POST['student_id']);
    $election_id = encryptor("decrypt", $_POST['election_id']);

    $positions = mysqli_query($conn, "SELECT * FROM positions WHERE election_id = $election_id ORDER BY title ASC");

    while ($pos = mysqli_fetch_assoc($positions)) {
      $position_id = $pos['position_id'];

      $vote = mysqli_query($conn, "
        SELECT c.*, s.surname, s.othername, s.department
        FROM votes v
        JOIN candidates c ON v.candidate_id = c.candidate_id
        JOIN students s ON c.student_id = s.id
        WHERE v.student_id = $student_id 
          AND v.election_id = $election_id 
          AND c.position_id = $position_id
      ");

      echo "<div style='margin-bottom: 20px;padding:5px'>";
      echo "<strong>" . htmlspecialchars($pos['title']) . ":</strong><br>";

      if ($voted = mysqli_fetch_assoc($vote)) {
        $full_name = $voted['surname'] . ' ' . $voted['othername'];
        $img = 'admin/uploads/' . $voted['image_path'];
        $dept = $voted['department'];
        echo "<div style='display: flex; align-items: center; gap: 10px; margin-top: 15px;'>";
        echo "<img src='" . htmlspecialchars($img) . "' alt='" . htmlspecialchars($full_name) . "' style='width: 40px; height: 40px; border-radius: 50%; object-fit: cover;'>";
        echo "<div><p>" . htmlspecialchars($full_name) . "</p>";
        echo "<p>" . htmlspecialchars($dept) . "</p></div>";
        echo "</div>";
      } else {
        echo "<div style='margin-top: 5px;'>No vote cast for this position.</div>";
      }

      echo "</div><hr>";
    }
  } else {
    echo "Invalid request.";
  }