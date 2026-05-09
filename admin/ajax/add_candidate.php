<?php
    /*require '../includes/autoload.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $student_id = $_POST['student_id'];
        $position_id = $_POST['position_id'];
        $manifesto = $_POST['manifesto'];

        // Get active election
        $res = mysqli_query($conn, "SELECT election_id FROM elections WHERE status = 'active' LIMIT 1");
        if (mysqli_num_rows($res) == 0) {
            echo json_encode(['status' => 'error', 'message' => 'No active election found.']);
            exit;
        }
        $election_id = mysqli_fetch_assoc($res)['election_id'];

        // Upload image
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image_name = 'candidate_' . time() . '_' . basename($_FILES['image']['name']);
            $target_path = '../uploads/' . $image_name;
            move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Image upload failed']);
            exit;
        }

        // Insert candidate
        $stmt = $conn->prepare("INSERT INTO candidates (student_id, position_id, election_id, manifesto, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiss", $student_id, $position_id, $election_id, $manifesto, $image_name);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Candidate added successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add candidate.']);
        }
    }*/
    
require '../includes/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)$_POST['student_id'];
    $position_id = (int)$_POST['position_id'];
    $manifesto = trim($_POST['manifesto']);

    // Get active election
    $res = mysqli_query($conn, "SELECT election_id FROM elections WHERE status = 'active' LIMIT 1");
    if (mysqli_num_rows($res) == 0) {
        echo json_encode(['status' => 'error', 'message' => 'No active election found.']);
        exit;
    }
    $election_id = (int)mysqli_fetch_assoc($res)['election_id'];

    // Check if candidate already exists in this election for the same position
    $check = mysqli_query($conn, "SELECT * FROM candidates WHERE student_id = $student_id AND election_id = $election_id");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'This student is already a candidate in the ongoing election.']);
        exit;
    }

    // Upload image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = 'candidate_' . time() . '_' . basename($_FILES['image']['name']);
        $target_path = '../uploads/' . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            echo json_encode(['status' => 'error', 'message' => 'Image upload failed.']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Image is required.']);
        exit;
    }

    // Insert candidate
    $stmt = $conn->prepare("INSERT INTO candidates (student_id, position_id, election_id, manifesto, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $student_id, $position_id, $election_id, $manifesto, $image_name);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Candidate added successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add candidate.']);
    }
}

?>