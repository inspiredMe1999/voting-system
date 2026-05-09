<?php
    include "includes/header.php";
    
    $election_q = mysqli_query($conn, "SELECT election_id FROM elections WHERE (NOW() BETWEEN start_date AND end_date) AND status = 'active' LIMIT 1");
    $active_election = mysqli_fetch_assoc($election_q);
    $election_id = $active_election ? $active_election['election_id'] : 0;
?>
<main>
    <div class="page-header">
        <h1>Votes</h1>
        <small>Home <i class="las la-angle-right"></i> <a href="votes.php">votes</a></small>
    </div>
    <div class="page-content">
        <div class="records table-responsive">
            <div class="record-header">
                <div class="add">
                    <form id="reset-votes-form">
                        <input type="hidden" name="election_id" value="<?= $election_id ?>">
                        <button type="submit" class="danger-btn" style="background:red"><i class="las la-sync-alt"></i> reset</button>
                    </form>
                </div>
            </div>
        
            <div class="table">
                <table width="100%" id="votes">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th><span class="las la-sort"></span> POSITION</th>
                            <th><span class="las la-sort"></span> CANDIDATE</th>
                            <th><span class="las la-sort"></span> VOTER</th>
                            <th><span class="las la-sort"></span> ELECTION</th>
                            <!--<th><span class="las la-sort"></span> ACTIONS</th>-->
                        </tr>
                    </thead>
                    <tbody>
                                
                        <?php
                            $sn = 0;
                            $sql = "SELECT 
                                v.vote_id,
                                p.title AS position_title,
                                CONCAT(cs.surname, ' ', cs.othername) AS candidate_name,
                                CONCAT(s.surname, ' ', s.othername) AS voter_name,
                                e.title AS election_title
                                FROM votes v
                                JOIN candidates c ON v.candidate_id = c.candidate_id
                                JOIN students cs ON c.student_id = cs.id
                                JOIN positions p ON v.position_id = p.position_id
                                JOIN students s ON v.student_id = s.id
                                JOIN elections e ON v.election_id = e.election_id
                                ORDER BY v.vote_id DESC";

                            $result = mysqli_query($conn, $sql);

                            //if (mysqli_num_rows($result) > 0):
                                while($row = mysqli_fetch_assoc($result)):
                                    $sn++;
                        ?>
                        <tr>
                            <td>#<?= $sn; ?></td>
                            <td><?= htmlspecialchars($row['position_title']) ?></td>
                            <td><?= htmlspecialchars($row['candidate_name']) ?></td>
                            <td><?= htmlspecialchars($row['voter_name']) ?></td>
                            <td><?= htmlspecialchars($row['election_title']) ?></td>
                            <!--<td>
                                <div class="actions">
                                <span class="las la-edit" title="Edit"></span>
                                    <span class="las la-eye" title="View"></span>
                                    <span class="las la-trash" title="Delete"></span>
                                </div>
                            </td>-->
                        </tr>
                        <?php
                            endwhile;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
      $('#votes').DataTable();
    });
    
    // reseting all votes for active election
    document.getElementById('reset-votes-form').addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "This will remove all votes for current active election.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e3342f",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, reset it!"
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData(this);
                fetch('ajax/reset_votes.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                    icon: data.status,
                    title: data.message,
                    timer: 3000,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false
                    });
                    setTimeout(() => location.reload(), 2000);
                });
            }
        });
    });
</script>   

</body>
</html>