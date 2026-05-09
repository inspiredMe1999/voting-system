<?php
  require '../includes/autoload.php';

  $election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;

  // Total students (not election-specific)
  $total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];

  // Students who voted in this election
  $total_voters = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(DISTINCT v.student_id) AS total
    FROM votes v
    JOIN candidates c ON v.candidate_id = c.candidate_id
    WHERE c.election_id = $election_id
  "))['total'];

  $pending_voters = $total_students - $total_voters;

  echo json_encode([
    'voted' => $total_voters,
    'not_voted' => $pending_voters,
    'total' => $total_students
  ]);
?>