<?php
    require '../includes/autoload.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['election_id'])) {
        $election_id = intval($_POST['election_id']);

        // Delete all votes for that election
        $delete = mysqli_query($conn, "DELETE FROM votes WHERE election_id = $election_id");

        if ($delete) {
            echo json_encode(['status' => 'success', 'message' => 'Votes reset successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to reset votes.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    }