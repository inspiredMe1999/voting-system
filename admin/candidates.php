<?php
    include "includes/header.php";
?>
<main>
    <div class="page-header">
        <h1>Candidates</h1>
        <small>Home <i class="las la-angle-right"></i> <a href="candidates.php">candidates</a></small>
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
                <table width="100%" id="candidates">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th><span class="las la-sort"></span> FULLNAME</th>
                            <th><span class="las la-sort"></span> DEPARTMENT</th>
                            <th><span class="las la-sort"></span> LEVEL</th>
                            <th><span class="las la-sort"></span> POSITION</th>
                            <th><span class="las la-sort"></span> ELECTION</th>
                            <th><span class="las la-sort"></span> ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>                          
                        <?php
                            $sn = 0;
                            $sql = "SELECT 
                                        c.candidate_id,
                                        s.surname,
                                        s.othername,
                                        s.department,
                                        s.level,
                                        p.title AS position_title,
                                        e.title AS election_title
                                    FROM candidates c
                                    JOIN students s ON c.student_id = s.id
                                    JOIN positions p ON c.position_id = p.position_id
                                    JOIN elections e ON c.election_id = e.election_id
                                    ORDER BY c.created_at DESC";

                            $result = mysqli_query($conn, $sql);

                                while ($row = mysqli_fetch_assoc($result)):
                                    $sn++;
                        ?>
                        <tr>
                            <td>#<?= $sn; ?></td>
                            <td>
                                <div class="client-info">
                                    <h4><?= htmlspecialchars($row['surname'] . ' ' . $row['othername']) ?></h4>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['level']) ?></td>
                            <td><?= htmlspecialchars($row['position_title']) ?></td>
                            <td><?= htmlspecialchars($row['election_title']) ?></td>
                            <td>
                                <div class="actions">
                                    <!-- Edit Button -->
                                    <span class="edit-btn las la-edit" data-id="<?= $row['candidate_id']; ?>">Edit</span>
                                    <!-- View Button -->
                                    <span class="view-btn las la-eye" data-id="<?= $row['candidate_id']; ?>">View</span>
                                    <!-- Delete Button -->
                                    <span class="delete-btn las la-trash" data-id="<?= $row['candidate_id']; ?>">Delete</span>
                                </div>
                            </td>
                        </tr>
                        <?php
                            endwhile;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add new Modal -->
    <div id="customModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Add New Candidate</h2>
            <form id="candidateForm" enctype="multipart/form-data">          
                <label for="student_id">Search Student:</label>
                <select id="student_id" name="student_id" style="width: 100%;" required></select>
                    <!-- Populate dynamically with PHP -->
                </select>
                <label for="image">Candidate Image:</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                
                <!-- Preview section -->
                <div id="preview-container" style="margin-top: 10px;">
                    <img id="imagePreview" src="" alt="Image Preview" style="width: 130px; height:130px; object-fit:cover; display: none; border: 1px solid #ccc; padding: 5px;" />
                </div>

                <?php
                    // Fetch active election
                    $election_sql = "SELECT election_id FROM elections WHERE status = 'active' LIMIT 1";
                    $election_result = mysqli_query($conn, $election_sql);

                    if (mysqli_num_rows($election_result) > 0) {
                        $election = mysqli_fetch_assoc($election_result);
                        $election_id = $election['election_id'];

                        // Fetch positions for that election
                        $position_sql = "SELECT position_id, title FROM positions WHERE election_id = ?";
                        $stmt = mysqli_prepare($conn, $position_sql);
                        mysqli_stmt_bind_param($stmt, 'i', $election_id);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);

                        echo '<label for="position_id">Select Position:</label>';
                        echo '<select name="position_id" id="position_id" required>';
                        echo '<option selected disabled>Select Position</option>';
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['position_id'] . '">' . htmlspecialchars($row['title']) . '</option>';
                        }
                        echo '</select>';
                    } else {
                        echo '<label for="position_id">Select Position:</label>';
                        echo '<input type="text" readonly value="No active election" id="position_id" style="color:gold">';
                    }
                ?>

                <label for="manifesto">Manifesto:</label>
                <textarea id="manifesto" name="manifesto" required></textarea>

                <div class="form-actions">
                    <button type="button" class="cancel-btn"><i class="las la-times"></i> Cancel</button>
                    <button type="submit" class="save-btn"><i class="las la-file"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Edit Candidate Modal -->
    <div id="editModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close-edit">&times;</span>
            <h2>Edit Candidate</h2>
            <form id="editCandidateForm" enctype="multipart/form-data">
                <input type="hidden" name="candidate_id" id="edit_candidate_id">

                <label for="edit_student_id">Student:</label>
                <select id="edit_student_id" name="student_id" style="width: 100%"></select>

                <label for="edit_position_id">Position:</label>
                <select id="edit_position_id" name="position_id" required>
                    <!-- Options filled with PHP -->
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM positions");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<option value='{$row['position_id']}'>{$row['title']}</option>";
                    }
                    ?>
                </select>

                <label for="edit_manifesto">Manifesto:</label>
                <textarea id="edit_manifesto" name="manifesto" rows="4"></textarea>

                <label for="edit_image">Change Image (optional):</label>
                <input type="file" name="image" id="edit_image">

                <div class="form-actions">
                    <button type="button" class="cancel-btn" id="cancelEdit"><i class="las la-times"></i> Cancel</button>
                    <button type="submit" class="save-btn"><i class="las la-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Candidate Modal -->
    <div id="viewModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close-view">&times;</span>
            <h3 style="text-align:center">Candidate Details</h3>
            <div id="viewContent"></div>
        </div>
    </div>
    
</main>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
      $('#candidates').DataTable({
          "order": [],
      });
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
    
    $(document).ready(function () {

        // View modal trigger
        $(document).on('click', '.view-btn', function () {
            let candidateId = $(this).data('id');
            $.post('ajax/view_candidate.php', { candidate_id: candidateId }, function (data) {
                $('#viewContent').html(data);
                $('#viewModal').fadeIn();
            });
        });

        // Edit modal trigger
        $(document).on('click', '.edit-btn', function () {
            let candidateId = $(this).data('id');
            $.post('ajax/get_candidate.php', { candidate_id: candidateId }, function (res) {
                const data = JSON.parse(res);
                if (!data.error) {
                    $('#edit_candidate_id').val(data.candidate_id);

                    // Dynamically set selected student
                    let option = new Option(data.student_name, data.student_id, true, true);
                    $('#edit_student_id').append(option).trigger('change');

                    $('#edit_position_id').val(data.position_id);
                    $('#edit_manifesto').val(data.manifesto);
                    $('#editModal').fadeIn();
                } else {
                    Swal.fire("Error", data.error, "error");
                }
            });
        });

        // Close modals on outside click
        $(window).on('click', function (e) {
            if ($(e.target).is('#viewModal')) {
                $('#viewModal').fadeOut();
            }
            if ($(e.target).is('#editModal')) {
                $('#editModal').fadeOut();
            }
        });

        // Also close modals via X button
        $('.close-view').click(() => $('#viewModal').fadeOut());
        $('.close-edit').click(() => $('#editModal').fadeOut());

        // Cancel button in edit modal
        $('#cancelEdit').click(() => $('#editModal').fadeOut());

    });

    // Submit edited candidate
    $('#editCandidateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: 'ajax/update_candidate.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                const result = JSON.parse(res);
                Swal.fire({
                    toast: true,
                    icon: result.status,
                    title: result.message,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                if (result.status === 'success') {
                    closeModal('editCandidateModal');
                    // Optionally refresh candidate table
                    setTimeout(() => location.reload(), 1500);
                }
            }
        });
    });
    
    /* previewing the candidate image after selection */
    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
        };

        reader.readAsDataURL(file);
        } else {
        previewImg.src = '';
        previewImg.style.display = 'none';
        }
    });
    
    /* Editing candidate form */
    $('#editCandidateForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: 'ajax/update_candidate.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                const response = JSON.parse(res);
                Swal.fire({
                    toast: true,
                    icon: response.status,
                    title: response.message,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                if (response.status === 'success') {
                    $('#editModal').fadeOut();
                    setTimeout(() => location.reload(), 1500);
                }
            }
        });
    });

    /* Selecting student by searching */
    $(document).ready(function() {
        $('#student_id').select2({
            placeholder: 'Search by name or matric number',
            ajax: {
                url: 'ajax/search_students.php',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { query: params.term };
                },
                processResults: function (data) {
                    return {
                        results: data.map(student => ({
                            id: student.id,
                            text: `${student.surname} ${student.othername} (${student.mat_no})`
                        }))
                    };
                },
                cache: true
            }
        });
    });

    /* Edit and select searched students */
    $('#edit_student_id').select2({
        placeholder: 'Search student',
        ajax: {
            url: 'ajax/search_students.php',
            type: 'POST',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { query: params.term };
            },
            processResults: function(data) {
                return {
                    results: data.map(student => ({
                    id: student.id,
                    text: `${student.surname} ${student.othername} (${student.mat_no})`
                    }))
                };
            },
            cache: true
        }
    });

    /* Deleting candidate */
    $(document).on('click', '.delete-btn', function () {
        const candidateId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This candidate will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/delete_candidate.php',
                    type: 'POST',
                    data: { candidate_id: candidateId },
                    success: function (response) {
                        const res = JSON.parse(response);
                        Swal.fire({
                            toast: true,
                            icon: res.status,
                            title: res.message,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 4000
                        });

                        // Optionally refresh the table or remove the row
                        if (res.status === 'success') {
                            $(`button[data-id="${candidateId}"]`).closest('tr').fadeOut();
                            setTimeout(() => location.reload(), 2000);
                        }
                    },
                    error: function () {
                        Swal.fire({
                            toast: true,
                            icon: 'error',
                            title: 'An error occurred',
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                });
            }
        });
    });

    /* Add candidates */
    document.getElementById('candidateForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = document.getElementById('candidateForm');
        const formData = new FormData(form);

        fetch('ajax/add_candidate.php', {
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
                showConfirmButton: false,
                timer: 3000
            });

            if (data.status === 'success') {
                form.reset();
                setTimeout(() => location.reload(), 1500);
            }
        })
        .catch(err => {
            Swal.fire({
                toast: true,
                icon: 'error',
                title: 'An error occurred',
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        });
    });

</script>   
</body>
</html>   