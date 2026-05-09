<?php
  require '../includes/autoload.php';

  $response = [
    'ongoing' => null,
    'past' => []
  ];

  // 1. Get currently active election (still same)
  $ongoing = $conn->query("SELECT * FROM elections WHERE status = 'active' ORDER BY created_at DESC LIMIT 1");
  if ($ongoing && $ongoing->num_rows > 0) {
    $response['ongoing'] = $ongoing->fetch_assoc();
  }

  // 2. Get most recent ended and published election
  $ended = $conn->query("SELECT * FROM elections WHERE status = 'ended' AND published = 1 ORDER BY created_at DESC LIMIT 1");
  if ($ended && $ended->num_rows > 0) {
    $pastElection = $ended->fetch_assoc();
    $election_id = $pastElection['election_id'];
    $election_title = $pastElection['title'];
    $election_year = date('Y', strtotime($pastElection['created_at']));

    // Fetch candidates grouped by position with vote counts
    $sql = "
      SELECT 
        p.title AS position,
        s.surname,
        s.othername,
        c.image_path,
        c.candidate_id,
        COUNT(v.vote_id) AS vote_count
      FROM candidates c
      JOIN positions p ON c.position_id = p.position_id
      JOIN students s ON c.student_id = s.id
      LEFT JOIN votes v ON v.candidate_id = c.candidate_id
      WHERE c.election_id = ?
      GROUP BY c.candidate_id
      ORDER BY p.title, vote_count DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $election_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $votesByPosition = [];

    // Organize votes per position
    while ($row = $result->fetch_assoc()) {
      $votesByPosition[$row['position']][] = $row;
    }

    $winners = [];

    // For each position, determine winner and percentage
    foreach ($votesByPosition as $position => $candidates) {
      $totalVotes = array_sum(array_column($candidates, 'vote_count'));
      $top = $candidates[0];

      $percentage = $totalVotes > 0 ? round(($top['vote_count'] / $totalVotes) * 100) : 0;

      $winners[] = [
        'position' => $position,
        'winner' => $top['surname'] . ' ' . $top['othername'],
        'image' => $top['image_path'],
        'percentage' => $percentage
      ];
    }

    $response['past'] = [
      'year' => $election_year,
      'title' => $election_title,
      'winners' => $winners
    ];
  }

  echo json_encode($response);
?>