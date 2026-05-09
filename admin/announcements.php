<?php
    include "includes/header.php"; 
?>
<main>
  <div class="page-header">
      <h1>Announcements</h1>
      <small>Home <i class="las la-angle-right"></i> <a href="announcements.php">announcements</a></small>
  </div>

  <div class="page-content">
    <div class="record-header">
      <div class="add">
        <!-- Trigger Button -->
        <button id="openModalBtn"><i class="fa fa-plus"></i> New</button>
      </div>
    </div>

    <div id="announcementList"></div>
  </div>
    
  <!-- Add announcement Modal -->
  <div id="customModal" class="modal">
    <div class="modal-content">
      <span class="close-btn">&times;</span>
      <h2>Add Announcement</h2>
      <form id="announcementForm" class="mb-4">
        <div class="mb-2">
          <input type="text" name="title" class="form-control" placeholder="Title" required>
        </div>
        <div class="mb-2">
          <textarea name="message" class="form-control" placeholder="Message" rows="3" required></textarea>
        </div>
        <div class="form-actions">
          <button type="button" class="cancel-btn"><i class="las la-times"></i> Cancel</button>
          <button type="submit" class="save-btn"><i class="las la-file"></i> Save</button>
        
        </div>
      </form>
    </div>
  </div>
    
  <!-- Edit Announcement Modal -->
  <div class="modal fade" id="editAnnouncementModal">
    <div class="modal-content">
      <span class="edit close-btn">&times;</span>
      <form id="editAnnouncementForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit Announcement</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" name="announcement_id" id="editAnnouncementId">
          <div class="mb-3">
            <label for="editTitle" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" id="editTitle" required>
          </div>
          <div class="mb-3">
            <label for="editMessage" class="form-label">Message</label>
            <textarea class="form-control" name="message" id="editMessage" rows="4" required></textarea>
          </div>
        </div>
        <div class="form-actions">
          <button type="button" class="edit cancel-btn">Cancel</button>
          <button type="submit" class="btn save-btn">Save Changes</button>
        </div>
      </form>
    </div>
  </div> 

</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        loadAnnouncements();
        $('#announcement').DataTable();
    });

    /* Open modal */
    document.getElementById("openModalBtn").addEventListener("click", function () {
    document.getElementById("customModal").style.display = "block";
    
    });

    /* Close modal via (X) */
    document.querySelector(".close-btn").addEventListener("click", function () {
    document.getElementById("customModal").style.display = "none";
    });
    
    document.querySelector(".edit.close-btn").addEventListener("click", function () {
      document.getElementById("editAnnouncementModal").style.display = "none";
    });

    /* Close modal via Cancel button */
    document.querySelector(".cancel-btn").addEventListener("click", function () {
      document.getElementById("customModal").style.display = "none"; 
    });
    
    document.querySelector(".edit.cancel-btn").addEventListener("click", function () {
      document.getElementById("editAnnouncementModal").style.display = "none";
    });
    
    /* Close modal when clicking outside of modal content */
    window.addEventListener("click", function (event) {
      const modal = document.getElementById("customModal");
      const editModal = document.getElementById("editAnnouncementModal")
      if (event.target == modal) {
          modal.style.display = "none";
      }
      if (event.target == editModal) {
          editModal.style.display = "none";
      }
    });

    /* Loading announcement */
    function loadAnnouncements() {
      fetch('ajax/get_announcements.php')
        .then(res => res.text())
        .then(data => document.getElementById('announcementList').innerHTML = data);
        
    }

    /* Add announcement */
    document.getElementById('announcementForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch('ajax/add_announcement.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.text())
      .then(response => {
        Swal.fire({
            toast: true,
            icon: 'success',
            title: response,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
        this.reset();
        document.getElementById("customModal").style.display = "none";
        loadAnnouncements();
      });
    });

    /* Deleting announcement */
    function deleteAnnouncement(id) {
      Swal.fire({
        title: 'Delete?',
        text: "Are you sure you want to delete this?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
      }).then(result => {
        if (result.isConfirmed) {
          fetch('ajax/delete_announcement.php?id=' + id)
            .then(res => res.text())
            .then(msg => {
              Swal.fire({
                toast: true,
                icon: 'success',
                title: msg,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
              });
              document.getElementById("customModal").style.display = "none";
              loadAnnouncements();
            });
        }
      });
    }

    /* Getting announcement details */
    function openEditModal(id, title, message) {
      document.getElementById('editAnnouncementId').value = id;
      document.getElementById('editTitle').value = title;
      document.getElementById('editMessage').value = message;
      document.getElementById("editAnnouncementModal").style.display = "block";
    }

    /* Updating editted announcement form */
    document.getElementById('editAnnouncementForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch('ajax/update_announcement.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.text())
      .then(response => {
        Swal.fire({
          toast: true,
          icon: 'success',
          title: response,
          position: 'top-end',
          showConfirmButton: false,
          timer: 3000
        });

        document.querySelector('#editAnnouncementModal .close-btn').click();
          loadAnnouncements(); // Refresh the table
      })
      .catch(() => {
        Swal.fire('Error', 'Could not update announcement.', 'error');
      });
    });
</script>