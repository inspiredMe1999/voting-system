<?php
  require '../includes/autoload.php';

  $id = $_POST['student_id'];

  if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid student ID.']);
    exit;
  }

  $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Student deleted successfully.']);
  } else {
    echo json_encode(['status' => 'error', 'message' => 'Deletion failed.']);
  }