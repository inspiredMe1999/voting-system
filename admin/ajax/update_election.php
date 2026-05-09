<?php
    require '../includes/autoload.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $election_id = intval($_POST['election_id']);
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        $stmt = $conn->prepare("
            UPDATE elections 
            SET title = ?, description = ?, start_date = ?, end_date = ? 
            WHERE election_id = ?
        ");
        $stmt->bind_param("ssssi", $title, $description, $start_date, $end_date, $election_id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Election updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update election.']);
        }
    }
?>