<?php
    include "../includes/autoload.php"; // or autoload if needed

    if (!isset($_GET['election_id']) || !is_numeric($_GET['election_id'])) {
        echo "<p class='text-danger'>Invalid election selected.</p>";
        exit;
    }

    $election_id = intval($_GET['election_id']);

    $positions = mysqli_query($conn, "SELECT * FROM positions WHERE election_id = $election_id");

    if (mysqli_num_rows($positions) === 0) {
        echo "<p>No positions or candidates for this election.</p>";
        exit;
    }

    while ($pos = mysqli_fetch_assoc($positions)):
        $position_id = $pos['position_id'];
    ?>
        <div class="position-block">
            <h3><?= htmlspecialchars($pos['title']) ?></h3>
            <div>
                <?php
                    $candidates = mysqli_query($conn,
                    "SELECT 
                        c.*, 
                        COUNT(v.vote_id) AS total_votes, 
                        s.surname, 
                        s.othername, 
                        s.department, 
                        s.level
                        FROM candidates c
                        LEFT JOIN votes v ON c.candidate_id = v.candidate_id
                        JOIN students s ON c.student_id = s.id
                        WHERE c.position_id = $position_id 
                        GROUP BY c.candidate_id
                        ORDER BY total_votes DESC
                    ");

                    if (mysqli_num_rows($candidates) == 0) {
                        echo "<p>No candidates for this position.</p>";
                    } else {
                        $first = true;
                        while ($cand = mysqli_fetch_assoc($candidates)):
                ?>
                <div class="candidate-card <?= $first ? 'winner' : '' ?>">
                    <img src="./admin/uploads/<?= htmlspecialchars($cand['image_path']) ?>" alt="Candidate Image">
                    <div class="details">
                        <h4><?= htmlspecialchars($cand['surname']), " ",htmlspecialchars($cand['othername'])  ?></h4>
                        <p>Department: <?= htmlspecialchars($cand['department']) ?></p>
                        <p>Level: <?= htmlspecialchars($cand['level']) ?></p>
                        <p>Votes: <strong><?= $cand['total_votes'] ?></strong></p>
                        <?php if ($first): ?>
                            <span class="winner-badge"><i class="las la-crown"></i> Winner</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                    $first = false;
                    endwhile;
                    }
                ?>
            </div>
        </div>
    <?php endwhile; ?>