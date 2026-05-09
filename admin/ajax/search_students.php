<?php
    require '../includes/autoload.php';

    $query = $_POST['query'] ?? '';

    $sql = "SELECT id, surname, othername, mat_no FROM students 
            WHERE surname LIKE ? OR othername LIKE ? OR mat_no LIKE ? 
            LIMIT 20";
    $stmt = $conn->prepare($sql);
    $like = '%' . $query . '%';
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode($students);
?>