<?php
  require '../includes/autoload.php';

  // Get election_id from query string
  $election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;
  $data = [];

  // Total Candidates for the selected election
  $q1 = "SELECT COUNT(*) AS total FROM candidates WHERE election_id = $election_id";
  $data['total_candidates'] = mysqli_fetch_assoc(mysqli_query($conn, $q1))['total'] ?? 0;

  // Total Votes for the selected election
  $q2 = "
    SELECT COUNT(*) AS total 
    FROM votes v 
    JOIN candidates c ON v.candidate_id = c.candidate_id 
    WHERE c.election_id = $election_id
  ";
  $data['total_votes'] = mysqli_fetch_assoc(mysqli_query($conn, $q2))['total'] ?? 0;

  // Total Voters (distinct student_ids who voted in that election)
  $q3 = "
    SELECT COUNT(DISTINCT v.student_id) AS total 
    FROM votes v 
    JOIN candidates c ON v.candidate_id = c.candidate_id 
    WHERE c.election_id = $election_id
  ";
  $data['total_voters'] = mysqli_fetch_assoc(mysqli_query($conn, $q3))['total'] ?? 0;

  // Total Positions for the election
  $q4 = "
    SELECT COUNT(DISTINCT p.position_id) AS total 
    FROM positions p 
    JOIN candidates c ON p.position_id = c.position_id 
    WHERE c.election_id = $election_id
  ";
  $data['total_positions'] = mysqli_fetch_assoc(mysqli_query($conn, $q4))['total'] ?? 0;

  // Total Students (global, not filtered)
  $q5 = "SELECT COUNT(*) AS total FROM students";
  $data['total_students'] = mysqli_fetch_assoc(mysqli_query($conn, $q5))['total'] ?? 0;

  // Pending Voters = total_students - total_voters
  $data['pending_voters'] = $data['total_students'] - $data['total_voters'];

  header('Content-Type: application/json');
  echo json_encode($data);