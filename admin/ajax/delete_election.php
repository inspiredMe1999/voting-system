<?php
    require '../includes/autoload.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['election_id'])) {
        $election_id = intval($_POST['election_id']);

        // Step 1: Fetch all candidate images related to this election
        $getImages = $conn->prepare("
            SELECT image_path FROM candidates 
            WHERE election_id = ?
        ");
        $getImages->bind_param("i", $election_id);
        $getImages->execute();
        $result = $getImages->get_result();

        while ($row = $result->fetch_assoc()) {
            $filePath = '../uploads/' . $row['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath); // Delete image
            }
        }

        // Step 2: Optionally delete the candidates first if foreign key constraints exist
        $conn->query("DELETE FROM candidates WHERE election_id = $election_id");

        // Step 3: Delete the election
        $stmt = $conn->prepare("DELETE FROM elections WHERE election_id = ?");
        $stmt->bind_param("i", $election_id);

        if ($stmt->execute()) {
            echo json_encode([
                'status' => 'success', 
                'message' => 'Election and all related data deleted successfully!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Failed to delete election.'
            ]);
        }
    }
?>