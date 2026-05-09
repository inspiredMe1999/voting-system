<?php
    require '../includes/autoload.php';

    $id = (int) $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM announcements WHERE announcement_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "Announcement deleted.";