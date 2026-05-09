<?php
    // Automatically end any active elections that are past their end_date
    $current_time = date('Y-m-d H:i:s');
    $conn->query("
    UPDATE elections 
    SET status = 'ended' 
    WHERE end_date < NOW() AND status != 'ended'
    ");

    // Activate elections that have reached start_date and are not yet active or ended
    $conn->query("
        UPDATE elections 
        SET status = 'active' 
        WHERE status = 'upcoming' AND start_date <= NOW() AND end_date > NOW()
    ");
    
    // Get the current page from the URL
    $current_page = basename($_SERVER['PHP_SELF'], ".php"); // Get the filename without extension

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Voting System</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
  
    <!-- Fontawesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
    <!-- AOS Links -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body>
   <input type="checkbox" id="menu-toggle">
    <div class="sidebar">
        <div class="side-header">
            <h3>V<span>TS</span></h3>
        </div>
        
        <div class="side-content">
            <div class="profile">
                <div class="profile-img bg-img" style="background-image: url(img/user.png)"></div>
                <h4><?= $_SESSION["surname"], " ", $_SESSION["othername"] ?></h4>
                <small><?= $_SESSION["mat_no"] ?></small>
            </div>

            <div class="side-menu">
                <ul>
                    <li>
                       <a href="index.php" class="<?php echo $current_page == 'index'? 'active': ''; ?>">
                            <span class="las la-tachometer-alt"></span>
                            <small>Dashboard</small>
                       </a>
                    </li>
                    <li>
                       <a href="active_elections.php" class="<?php echo $current_page == 'active_elections'? 'active': ''; ?>">
                            <span class="las la-bolt"></span>
                            <small>Active Elections</small>
                       </a>
                    </li>
                    <?php

                        // Get active election
                        $election_result = mysqli_query($conn, "SELECT election_id FROM elections WHERE status = 'active' LIMIT 1");

                        $election_id = '';
                        if (mysqli_num_rows($election_result) > 0) {
                            $election_row = mysqli_fetch_assoc($election_result);
                            $election_id = $election_row['election_id'];
                        }
                    ?>
                    <li>
                       <a href="cast_vote.php?election_id=<?= encryptor('encrypt', $election_id) ?>" class="<?php echo $current_page == 'cast_vote'? 'active': ''; ?>">
                            <span class="las la-vote-yea"></span>
                            <small>Cast Vote</small>
                        </a>
                    </li>
                    <li>
                       <a href="election_results.php" class="<?php echo $current_page == 'election_results'? 'active': ''; ?>">
                            <span class="las la-chart-bar"></span>
                            <small>Election Result</small>
                        </a>
                    </li>
                    <li>
                       <a href="voting_history.php" class="<?php echo $current_page == 'voting_history'? 'active': ''; ?>">
                            <span class="las la-history"></span>
                            <small>Voting History</small>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        
        <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>
                
                <div class="header-menu">
                    
                    <div class="user">
                        <div class="bg-img" style="background-image: url(img/1.jpeg)"></div>
                        
                        <span class="las la-power-off"></span>
                        <a href="logout.php" style="color: #333;"><span>Logout</span></a>
                    </div>
                </div>
            </div>
        </header>