<?php
  require '../includes/autoload.php';

  $sql = "SELECT * FROM announcements ORDER BY created_at DESC";
  $result = $conn->query($sql);

  //if ($result->num_rows > 0) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-striped align-middle" id="announcement" style="width:100%">';
    
    echo '<thead class="table-light">
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Message</th>
              <th>Posted At</th>
              <th>Action</th>
            </tr>
          </thead>';
    echo '<tbody>';
    $sn = 1;
    if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        
      echo '<tr>';
      echo '<td>' . $sn++ . '</td>';
      echo '<td>' . htmlspecialchars($row['title']) . '</td>';
      echo '<td>' . nl2br(htmlspecialchars($row['message'])) . '</td>';
      echo '<td><small class="text-muted">' . $row['created_at'] . '</small></td>';
      echo '<td><div class="actions">
              <span class="btn btn-sm edit-btn" onclick="openEditModal(' . $row['announcement_id'] . ', `' . addslashes($row['title']) . '`, `' . addslashes($row['message']) . '`)" id="openEditModal"><i class="las la-edit"></i>
    Edit
  </span>
              <span class="btn delete-btn" onclick="deleteAnnouncement(' . $row['announcement_id'] . ')"><i class="las la-trash"></i>
                Delete
              </span>
              </div>
            </td>';
      echo '</tr>';
    }
      } else {
    echo '<tr><td colspan="5">No announcements found.</td></tr>';
  }
    
    echo '</tbody></table></div>';