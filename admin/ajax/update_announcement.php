<?php
  require '../includes/autoload.php';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['announcement_id']);
    $title = trim($_POST['title']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("UPDATE announcements SET title = ?, message = ? WHERE announcement_id = ?");
    $stmt->bind_param("ssi", $title, $message, $id);

    if ($stmt->execute()) {
      echo "Announcement updated successfully.";
    } else {
      echo "Error updating announcement.";
    }

    $stmt->close();
  }