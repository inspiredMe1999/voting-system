<?php
    include "includes/header.php";
    
?>
<main>
    <div class="page-header">
        <h1>Positions</h1>
        <small>Home <i class="las la-angle-right"></i> <a href="positions.php">positions</a></small>
    </div>

    <div class="page-content">
        <div class="records table-responsive">
            <div class="record-header">
                <div class="add">
                    <!-- Trigger Button -->
                    <button id="openModalBtn"><i class="fa fa-plus"></i> New</button>
                </div>
            </div>  
            <div class="table">
                <table width="100%" id="positions">
                    <thead>
                        <tr>
                        <th>S/N</th>
                        <th><span class="las la-sort"></span> POSITION</th>
                        <th><span class="las la-sort"></span> ELECTION</th>
                        <th><span class="las la-sort"></span> MAX SELECTABLE</th>
                        <th><span class="las la-sort"></span> ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sn = 0;
                            $sql = "SELECT positions.*, elections.title AS election_title 
                                    FROM positions 
                                    INNER JOIN elections ON positions.election_id = elections.election_id 
                                    ORDER BY position_id DESC";
                            $result = mysqli_query($conn, $sql);

                            //if (mysqli_num_rows($result) > 0):
                            while ($row = mysqli_fetch_assoc($result)):
                                $sn++;
                        ?>
                        <tr>
                            <td><?= $sn; ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['election_title']) ?></td>
                            <td><?= htmlspecialchars($row['max_selectable']) ?></td>
                            <td>
                                <div class="actions">
                                    <span class="edit-position-btn" style="background:var(--main-color)" 
                                        data-id="<?= $row['position_id'] ?>" 
                                        data-title="<?= htmlspecialchars($row['title']) ?>" 
                                        data-max="<?= $row['max_selectable'] ?>">
                                        <i class="las la-edit"></i> Edit
                                    </span>
                                    <span onclick="deletePosition(<?= $row['position_id'] ?>)" style="background:#e64f4f">
                                        <i class="las la-trash-alt"></i> Delete
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Structure -->
    <div id="customModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Add New Position</h2>
            <form id="positionForm">
                <?php
                    // Get latest active election
                    $sql = "SELECT election_id FROM elections WHERE status = 'active' ORDER BY election_id DESC LIMIT 1";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                    $election_id = $row['election_id'] ?? 0;
                ?>
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>

                <label for="max_vote">Maximum vote:</label>
                <input type="number" id="max_vote" name="max_vote" value="1" required>
                <input type="hidden" name="election_id" value="<?= $election_id ?>">

                <div class="form-actions">
                    <button type="button" class="cancel-btn"><i class="las la-times"></i> Cancel</button>
                    <button type="submit" class="save-btn"><i class="las la-file"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Edit Position Modal -->
    <div id="editPositionModal" class="modal">
        <div class="modal-content">
            <h2>Edit Position</h2>
            <form id="editPositionForm">
                <input type="hidden" id="edit_position_id" name="position_id">

                <label for="edit_title">Title:</label>
                <input type="text" id="edit_title" name="title" required>

                <label for="edit_max_vote">Maximum vote:</label>
                <input type="number" id="edit_max_vote" name="max_vote" required>

                <div class="form-actions">
                    <button type="button" class="cancel-btn"><i class="las la-times"></i> Cancel</button>
                    <button type="submit" class="save-btn"><i class="las la-file"></i> Save changes</button>
                </div>
            </form>
        </div>
    </div>
</main>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
      $('#positions').DataTable();
    });

    // Open modal
    document.getElementById("openModalBtn").addEventListener("click", function () {
        document.getElementById("customModal").style.display = "block";
    });

    // Close modal via (X)
    document.querySelector(".close-btn").addEventListener("click", function () {
        document.getElementById("customModal").style.display = "none";
    });

    // Close modal via Cancel button
    document.querySelector(".cancel-btn").addEventListener("click", function () {
        document.getElementById("customModal").style.display = "none";
    });

    // Close modal when clicking outside of modal content
    window.addEventListener("click", function (event) {
        const modal = document.getElementById("customModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    });
    
    document.getElementById('positionForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        fetch('ajax/add_position.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: data.status,
                title: data.message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            if (data.status === 'success') {
                form.reset();
                // Optionally reload the table or list dynamically here
                setTimeout(() => location.reload(), 3000);
            }
        })
        .catch(err => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'An error occurred',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        });
    });

    // Open edit modal and populate data
    document.querySelectorAll('.edit-position-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const title = this.dataset.title;
            const max = this.dataset.max;

            document.getElementById('edit_position_id').value = id;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_max_vote').value = max;

            document.getElementById('editPositionModal').style.display = 'block';
        });
    });

    // Close edit modal when clicking outside or cancel
    document.querySelector('#editPositionModal .cancel-btn').onclick = function () {
        document.getElementById('editPositionModal').style.display = 'none';
    };

    window.onclick = function (e) {
        if (e.target === document.getElementById('editPositionModal')) {
            document.getElementById('editPositionModal').style.display = 'none';
        }
    };

    // Submit edited position
    document.getElementById('editPositionForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('ajax/edit_position.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            Swal.fire({
                toast: true,
                icon: data.status,
                title: data.message,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false
            });

            if (data.status === 'success') {
                setTimeout(() => location.reload(), 1500);
            }
        })
        .catch(err => {
            Swal.fire({
                toast: true,
                icon: 'error',
                title: 'An error occurred',
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false
            });
        });
    });

    // Delete Position
    function deletePosition(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the position.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('ajax/delete_position.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'position_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        toast: true,
                        icon: data.status,
                        title: data.message,
                        position: 'top-end',
                        timer: 3000,
                        showConfirmButton: false
                    });

                    if (data.status === 'success') {
                        setTimeout(() => location.reload(), 1500);
                    }
                });
            }
        });
    }
</script>   
</body>
</html> 