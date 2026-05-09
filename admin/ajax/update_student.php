<?php
    require '../includes/autoload.php'; // adjust path if necessary

    $student_id = $_POST['student_id'];
    $surname = trim($_POST['surname']);
    $othername = trim($_POST['othername']);
    $sex = $_POST['sex'];
    $mat_no = trim($_POST['mat_no']);
    $department = trim($_POST['department']);
    $email = trim($_POST['email']);
    $level = trim($_POST['level']);

    // Basic validation
    if (empty($surname) || empty($othername) || empty($sex) || empty($mat_no) || empty($email) || empty($department) || empty($level)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all fields.']);
        exit;
    }

    // Update student
    $stmt = $conn->prepare("UPDATE students SET surname=?, othername=?, sex=?, mat_no=?, email=?, department=?, level=? WHERE student_id=?");
    $stmt->bind_param("sssssssi", $surname, $othername, $sex, $mat_no, $email, $department, $level, $student_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Student updated successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update student.']);
    }