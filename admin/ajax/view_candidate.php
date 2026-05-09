<?php
    require '../includes/autoload.php';

    if (isset($_POST['candidate_id'])) {
        $candidate_id = intval($_POST['candidate_id']);

        $sql = "SELECT c.*, s.surname, s.othername, s.mat_no, p.title AS position
                FROM candidates c
                JOIN students s ON c.student_id = s.id
                JOIN positions p ON c.position_id = p.position_id
                WHERE c.candidate_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $candidate_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (!empty($row['image_path']) && file_exists("../uploads/{$row['image_path']}")) {
                echo "<div class='img'><img src='./uploads/{$row['image_path']}' style='max-width:200px;'></div>";
            }
            echo "
                <label>Name:</label>
                <p>{$row['surname']} {$row['othername']}</p>
                <label>Matric No:</label>
                <p>{$row['mat_no']}</p>
                <label>Position:</label>
                <p>{$row['position']}</p>
                <label>Manifesto:</label>
                <p>{$row['manifesto']}</p>
            ";
        } else {
            echo "<p>Candidate not found.</p>";
        }
    }