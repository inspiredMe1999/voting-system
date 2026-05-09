<?php
/*require '../includes/autoload.php';

$student_id = $_SESSION['id'] ?? null;

if (!$student_id) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// Votes by position
$pos_query = "SELECT p.title AS position_name, COUNT(*) AS votes
              FROM votes v
              JOIN positions p ON v.position_id = p.position_id
              WHERE v.student_id = ?
              GROUP BY v.position_id";

$stmt1 = $conn->prepare($pos_query);
$stmt1->bind_param("i", $student_id);
$stmt1->execute();
$res1 = $stmt1->get_result();

$positions = [];
$posVotes = [];
while ($row = $res1->fetch_assoc()) {
    $positions[] = $row['position_name'];
    $posVotes[] = $row['votes'];
}

// Votes by candidate
$can_query = "SELECT CONCAT(s.surname, ' ', s.othername) AS candidate_name, COUNT(*) AS votes
              FROM votes v
              JOIN candidates c ON v.candidate_id = c.candidate_id
              JOIN students s ON c.student_id = s.id
              WHERE v.student_id = ?
              GROUP BY v.candidate_id";

$stmt2 = $conn->prepare($can_query);
$stmt2->bind_param("i", $student_id);
$stmt2->execute();
$res2 = $stmt2->get_result();

$candidates = [];
$canVotes = [];
while ($row = $res2->fetch_assoc()) {
    $candidates[] = $row['candidate_name'];
    $canVotes[] = $row['votes'];
}

echo json_encode([
    'status' => 'success',
    'positions' => $positions,
    'posVotes' => $posVotes,
    'candidates' => $candidates,
    'canVotes' => $canVotes
]);*/

/*require '../includes/autoload.php';
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$student_id = $_SESSION['id'];
$data = [];

// Step 1: Get elections the student has voted in
$electionRes = mysqli_query($conn, "
    SELECT DISTINCT e.election_id, e.title, e.description
    FROM votes v
    JOIN elections e ON v.election_id = e.election_id
    WHERE v.student_id = $student_id
    ORDER BY e.start_date DESC
");

while ($election = mysqli_fetch_assoc($electionRes)) {
    $election_id = $election['election_id'];
    
    // Get votes cast by this student in this election
    $votesRes = mysqli_query($conn, "
        SELECT 
            p.title AS position,
            CONCAT(s.surname, ' ', s.othername) AS candidate_name
        FROM votes v
        JOIN positions p ON v.position_id = p.position_id
        JOIN candidates c ON v.candidate_id = c.candidate_id
        JOIN students s ON c.student_id = s.id
        WHERE v.student_id = $student_id AND v.election_id = $election_id
    ");

    $positions = [];
    $candidates = [];

    while ($vote = mysqli_fetch_assoc($votesRes)) {
        $positions[] = $vote['position'];
        $candidates[] = $vote['candidate_name'];
    }

    $data[] = [
        'election_id' => $election_id,
        'title' => $election['title'],
        'description' => $election['description'],
        'positions' => $positions,
        'candidates' => $candidates
    ];
}

echo json_encode([
    'status' => 'success',
    'history' => $data
]);*/

require '../includes/autoload.php';
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$student_id = $_SESSION['id'];
$data = [];

// Only ended elections the student participated in
$electionRes = mysqli_query($conn, "
    SELECT DISTINCT e.election_id, e.title, e.description
    FROM votes v
    JOIN elections e ON v.election_id = e.election_id
    WHERE v.student_id = $student_id AND e.status = 'ended'
    ORDER BY e.end_date DESC
");

while ($election = mysqli_fetch_assoc($electionRes)) {
    $election_id = $election['election_id'];
    
    // Get positions and candidates voted for in this election
    $votesRes = mysqli_query($conn, "
        SELECT 
            p.title AS position,
            CONCAT(s.surname, ' ', s.othername) AS candidate_name
        FROM votes v
        JOIN positions p ON v.position_id = p.position_id
        JOIN candidates c ON v.candidate_id = c.candidate_id
        JOIN students s ON c.student_id = s.id
        WHERE v.student_id = $student_id AND v.election_id = $election_id
    ");

    $positions = [];
    $candidates = [];

    while ($vote = mysqli_fetch_assoc($votesRes)) {
        $positions[] = $vote['position'];
        $candidates[] = $vote['candidate_name'];
    }

    $data[] = [
        'election_id' => $election_id,
        'title' => $election['title'],
        'description' => $election['description'],
        'positions' => $positions,
        'candidates' => $candidates
    ];
}

echo json_encode([
    'status' => 'success',
    'history' => $data
]);