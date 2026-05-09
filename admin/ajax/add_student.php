<?php
    require '../includes/autoload.php'; // update path as needed

    $surname = trim($_POST['surname']);
    $othername = trim($_POST['othername']);
    $sex = trim($_POST['sex']);
    $mat_no = trim($_POST['mat_no']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $level = trim($_POST['level']);

    $student_id = time();

    if (empty($surname) || empty($othername) || empty($sex) || empty($mat_no) || empty($email) || empty($department) || empty($level)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    // Check for duplicate matric number
    $check = $conn->prepare("SELECT * FROM students WHERE mat_no = ?");
    $check->bind_param("s", $mat_no);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Matric number already exists.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO students (student_id, surname, othername, sex, mat_no, email, department, level) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $student_id, $surname, $othername, $sex, $mat_no, $email, $department, $level);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Student added successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add student.']);
    }