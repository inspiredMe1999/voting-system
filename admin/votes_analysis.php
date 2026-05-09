<?php
  include "includes/header.php";  
?>
<style>
  .vote-table {
    width: 100%;
    overflow:auto;
  }
  .vote-tally-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
    background: #fff;
  }
  .vote-tally-table th, .vote-tally-table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
  }
  .vote-tally-table th {
    background-color: #f0f0f0;
  }
  .vote-table h2 {
    margin:30px 0 10px;
  }
  .candidate-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
  }
  #voteChartsContainer {
    background: #fff;
    padding:10px
  }
  canvas {
    margin:1rem auto;
    width:100%;
    max-height:20rem;
  }
  .vote-header {
    padding:10px;
    display:flex;
    align-items:center;
    justify-content: space-between;
  }
  .vote-header h2, .vote-table h2 {
    color:#74767d;
  }
  #election_id {
    height: 35px;
    border: 1px solid #b0b0b0;
    border-radius: 5px;
    display: inline-block;
    width: min(100%, 300px);
    padding: 0rem .5rem;
    margin-right: .8rem;
    margin-bottom:5px;
    color: #666;
  }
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
  .custom-select-wrapper {
    display: flex;
    flex-direction: column;
    margin: 20px;
    font-family: 'Segoe UI', sans-serif;
  }
  .custom-select-wrapper label {
    margin-bottom: 6px;
    font-weight: 600;
    color: #333;
  }

  .custom-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;

    background-color: #f9f9f9;
    border: 2px solid #dcdcdc;
    border-radius: 8px;
    padding: 12px 16px;
    padding-right: 40px;

    font-size: 16px;
    color: #333;

    background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 20 20"><path fill="gray" d="M7 7l5 5 5-5H7z"/></svg>');
    background-repeat: no-repeat;
    background-position: right 14px center;
    background-size: 12px;

    transition: border-color 0.3s, box-shadow 0.3s;
  }

  .custom-select:focus {
    outline: none;
    border-color: #4a90e2;
  }
  @media print {
    .print-btn, .sidebar, .main-content header, .page-header small, .custom-select-wrapper, .election-select-form { 
      display: none; }
  }
</style>
<main>
  <div class="page-header">
    <h1>Vote Analysis</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="votes_analysis.php">votes analysis</a></small>
  </div>

  <div class="page-content">
    <div class="vote-header">
      <h2>Votes Tally</h2>
      <?php if(isset($_GET['election_id'])): ?>
        <button onclick="window.print()" class="print-btn"><i class="las la-print"></i> Print Tally</button>
      <?php endif; ?>
    </div>
    <form method="GET" class="election-select-form custom-select-wrapper">
      <label for="election_id">Select Election:</label>
      <select name="election_id" id="election_id" onchange="this.form.submit()" class="custom-select">
        <option value="" selected disabled>-- Select Election --</option>
        <?php
          $elections = mysqli_query($conn, "SELECT election_id, title, end_date, status FROM elections WHERE status != 'upcoming' ORDER BY start_date DESC");
          while ($e = mysqli_fetch_assoc($elections)):
            $selected = (isset($_GET['election_id']) && encryptor('decrypt', $_GET['election_id']) == $e['election_id']) ? 'selected' : '';
        ?>
        <option value="<?= encryptor('encrypt', $e['election_id']) ?>" <?= $selected ?>>
          <?= htmlspecialchars($e['title']) ?> 
          <?= $e['status'] == 'ended' ? "(Ended: ". date('M d, Y', strtotime($e['end_date'])). ")" : "(Ongoing)"; ?>
          
        </option>
        <?php endwhile; ?>
      </select>
    </form>
    
    <?php if (isset($_GET['election_id'])): ?>
    <!-- show table and chart -->
    <div id="voteChartsContainer"></div>
    <div class="vote-table">
      <h2>Vote Table</h2>
      <table class="vote-tally-table">
        <thead>
          <tr>
            <th>Candidate</th>
            <th>Position</th>
            <th>Votes</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            $election_id = isset($_GET['election_id']) ? (int)encryptor('decrypt', $_GET['election_id']) : 0;
            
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
              WHERE c.election_id = $election_id
              GROUP BY c.candidate_id
              ORDER BY p.title ASC, vote_count DESC
            ";

            $result = $conn->query($query);
            if ($result && $result->num_rows > 0):
              $current_position = '';
              while ($row = $result->fetch_assoc()):
                $position = $row['position_title'];
                $img = 'uploads/' . $row['image_path'];
          ?>
          <tr>
            <td><div class="client">
              <div class="client-img bg-img" style="background-image: url('<?= $img; ?>')"></div>                       
                <div class="client-info">
                  <h4><?= htmlspecialchars($row['candidate_name']) ?></h4>
                </div>
              </div>
            </td>
            <td><?= htmlspecialchars($position) ?></td>
            <td><?= $row['vote_count'] ?></td>
          </tr>

          <?php endwhile; else: ?>
            <tr><td colspan="4">No votes recorded yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
      </div>
      <?php else: ?>
        <p style="color: #837d7dff">Please select an election to view its vote analysis.</p>
      <?php endif; ?>
    </div>
  </div>
</main>
</div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Chart.js Plugin for Images in Tooltip -->
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

  <script>
    fetch('ajax/vote_tally.php?election_id=<?= encryptor('encrypt', $election_id) ?>').then(res => res.json())
    .then(data => {
      const container = document.getElementById('voteChartsContainer');
      data.forEach((positionData, index) => {
        // Create a canvas per position
        const chartWrapper = document.createElement('div');
        chartWrapper.style.marginBottom = '40px';

        const canvas = document.createElement('canvas');
        canvas.id = `chart-${index}`;
        chartWrapper.appendChild(canvas);
        container.appendChild(chartWrapper);

        new Chart(canvas.getContext('2d'), {
          type: 'bar',
          data: {
            labels: positionData.labels,
            datasets: [{
              label: 'Votes',
              data: positionData.votes,
              backgroundColor: 'rgba(75, 192, 192, 0.6)',
              borderColor: 'rgba(75, 192, 192, 1)',
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: positionData.position,
                font: { size: 18 }
              },
              legend: { display: false }
            },
            scales: {
              y: {
                beginAtZero: true,
                stepSize: 1
              }
            }
          }
        });
      });
    })
    .catch(err => {
      document.getElementById('voteChartsContainer').innerHTML = '<p>Error loading chart data.</p>';
    });
  
</script>
</body>
</html> 