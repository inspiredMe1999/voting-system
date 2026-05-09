<?php
    require '../includes/autoload.php';

    if (isset($_POST['student_id'])) {
        $student_id = intval($_POST['student_id']);

        $sql = "SELECT * FROM students WHERE student_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            echo "
                <label>Name:</label>
                <p>{$row['surname']} {$row['othername']}</p>
                <label>Matric No:</label>
                <p>{$row['mat_no']}</p>
                <label>Sex:</label>
                <p>{$row['sex']}</p>
                <label>Department:</label>
                <p>{$row['department']}</p>
                <label>Level:</label>
                <p>{$row['level']}</p>
            ";
        } else {
            echo "<p>Student not found.</p>";
        }
    }
?>