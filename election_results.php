<?php
    include "includes/autoload.php";

    if (!isset($_SESSION['student_id'])) {
        header("Location: login.php");
        exit;
    }

    include "includes/header.php";

    $ended_elections = mysqli_query($conn, "SELECT * FROM elections WHERE status = 'ended' AND published = 1 ORDER BY end_date DESC"); 
?>
<style>
    main {
        margin-top:50px;
    }
    .position-block {
        margin-top: 20px;
        padding: 15px;
        border-top: 1px solid #ccc;
    }
    .position-block > div {
        display:flex;
        gap:20px;
        flex-wrap: wrap;
    }

    .candidate-card {
        display: flex;
        width:min(100%, 350px);
        align-items: center;
        padding: 20px 10px;
        margin: 10px 0;
        background: #fff;
        border-radius: 6px;
        position: relative;
        box-shadow: 0px 5px 5px -5px rgb(0 0 0 / 10%);
    }

    .candidate-card img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 50%;
        margin-right: 15px;
        border:2px solid gray;
    }

    .candidate-card .details {
        flex: 1;
    }

    .winner {
        border: 2px solid green;
        background-color: #e7fbe7;
    }

    .winner-badge {
        background: green;
        color: white;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 12px;
        position: absolute;
        top: 10px;
        right: 10px;
    }
    .alert-warning {
        background-color: #fff3cd;
        color: #664d03;
    }

    .alert-warning i {
        font-size: 24px;
    }
    .alert {
        margin-top: 10px;
        padding: 18px;
        border-radius: 5px;
    }
    .form-control {
        padding:10px;
        border-radius:10px;
        border:1px solid lightgray
    }
    .details p {
        padding:3px 0;
    }
</style>
<main>
    <div class="page-header">
        <h1>Election Results</h1>
        <small>Home <i class="las la-angle-right"></i> <a href="election_results.php">election results</a></small>
    </div>

    <div class="page-content">
        <?php 
        /* only show concluded election results */
        if (mysqli_num_rows($ended_elections) === 0): ?>
            <div class="alert alert-warning"><i class="las la-exclamation-circle"></i> No concluded elections yet.</div>
        <?php else: ?>
            <label for="election-select">Select Election:</label>
            <select id="election-select" class="form-control">
                <option value="">-- Choose an election --</option>
                <?php while ($election = mysqli_fetch_assoc($ended_elections)): ?>
                    <option value="<?= $election['election_id'] ?>">
                        <?= htmlspecialchars($election['title']) ?> (Ended: <?= date('M d, Y', strtotime($election['end_date'])) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
            <p style="color:gray;padding:10px;">Select an election to view results</p>
            <div id="results-container" style="margin-top: 30px;">
                <!-- AJAX election results will load here -->
            </div>
        <?php endif; ?>
    </div>
</main>
</div>

<script>
    /* Selecting election result to view */
    document.getElementById('election-select').addEventListener('change', function () {
        const electionId = this.value;
        const container = document.getElementById('results-container');

        if (!electionId) {
            container.innerHTML = '';
            return;
        }

        container.innerHTML = '<p>Loading results...</p>';

        fetch('ajax/fetch_election_results.php?election_id=' + electionId)
        .then(res => res.text())
        .then(html => {
            container.innerHTML = html;
        })
        .catch(err => {
            container.innerHTML = '<p class="text-danger">Error loading results.</p>';
            console.error(err);
        });
    });
</script>