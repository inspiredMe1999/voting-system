<?php
    require '../includes/autoload.php';

    $election_id = isset($_GET['election_id']) ? (int) $_GET['election_id'] : 0;

    $sql = "
        SELECT s.department, COUNT(v.vote_id) AS total_votes
        FROM votes v
        JOIN students s ON v.student_id = s.id
        JOIN candidates c ON v.candidate_id = c.candidate_id
        WHERE c.election_id = $election_id
        GROUP BY s.department
        ORDER BY total_votes DESC
    ";

    $result = $conn->query($sql);

    $departments = [];
    $votes = [];

    while ($row = $result->fetch_assoc()) {
        $departments[] = $row['department'];
        $votes[] = (int)$row['total_votes'];
    }

    echo json_encode([
        'departments' => $departments,
        'votes' => $votes
    ]);
?>