<?php
  require '../includes/autoload.php';

  if (!isset($_POST['student_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No student ID provided']);
    exit;
  }

  $student_id = intval($_POST['student_id']);
  $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
  $stmt->bind_param("i", $student_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $student = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'student' => $student]);
  } else {
    echo json_encode(['status' => 'error', 'message' => 'Student not found']);
  }