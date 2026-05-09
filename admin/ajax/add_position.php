<?php
    include '../includes/autoload.php'; 
    header('Content-Type: application/json');


    if (empty($_POST['election_id']) || $_POST['election_id'] == 0) {
        echo json_encode(['status' => 'error', 'message' => 'No active election found. Please create an election first.']);
        exit;
    }

    $title = trim($_POST['title'] ?? '');
    $max_vote = intval($_POST['max_vote'] ?? 1);
    $election_id = intval($_POST['election_id'] ?? 0);

    if (empty($title) || $election_id <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'All fields are required.'
        ]);
        exit;
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO positions (election_id, title, max_selectable) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $election_id, $title, $max_vote);

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Position added successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $stmt->error
        ]);
    }

    $stmt->close();
    $conn->close();