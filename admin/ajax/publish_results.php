<?php
    include "../includes/autoload.php";
    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['election_id'])) {
        $election_id = intval($_POST['election_id']);

        $query = mysqli_query($conn, "UPDATE elections SET published = 1 WHERE election_id = $election_id");

        if ($query) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Election results have been published.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to publish results.'
            ]);
        }
        exit;
    }

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request.'
    ]);
    exit;