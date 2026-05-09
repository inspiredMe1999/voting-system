<?php
    require '../includes/autoload.php';

    $election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;

    $sql = "
        SELECT 
            s.surname, s.othername, 
            p.title AS position, 
            c.image_path, 
            COUNT(v.vote_id) AS vote_count
        FROM candidates c
        JOIN students s ON c.student_id = s.id
        JOIN positions p ON c.position_id = p.position_id
        LEFT JOIN votes v ON v.candidate_id = c.candidate_id
        WHERE c.election_id = $election_id
        GROUP BY c.candidate_id
        ORDER BY vote_count DESC
        LIMIT 10
    ";

    $result = $conn->query($sql);

    $candidates = [];
    $votes = [];
    $images = [];

    while ($row = $result->fetch_assoc()) {
        $full_name = $row['surname'] . ' ' . $row['othername'];
        $label = $full_name . " (" . $row['position'] . ")";
        $candidates[] = $label;
        $votes[] = (int)$row['vote_count'];
        $images[] = $row['image_path'];
    }

    echo json_encode([
        'candidates' => $candidates,
        'votes' => $votes,
        'images' => $images
    ]);

?>