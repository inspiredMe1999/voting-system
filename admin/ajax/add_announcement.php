<?php
  require '../includes/autoload.php';

  $title = trim($_POST['title']);
  $message = trim($_POST['message']);

  if ($title && $message) {
    $stmt = $conn->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $message);
    $stmt->execute();
    echo "Announcement posted.";
  } else {
    echo "Title and message required.";
  }