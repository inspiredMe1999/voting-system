<?php
    require '../includes/autoload.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $position_id = intval($_POST['position_id']);
        $title = trim($_POST['title']);
        $max_vote = intval($_POST['max_vote']);

        $stmt = $conn->prepare("UPDATE positions SET title = ?, max_selectable = ? WHERE position_id = ?");
        $stmt->bind_param("sii", $title, $max_vote, $position_id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Position updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update position.']);
        }
    }
?>