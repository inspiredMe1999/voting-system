<?php
    require '../includes/autoload.php';
    header('Content-Type: application/json');

    $student_id = (int) encryptor('decrypt', $_POST['student_id']) ?? null;
    $election_id = (int) encryptor('decrypt', $_POST['election_id']) ?? null;
    $votes = $_POST['votes'] ?? [];

    if (!$student_id || !$election_id || empty($votes)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Missing required fields or no votes submitted.'
        ]);
        exit;
    }

    // Check if election is valid and active
    $check_election = $conn->prepare("SELECT * FROM elections WHERE election_id = ?");
    $check_election->bind_param("i", $election_id);
    $check_election->execute();
    $election = $check_election->get_result()->fetch_assoc();

    if (!$election) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid election.']);
        exit;
    }

    $current_time = date('Y-m-d H:i:s');
    if ($current_time < $election['start_date']) {
        echo json_encode(['status' => 'error', 'message' => 'Voting has not started yet.']);
        exit;
    } elseif ($current_time > $election['end_date']) {
        echo json_encode(['status' => 'error', 'message' => 'Voting has ended.']);
        exit;
    }

    // Check if the student has already voted in this election
    $check_vote = $conn->prepare("SELECT * FROM votes WHERE student_id = ? AND election_id = ?");
    $check_vote->bind_param("ii", $student_id, $election_id);
    $check_vote->execute();
    $result = $check_vote->get_result();

    if ($result->num_rows > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'You have already voted in this election.'
        ]);
        exit;
    }

    // Save votes
    $stmt = $conn->prepare("INSERT INTO votes (student_id, election_id, position_id, candidate_id, vote_time) VALUES (?, ?, ?, ?, NOW())");

    foreach ($votes as $position_id => $candidate_id) {
        $position_id = (int) $position_id;
        $candidate_id = (int) $candidate_id;

        $stmt->bind_param("iiii", $student_id, $election_id, $position_id, $candidate_id);
        $stmt->execute();
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Your votes have been submitted successfully.'
    ]);
    exit;