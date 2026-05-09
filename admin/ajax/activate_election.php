<?php
    require '../includes/autoload.php'; // DB connection

    if (isset($_POST['election_id'])) {
        $election_id = intval($_POST['election_id']);

        // Step 1: End any election that has passed its end_date
        mysqli_query($conn, "
            UPDATE elections 
            SET status = 'ended' 
            WHERE status = 'active' AND end_date < NOW()
        ");

        // Step 2: Check if the selected election exists
        $check = mysqli_query($conn, "
            SELECT * FROM elections 
            WHERE election_id = $election_id
        ");

        if (mysqli_num_rows($check) === 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Election not found.'
            ]);
            exit;
        }

        $election = mysqli_fetch_assoc($check);

        // Step 3: Prevent activating if election has already ended
        if (strtotime($election['end_date']) <= time()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Cannot activate: this election has already ended.'
            ]);
            exit;
        }

        // Step 4: Prevent if another election is already active
        $ongoing = mysqli_query($conn, "
            SELECT * FROM elections 
            WHERE status = 'active' AND election_id != $election_id
        ");

        if (mysqli_num_rows($ongoing) > 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Cannot activate: another election is currently ongoing.'
            ]);
            exit;
        }

        // Step 5: Set start_date to NOW() if it’s in the future
        if (strtotime($election['start_date']) > time()) {
            mysqli_query($conn, "
                UPDATE elections 
                SET start_date = NOW() 
                WHERE election_id = $election_id
            ");
        }

        // Step 6: Activate the selected election
        $activate = mysqli_query($conn, "
            UPDATE elections 
            SET status = 'active' 
            WHERE election_id = $election_id
        ");

        if ($activate) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Election activated successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to activate election.'
            ]);
        }
    }

?>