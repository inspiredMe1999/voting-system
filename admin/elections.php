<?php
    include "includes/header.php";
    
?>
<main>
  <div class="page-header">
    <h1>Elections</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="elections.php">elections</a></small>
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
        <table width="100%" id="elections">
          <thead>
            <tr>
              <th>S/N</th>
              <th>Title</th>
              <th>Status</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Election Results</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $query = "SELECT * FROM elections ORDER BY start_date DESC";
              $result = mysqli_query($conn, $query);

              $sn = 0;
              while($row = mysqli_fetch_assoc($result)):
                $sn++;
            ?>
            <tr id="election-row-<?= $row['election_id'] ?>">
              <td>#<?= $sn ?></td>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td>
                <span class="badge <?= $row['status'] ?>">
                  <?= ucfirst($row['status']) ?>
                </span>
              </td>
              <td><?= date('M d, Y H:i A', strtotime($row['start_date'])) ?></td>
              <td><?= date('M d, Y H:i A', strtotime($row['end_date'])) ?></td>
              <td><?= $row["published"] == 0 ? "<span class='badge badge-pending'>Pending</span>" : "<span class='badge badge-success'>Published</span>"; ?>
              <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
              <td>
                <div class="actions">
                  <?php 
                    if($row['status'] !== 'ended'){ ?>
                    <span class="edit-election-btn edit-btn" 
                      data-id="<?= $row['election_id'] ?>" 
                      data-title="<?= htmlspecialchars($row['title']) ?>"
                      data-description="<?= htmlspecialchars($row['description']) ?>"
                      data-start="<?= $row['start_date'] ?>"
                      data-end="<?= $row['end_date'] ?>"
                      title="Edit">
                      <i class="las la-edit"></i> Edit
                    </span>
                  <?php } ?>

                  <?php
                    if($row['status'] == 'upcoming'){
                  ?>
                    <span class="activate-btn" data-id="<?= $row['election_id']; ?>" title="Activate"><i class="las la-toggle-on"></i> Activate Now</span>
                  <?php } ?>
                    <span class="delete-election-btn" data-id="<?= $row['election_id'] ?>" title="Delete"><i class="las la-trash-alt"></i> Delete</span>
                    <?php if ($row['status'] === 'ended'): ?>
                      <?php if (!$row['published']): ?>
                        <span class="publish-btn" data-id="<?= $row['election_id'] ?>"><i class="las la-globe"></i>
                          Publish Results
                        </span>
                      <?php endif; ?>
                    <?php endif; ?>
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
      <h2>Add New Election</h2>
      <form id="electionForm">
        <label for="title">Election Title:</label>
        <input type="text" id="title" name="title" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description" required></textarea>

        <label for="start_date">Start Date:</label>
        <input type="datetime-local" id="start_date" name="start_date" required>

        <label for="end_date">End Date:</label>
        <input type="datetime-local" id="end_date" name="end_date" required>

        <div class="form-actions">
          <button type="button" class="cancel-btn"><i class="las la-times"></i> Cancel</button>
          <button type="submit" class="save-btn"><i class="las la-file"></i> Save</button>
        </div>
      </form>
    </div>
  </div>
    
  <div id="editElectionModal" class="modal" style="display: none;">
    <div class="modal-content">
      <span class="close-btn" onclick="closeEditModal()">&times;</span>
      <h2>Edit Election</h2>
      <form id="editElectionForm">
        <input type="hidden" name="election_id" id="edit-election-id">
        <label>Title</label>
        <input type="text" name="title" id="edit-title" required>

        <label>Description</label>
        <textarea name="description" id="edit-description" required></textarea>

        <label>Start Date</label>
        <input type="datetime-local" name="start_date" id="edit-start-date" required>

        <label>End Date</label>
        <input type="datetime-local" name="end_date" id="edit-end-date" required>

        <div class="form-actions">
          <button type="button" class="cancel-btn" onclick="closeEditModal()"><i class="las la-times"></i> Cancel</button>
          <button type="submit" class="save-btn"><i class="las la-file"></i> Save Changes</button>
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
    $('#elections').DataTable();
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
  
  //Adding election  
  document.getElementById('electionForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('ajax/add_election.php', {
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
        timer: 3000
      });

      if (data.status === 'success') {
        this.reset();
        setTimeout(() => location.reload(), 1500);
      }
    })
    .catch(() => {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: 'Something went wrong!',
        showConfirmButton: false,
        timer: 3000
      });
    });
  });
  
  // Activating election
  document.querySelectorAll('.activate-btn').forEach(button => {
    button.addEventListener('click', function () {
      const electionId = this.dataset.id;
      //alert(electionId)
      Swal.fire({
        title: 'Are you sure?',
        text: "This will start the election (active)!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, activate it!',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch('ajax/activate_election.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'election_id=' + electionId
          })
          .then(res => res.json())
          .then(data => {
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: data.status,
              title: data.message,
              showConfirmButton: false,
              timer: 3000
            }).then(() => {
              // Optionally reload to reflect status change
              location.reload();
            });
          });
        }
      });
    });
  });
  
  // Deleting election
  $(document).on('click', '.delete-election-btn', function () {
      const electionId = $(this).data('id');

      Swal.fire({
          title: "Are you sure?",
          text: "This will permanently delete the election and all its related data(votes, candidates, positions)!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Yes, delete it!",
          cancelButtonText: "Cancel"
      }).then((result) => {
          if (result.isConfirmed) {
              $.ajax({
                  url: 'ajax/delete_election.php',
                  type: 'POST',
                  data: { election_id: electionId },
                  dataType: 'json',
                  success: function (response) {
                      Swal.fire({
                          toast: true,
                          position: 'top-end',
                          icon: response.status,
                          title: response.message,
                          showConfirmButton: false,
                          timer: 3000
                      });
                      if (response.status === 'success') {
                          // Optionally remove the deleted row from the DOM
                          $('#election-row-' + electionId).fadeOut();
                          setTimeout(() => location.reload(), 1500);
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
  
  // Publishing Election results
  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".publish-btn").forEach(button => {
      button.addEventListener("click", function () {
        const electionId = this.dataset.id;
        Swal.fire({
          title: 'Are you sure?',
          text: "You are about to publish the election results.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, publish it!',
        }).then((result) => {
          if (result.isConfirmed) {
            fetch('ajax/publish_results.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: 'election_id=' + encodeURIComponent(electionId)
            })
            .then(res => res.json())
            .then(data => {
              Swal.fire({
                icon: data.status,
                title: data.message,
                timer: 2500,
                toast: true,
                position: 'top-end',
                showConfirmButton: false
              });
              if (data.status === 'success') {
                setTimeout(() => location.reload(), 1000);
              }
            })
            .catch(() => {
              Swal.fire('Error', 'Something went wrong', 'error');
            });
          }
        });
      });
    });
  });

  // Editing Election
  /*document.querySelectorAll('.edit-election-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.getElementById('edit-election-id').value = this.dataset.id;
      document.getElementById('edit-title').value = this.dataset.title;
      document.getElementById('edit-description').value = this.dataset.description;
      document.getElementById('edit-start-date').value = this.dataset.start.replace(' ', 'T');
      document.getElementById('edit-end-date').value = this.dataset.end.replace(' ', 'T');
      document.getElementById('editElectionModal').style.display = 'block';
    });
  });*/
  
  // Editing Election
document.querySelectorAll('.edit-election-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    const now = new Date(); // current time
    const startDate = new Date(this.dataset.start); // election start datetime

    document.getElementById('edit-election-id').value = this.dataset.id;
    document.getElementById('edit-title').value = this.dataset.title;
    document.getElementById('edit-description').value = this.dataset.description;
    document.getElementById('edit-start-date').value = this.dataset.start.replace(' ', 'T');
    document.getElementById('edit-end-date').value = this.dataset.end.replace(' ', 'T');

    // Disable start date if election has already started
    const startDateInput = document.getElementById('edit-start-date');
    if (startDate <= now) {
      startDateInput.readOnly = true;
      startDateInput.classList.add('disabled'); // optional: style it differently
    } else {
      startDateInput.readOnly = false;
      startDateInput.classList.remove('disabled');
    }

    document.getElementById('editElectionModal').style.display = 'block';
  });
});

  // Closing edit modal
  function closeEditModal() {
    document.getElementById('editElectionModal').style.display = 'none';
  }

  window.addEventListener("click", function (event) {
    const editModal = document.getElementById("editElectionModal");
    if (event.target == editModal) {
        editModal.style.display = "none";
    }
  });

  // Handle Edit election form submission
  document.getElementById('editElectionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('ajax/update_election.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      Swal.fire({
        icon: data.status,
        title: data.message,
        timer: 2500,
        toast: true,
        position: 'top-end',
        showConfirmButton: false
      });
      if (data.status === 'success') {
        setTimeout(() => location.reload(), 2500);// Refresh table
      }
    });
  });
</script>   
</body>
</html> 