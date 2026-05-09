<?php
    require '../includes/autoload.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['position_id'])) {
        $position_id = intval($_POST['position_id']);

        // Check if the position is linked with any candidates
        $check = $conn->prepare("SELECT COUNT(*) FROM candidates WHERE position_id = ?");
        $check->bind_param("i", $position_id);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();
        $check->close();

        if ($count > 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'This position is linked with one or more candidates and cannot be deleted.'
            ]);
            exit;
        }

        // Proceed to delete if not linked
        $stmt = $conn->prepare("DELETE FROM positions WHERE position_id = ?");
        $stmt->bind_param("i", $position_id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Position deleted successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Unable to delete position.']);
        }
    }
?>