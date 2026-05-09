<?php
  require '../includes/autoload.php';

  $title = trim($_POST['title']);
  $description = trim($_POST['description']);
  $start_date = $_POST['start_date'];
  $end_date = $_POST['end_date'];

  if (!$title || !$description || !$start_date || !$end_date) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit;
  }

  if (strtotime($start_date) >= strtotime($end_date)) {
    echo json_encode(['status' => 'error', 'message' => 'End date must be after start date']);
    exit;
  }

  // Determine the intended status
  $now = date('Y-m-d H:i:s');
  $status = 'upcoming';
  if ($start_date <= $now && $end_date > $now) {
    $status = 'active';
  } elseif ($end_date <= $now) {
    $status = 'ended';
  }

  // Check if an active election already exists
  if ($status === 'active') {
    $check = $conn->query("SELECT COUNT(*) AS total FROM elections WHERE status = 'active'");
    $row = $check->fetch_assoc();
    if ($row['total'] > 0) {
      echo json_encode(['status' => 'error', 'message' => 'An active election already exists. You cannot create another one now.']);
      exit;
    }
  }

  $sql = "INSERT INTO elections (title, description, status, start_date, end_date) VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssss", $title, $description, $status, $start_date, $end_date);

  if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Election added successfully']);
  } else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to add election']);
  }