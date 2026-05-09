<?php
  require '../includes/autoload.php';

  header('Content-Type: application/json');

  $data = [];

  // Get election_id from GET
  $election_id = isset($_GET['election_id']) ? encryptor('decrypt', $_GET['election_id']) : 0;

  if ($election_id <= 0) {
    echo json_encode(['error' => 'Invalid election ID']);
    exit;
  }

  // Modified SQL to filter by election
  $sql = "
    SELECT 
    p.title AS position,
    s.surname,
    s.othername,
    COUNT(v.vote_id) AS total_votes
    FROM candidates c
    LEFT JOIN votes v ON c.candidate_id = v.candidate_id
    JOIN students s ON c.student_id = s.id
    JOIN positions p ON c.position_id = p.position_id
    WHERE c.election_id = $election_id
    GROUP BY c.candidate_id, p.title, s.surname, s.othername
    ORDER BY p.title ASC, total_votes DESC
  ";

  $result = $conn->query($sql);

  // Group results by position
  $grouped = [];

  while ($row = $result->fetch_assoc()) {
    $position = $row['position'];
    $candidateName = $row['surname'] . ' ' . $row['othername'];
    $votes = (int)$row['total_votes'];

    if (!isset($grouped[$position])) {
      $grouped[$position] = ['position' => $position, 'labels' => [], 'votes' => []];
    }

    $grouped[$position]['labels'][] = $candidateName;
    $grouped[$position]['votes'][] = $votes;
  }

  // Re-index the array for JSON
  $data = array_values($grouped);

  echo json_encode($data);