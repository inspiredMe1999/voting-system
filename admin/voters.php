<?php
  include "includes/header.php";
?>

<main>
  <div class="page-header">
    <h1>Voters</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="voters.php">voters</a></small>
  </div>
  <div class="page-content">
    <div class="records table-responsive">
      <div class="record-header">
        <div class="add">
        <!-- Trigger Button -->
          <button id="openModalBtn"><i class="fa fa-plus"></i> New</button>
        </div>
      </div>

      <div>
        <table width="100%" id="voters">
          <thead>
            <tr>
              <th>S/N</th>
              <th><span class="las la-sort"></span> FULLNAME</th>
              <th><span class="las la-sort"></span> DEPARTMENT</th>
              <th><span class="las la-sort"></span> MAT NUMBER</th>
              <th><span class="las la-sort"></span> LEVEL</th>
              <th><span class="las la-sort"></span> ACTIONS</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT * FROM students ORDER BY student_id DESC";
              $result = mysqli_query($conn, $sql);

              if (mysqli_num_rows($result) > 0): 
                $sn = 0;
                while($row = mysqli_fetch_assoc($result)):
                  $sn++;
            ?>
            <tr>
              <td>#<?= $sn; ?></td>
              <td>
                <div class="client">
                  <!-- Optional profile image logic can go here -->
                  <div class="client-info">
                    <h4><?= htmlspecialchars($row['surname']), " ", htmlspecialchars($row['othername']) ?></h4>
                  </div>
                </div>
              </td>
              <td><?= htmlspecialchars($row['department']) ?></td>
              <td><?= htmlspecialchars($row['mat_no']) ?></td>
              <td><?= htmlspecialchars($row['level']) ?></td>
              <td>
                <div class="actions">
                    <span class="edit-student-btn las la-edit edit-btn" data-id="<?= $row['student_id']; ?>" title="Edit"> Edit</span>
                    <span class="las la-eye view-btn" data-id="<?= $row['student_id']; ?>" title="View"> View</span>
                    <span class="las la-trash delete-btn" data-id="<?= $row['student_id']; ?>" title="Delete"> Delete</span>
                </div>
              </td>
            </tr>
            <?php
                endwhile;
              else:
            ?>
            <tr>
                <td colspan="6" style="text-align:center;">No students found.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Structure -->
  <div id="customModal" class="modal">
    <div class="modal-content">
      <span class="close-btn">&times;</span>
      <h2>Add New Student</h2>
      <form id="addStudentForm">
        <div class="form-group">
          <label>Surname</label>
          <input type="text" name="surname" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Othername</label>
          <input type="text" name="othername" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Sex</label>
          <select name="sex" class="form-control" required>
            <option selected disabled>-- Select Sex--</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
          </select>
        </div>

        <div class="form-group">
          <label>Matric No</label>
          <input type="text" name="mat_no" class="form-control" required>
        </div>
        
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Department</label>
          <input type="text" name="department" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Level</label>
          <input type="text" name="level" class="form-control" required>
        </div>
        
        <div class="form-actions">
          <button type="button" class="cancel-btn"><i class="las la-times"></i> Cancel</button>
          <button type="submit" class="save-btn"><i class="las la-file"></i> Save</button>
        </div>
      </form>
    </div>
  </div>
  
  <!-- Edit modal -->
  <div id="editStudentModal" class="modal" style="display: none;">
    <div class="modal-content">
      <span class="close-edit">&times;</span>
      <h3>Edit Student</h3>
      <form id="editStudentForm">
        <input type="hidden" name="student_id" id="edit_student_id">

        <label>Surname:</label>
        <input type="text" name="surname" id="edit_surname" required>

        <label>Othername:</label>
        <input type="text" name="othername" id="edit_othername" required>

        <label>Sex:</label>
        <select name="sex" id="edit_sex" required>
          <option value="">Select</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>

        <label>Matric Number:</label>
        <input type="text" name="mat_no" id="edit_mat_no" required>
        
        <label>Email Address:</label>
        <input type="text" name="email" id="edit_address" required>

        <label>Department:</label>
        <input type="text" name="department" id="edit_department" required>

        <label>Level:</label>
        <input type="text" name="level" id="edit_level" required>
        
        <div class="form-actions">
          <button type="button" class="cancel-btn close-edit"><i class="las la-times"></i> Cancel</button>
          <button type="submit" class="save-btn"><i class="las la-file"></i> Save changes</button>
        </div>
      </form>
    </div>
  </div>

  <!-- View Student Modal -->
  <div id="viewModal" class="modal" style="display:none;">
    <div class="modal-content">
      <span class="close-view">&times;</span>
      <h2>Student Details</h2>
      <div id="viewContent"></div>
    </div>
  </div>

</main>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
  $(document).ready(function () {
      $('#voters').DataTable({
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

  // Handle add student form submit
  $('#addStudentForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
      url: 'ajax/add_student.php',
      method: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: res.message,
            toast: true,
            timer: 3000,
            position: 'top-end',
            showConfirmButton: false
          });
          //closeStudentModal();
          // Optionally reload student list here
          setTimeout(() => location.reload(), 1500);
        } else {
          Swal.fire({
            icon: 'error',
            title: res.message
          });
        }
      },
      error: function () {
        Swal.fire({
          icon: 'error',
          title: 'An error occurred'
        });
      }
    });
  });
  
  $(document).ready(function () {
    // handle getting edit details
    $(document).on('click', '.edit-student-btn', function () {
      const studentId = $(this).data('id');

      // Fetch student data via AJAX
      $.ajax({
        url: 'ajax/get_student.php',
        type: 'POST',
        data: { student_id: studentId },
        dataType: 'json',
        success: function (data) {
          if (data.status === 'success') {
            const student = data.student;

            $('#edit_student_id').val(student.student_id);
            $('#edit_surname').val(student.surname);
            $('#edit_othername').val(student.othername);
            $('#edit_sex').val(student.sex);
            $('#edit_mat_no').val(student.mat_no);
            $('#edit_address').val(student.email);
            
            $('#edit_department').val(student.department);
            $('#edit_level').val(student.level);

            $('#editStudentModal').fadeIn();
          } else {
            Swal.fire('Error', data.message, 'error');
          }
        },
        error: function () {
          Swal.fire('Error', 'Could not fetch student data.', 'error');
        }
      });
    });

    // View modal trigger
    $(document).on('click', '.view-btn', function () {
      let studentId = $(this).data('id');
      $.post('ajax/view_student.php', { student_id: studentId }, function (data) {
          $('#viewContent').html(data);
          $('#viewModal').fadeIn();
      });
    });

    $('.close-edit').on('click', function () {
      $('#editStudentModal').fadeOut();
    });

    $('.close-view').click(() => $('#viewModal').fadeOut());

    $(window).on('click', function (e) {
      if ($(e.target).is('#editStudentModal')) {
        $('#editStudentModal').fadeOut();
      }
      if ($(e.target).is('#viewModal')) {
            $('#viewModal').fadeOut();
        }
    });

    // updating edited student form
    $('#editStudentForm').on('submit', function (e) {
      e.preventDefault();
      $.ajax({
        url: 'ajax/update_student.php',
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (response) {
          if (response.status === 'success') {
            Swal.fire({
                icon: 'success',
            title: response.message,
            toast: true,
            timer: 3000,
            position: 'top-end',
            showConfirmButton: false
            }).then(() => location.reload());
          } else {
            Swal.fire('Error', response.message, 'error');
          }
        },
        error: function () {
          Swal.fire('Error', 'An error occurred.', 'error');
        }
      });
    });

  });
  
  // Delete student
  $('.delete-btn').on('click', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Are you sure?',
      text: 'This will permanently delete the student!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!'
    }).then(result => {
      if (result.isConfirmed) {
        $.ajax({
          url: 'ajax/delete_student.php',
          method: 'POST',
          data: { student_id: id },
          dataType: 'json',
          success: function (res) {
            if (res.status === 'success') {
              Swal.fire({
                  icon: 'success',
            title: res.message,
            toast: true,
            timer: 3000,
            position: 'top-end',
            showConfirmButton: false
                  });
              location.reload(); // or remove row from DOM
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          },
          error: () => Swal.fire('Error', 'Request failed.', 'error')
        });
      }
    });
  });
    
</script>   
</body>
</html> 