<?php
    require '../includes/autoload.php';

    $response = ['status' => 'error', 'message' => 'An unexpected error occurred.'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $candidate_id = intval($_POST['candidate_id']);
        $student_id = intval($_POST['student_id']);
        $position_id = intval($_POST['position_id']);
        $manifesto = trim($_POST['manifesto']);

        // Handle image upload
        $image_path = '';
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = 'candidate_' . time() . '.' . $ext;
            $destination = '../uploads/' . $image_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_path = $image_name;
            } else {
                $response['message'] = 'Image upload failed.';
                echo json_encode($response);
                exit;
            }
        }

        if ($image_path) {
            $sql = "UPDATE candidates SET student_id = ?, position_id = ?, manifesto = ?, image_path = ? WHERE candidate_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissi", $student_id, $position_id, $manifesto, $image_path, $candidate_id);
        } else {
            $sql = "UPDATE candidates SET student_id = ?, position_id = ?, manifesto = ? WHERE candidate_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iisi", $student_id, $position_id, $manifesto, $candidate_id);
        }

        if ($stmt->execute()) {
            $response['status'] = 'success';
            $response['message'] = 'Candidate updated successfully.';
        } else {
            $response['message'] = 'Failed to update candidate.';
        }
    }

    echo json_encode($response);