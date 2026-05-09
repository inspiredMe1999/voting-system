<?php
  require '../includes/autoload.php';

  $election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;

  $sql = "
    SELECT 
      DATE_FORMAT(vote_time, '%Y-%m-%d %H:00') AS vote_hour,
      COUNT(*) AS total_votes
    FROM votes
    WHERE election_id = $election_id
    GROUP BY vote_hour
    ORDER BY vote_hour ASC
  ";

  $result = $conn->query($sql);

  $labels = [];
  $data = [];

  while ($row = $result->fetch_assoc()) {
    $labels[] = date('M d, Y H:i A', strtotime($row['vote_hour']));
    $data[] = (int)$row['total_votes'];
  }

  echo json_encode([
    'labels' => $labels,
    'data' => $data
  ]);
?>