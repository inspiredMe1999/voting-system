<?php
    require '../includes/autoload.php';

    $election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;

    $sql = "
        SELECT p.title AS position, COUNT(c.candidate_id) AS total_candidates
        FROM positions p
        JOIN candidates c ON p.position_id = c.position_id
        WHERE c.election_id = $election_id
        GROUP BY p.title
        ORDER BY total_candidates DESC
    ";

    $result = $conn->query($sql);

    $positions = [];
    $candidate_counts = [];

    while ($row = $result->fetch_assoc()) {
        $positions[] = $row['position'];
        $candidate_counts[] = (int)$row['total_candidates'];
    }

    echo json_encode([
        'positions' => $positions,
        'candidates' => $candidate_counts
    ]);

?>