<?php
    require '../includes/autoload.php';

    if (isset($_POST['candidate_id'])) {
        $candidate_id = intval($_POST['candidate_id']);

        $sql = "SELECT c.*, s.surname, s.othername, s.mat_no
                FROM candidates c
                JOIN students s ON c.student_id = s.id
                WHERE c.candidate_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $candidate_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            echo json_encode([
                'candidate_id' => $row['candidate_id'],
                'student_id' => $row['student_id'],
                'student_name' => $row['surname'] . ' ' . $row['othername'] . ' (' . $row['mat_no'] . ')',
                'position_id' => $row['position_id'],
                'manifesto' => $row['manifesto']
            ]);
        } else {
            echo json_encode(['error' => 'Candidate not found']);
        }
    }