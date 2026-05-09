<style>
  .vote-tally-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 2rem;
  }
  .vote-tally-table th, .vote-tally-table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
  }
  .vote-tally-table th {
    background-color: #f0f0f0;
  }
  .candidate-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
  }
</style>

<h2>Vote Tally by Position</h2>

<table class="vote-tally-table">
  <thead>
    <tr>
      <th>Position</th>
      <th>Candidate</th>
      <th>Image</th>
      <th>Votes</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $query = "
  SELECT 
    p.title AS position_title,
    CONCAT(s.surname, ' ', s.othername) AS candidate_name,
    c.image_path,
    COUNT(v.vote_id) AS vote_count
  FROM votes v
  JOIN candidates c ON v.candidate_id = c.candidate_id
  JOIN positions p ON c.position_id = p.position_id
  JOIN students s ON c.student_id = s.id
  GROUP BY c.candidate_id
  ORDER BY p.title ASC, vote_count DESC
";
$result = $conn->query($query);
    if ($result && $result->num_rows > 0):
      $current_position = '';
      while ($row = $result->fetch_assoc()):
        $position = $row['position_title'];
        $img = 'admin/uploads/' . $row['image_path'];
    ?>
      <tr>
        <td><?= htmlspecialchars($position) ?></td>
        <td><?= htmlspecialchars($row['candidate_name']) ?></td>
        <td><img src="<?= $img ?>" alt="<?= $row['candidate_name'] ?>" class="candidate-img"></td>
        <td><?= $row['vote_count'] ?></td>
      </tr>
    <?php endwhile; else: ?>
      <tr><td colspan="4">No votes recorded yet.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<button onclick="window.print()" class="print-btn"><i class="las la-print" Print Tally</button>

<style>
.print-btn {
  margin-bottom: 1rem;
  background-color: #007bff;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 4px;
  cursor: pointer;
}
.print-btn:hover {
  background-color: #0056b3;
}
@media print {
  .print-btn { display: none; }
}
</style>