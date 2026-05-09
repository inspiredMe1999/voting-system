<?php
    include "autoload.php";
        
    // Get the current page from the URL
    $current_page = basename($_SERVER['PHP_SELF'], ".php"); // Get the filename without extension

    if(!isset($_SESSION["admin"])){
        header("location: admin_login.php");
        exit;
    }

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
            <title>Modern Admin Dashboard</title>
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
            
            <!-- DataTables CSS -->
            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"> 
            <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css"> 
            <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
            <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> 
            
            <!-- Select2 CSS -->
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

            <!-- Select2 JS -->
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

            <link rel="stylesheet" href="./css/style.css">
        </head>
    <body>
        <input type="checkbox" id="menu-toggle">
        <div class="sidebar">
            <div class="side-header">
                <h3>V<span>TS</span></h3>
            </div>
        
            <div class="side-content">
                <div class="profile">
                    <div class="profile-img bg-img" style="background-image: url(../img/user.png)"></div>
                    <h4><?= ucfirst($_SESSION["admin"]) ?></h4>
                    <small>Administrator</small>
                </div>

                <div class="side-menu">
                    <ul>
                        <p>REPORTS</p>
                        <li>
                            <a href="index.php" class="<?php echo $current_page == 'index'? 'active': ''; ?>">
                                    <span class="las la-tachometer-alt"></span>
                                    <small>Dashboard</small>
                                </a>
                        </li>
                        <li>
                            <a href="votes.php" class="<?php echo $current_page == 'votes'? 'active': ''; ?>">
                                    <span class="las la-vote-yea"></span>
                                    <small>Votes</small>
                                </a>
                        </li>
                        <li>
                            <a href="votes_analysis.php" class="<?php echo $current_page == 'votes_analysis'? 'active': ''; ?>">
                                    <span class="las la-chart-bar"></span>
                                    <small>Votes Analysis</small>
                                </a>
                        </li>
                        <p>MANAGE</p>
                        <li>
                            <a href="elections.php" class="<?php echo $current_page == 'elections'? 'active': ''; ?>">
                                    <span class="las la-bullhorn"></span>
                                    <small>Elections</small>
                                </a>
                        </li>
                        <li>
                            <a href="voters.php" class="<?php echo $current_page == 'voters'? 'active': ''; ?>">
                                    <span class="las la-users"></span>
                                    <small>Voters</small>
                                </a>
                        </li>
                        <li>
                            <a href="positions.php" class="<?php echo $current_page == 'positions'? 'active': ''; ?>">
                                    <span class="las la-briefcase"></span>
                                    <small>Positions</small>
                                </a>
                        </li>
                        <li>
                            <a href="candidates.php" class="<?php echo $current_page == 'candidates'? 'active': ''; ?>">
                                    <span class="las la-user-tie"></span>
                                    <small>Candidates</small>
                                </a>
                        </li>
                        <li>
                            <a href="announcements.php" class="<?php echo $current_page == 'announcements'? 'active': ''; ?>">
                                    <span class="las la-bullhorn"></span>
                                    <small>Announcements</small>
                                </a>
                        </li>
                        <p>SETTINGS</p>
                        <li>
                            <a href="">
                                    <span class="las la-cog"></span>
                                    <small>Settings</small>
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
                            <div class="bg-img" style="background-image: url(../img/user.png)"></div>
                            
                            <span class="las la-power-off"></span>
                            <a href="logout.php" style="color: #333;"><span>Logout</span></a>
                        </div>
                    </div>
                </div>
            </header>