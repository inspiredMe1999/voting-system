<?php
    require '../includes/autoload.php';

    if (isset($_POST['candidate_id'])) {
        $candidate_id = encryptor('decrypt', $_POST['candidate_id']);
        $stmt = $conn->prepare("SELECT manifesto FROM candidates WHERE candidate_id = ?");
        $stmt->bind_param("i", $candidate_id);
        $stmt->execute();
        $stmt->bind_result($manifesto);
        $stmt->fetch();

        echo json_encode([
            'status' => 'success',
            'manifesto' => $manifesto ?: 'No manifesto provided.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Candidate ID missing.'
        ]);
    }