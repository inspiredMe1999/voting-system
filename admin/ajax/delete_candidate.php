<?php
    require '../includes/autoload.php'; // Adjust as needed

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['candidate_id'])) {
        $candidate_id = intval($_POST['candidate_id']);

        // Step 1: Get image_path
        $stmt = $conn->prepare("SELECT image_path FROM candidates WHERE candidate_id = ?");
        $stmt->bind_param("i", $candidate_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $candidate = $result->fetch_assoc();
            $image_path = $candidate['image_path'];

            // Step 2: Delete candidate
            $stmt = $conn->prepare("DELETE FROM candidates WHERE candidate_id = ?");
            $stmt->bind_param("i", $candidate_id);

            if ($stmt->execute()) {
                // Step 3: Delete the image file
                if ($image_path && file_exists("../uploads/" . $image_path)) {
                    unlink("../uploads/" . $image_path);
                }

                echo json_encode(['status' => 'success', 'message' => 'Candidate deleted successfully!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to delete candidate.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Candidate not found.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    }
?>