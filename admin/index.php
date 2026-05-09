<?php
  include "includes/header.php";

  // Total Students
  $total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];

  // Total Elections
  $total_elections = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM elections"))['total'];

  // Total Candidates
  $total_candidates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM candidates"))['total'];

  // Total Votes
  $total_votes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM votes"))['total'];

  // Total Positions
  $total_positions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM positions"))['total'];

  // Total Departments
  $total_departments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT department) AS total FROM students"))['total'];

  // Total Voters (Students Who Voted)
  $total_voters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) AS total FROM votes"))['total'];

  // Total Students
  $total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];

  // Pending Voters
  $pending_voters = $total_students - $total_voters;

  // Active Elections
  $active_elections = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM elections WHERE status = 'active'"))['total'];

  // Upcoming Elections
  $upcoming_elections = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM elections WHERE status = 'upcoming'"))['total'];

  // Ended Elections
  $ended_elections = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM elections WHERE status = 'ended'"))['total'];

?>
<main> 
  <div class="page-header">
      <h1>Dashboard</h1>
      <small>Home / Dashboard</small>
  </div>      
  <div class="page-content">
    <div class="analytics">
      <div class="card">
        <div class="card-head">
          <h2><?= $total_students ?></h2>
          <span class="las la-users"></span>
        </div>
        <div class="card-progress">
          <small>Total Students</small>
          <div class="card-indicator">
            <div class="indicator one" style="width: 100%"></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-head">
          <h2 id="totalCandidates"><?= $total_candidates ?></h2>
          <span class="las la-user-tie"></span>
        </div>
        <div class="card-progress">
          <small>Total Candidates</small>
          <div class="card-indicator">
            <div class="indicator two" style="width: 100%"></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-head">
          <h2 id="totalPositions"><?= $total_positions ?></h2>
          <span class="las la-briefcase"></span>
        </div>
        <div class="card-progress">
          <small>Total Positions</small>
          <div class="card-indicator">
            <div class="indicator three" style="width: 100%"></div>
          </div>
        </div>
      </div>
            
      <div class="card">
        <div class="card-head">
          <h2><?= $total_elections ?></h2>
          <span class="las la-bullhorn"></span>
        </div>
        <div class="card-progress">
          <small>Total Elections</small>
          <div class="card-indicator">
            <div class="indicator four" style="width: 100%"></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-head">
          <h2 id="totalVotes"><?= $total_votes ?></h2>
          <span class="las la-vote-yea"></span>
        </div>
        <div class="card-progress">
          <small>Total Votes</small>
          <div class="card-indicator">
            <div class="indicator five" style="width: 100%"></div>
          </div>
        </div>
      </div>
            
      <div class="card">
        <div class="card-head">
          <h2 id="totalVoters"><?= $total_voters ?></h2>
          <span class="las la-users"></span>
        </div>
        <div class="card-progress">
          <small>Total Voters</small>
          <div class="card-indicator">
            <div class="indicator six" style="width: 100%"></div>
          </div>
        </div>
      </div>
            
      <div class="card">
        <div class="card-head">
          <h2 id="pendingVoters"><?= $pending_voters ?></h2>
          <span class="las la-exclamation-circle"></span>
        </div>
        <div class="card-progress">
          <small>Total Pending Voters</small>
          <div class="card-indicator">
            <div class="indicator one" style="width: 100%"></div>
          </div>
        </div>
      </div>
            
    </div>
       
    <div class="records table-responsive" style="padding-top:15px">
      <span style='margin:15px;padding:10px;color: #666;font-size:13px'><b>Note:</b> Select election to view its statistics and analysis.</span>
      <div class="record-header">
        <div class="add">
          <form id="electionFilterForm">
            <span for="election_id">Select Election:</span>
            <select id="election_id" name="election_id">
              <option selected disabled>Select an Election</option>
              <?php
                $res = mysqli_query($conn, "SELECT election_id, title, status, end_date FROM elections WHERE status != 'upcoming' ORDER BY start_date DESC");
                while ($e = mysqli_fetch_assoc($res)):
              ?>
              <option value="<?= $e['election_id'] ?>"><?= htmlspecialchars($e['title']) ?> <?= $e['status'] == 'ended' ? "(Ended: ". date('M d, Y', strtotime($e['end_date'])). ")" : ""; ?>
              </option>
              <?php endwhile; ?>
            </select>
          </form>
        </div>
      </div>
    </div>
              
    <div class="page-header">
      <h1>Statistics</h1>
    </div>

    <div class="statistics" style="background:#fff;">
      <canvas id="voterTurnoutChart"></canvas>
      <canvas id="votesByDepartmentChart"></canvas>
      <canvas id="candidatesPerPositionChart"></canvas>
      <canvas id="topCandidatesChart"></canvas>
      <canvas id="voterTurnoutChartTime"></canvas>
    </div>  
  </div>    
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Chart.js Plugin for Images in Tooltip -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<script>
  
  let voterTurnoutChart;
  function loadVoterTurnout(electionId) {
    if (!electionId) return;

    fetch(`ajax/get_voter_turnout.php?election_id=${electionId}`)
      .then(res => res.json())
      .then(data => {
        if (data.error) {
          console.error("Server error:", data.error);
          return;
        }

        const ctx = document.getElementById('voterTurnoutChart').getContext('2d');

        //  Properly destroy previous chart instance
        if (voterTurnoutChart) {
          voterTurnoutChart.destroy();
        }

        // Create new chart instance
        voterTurnoutChart = new Chart(ctx, {
          type: 'doughnut',
          data: {
            labels: ['Voted', 'Not Voted'],
            datasets: [{
              data: [data.voted, data.not_voted],
              backgroundColor: ['#4caf50', '#f44336']
            }]
          },
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: 'Voter Turnout'
              }
            }
          }
        });
      })
      .catch(err => {
        console.error('Error loading voter turnout data:', err);
      });
  }

  let votesByDepartmentChart;
  function loadVotesByDepartment(electionId) {
    if (!electionId) return;

    fetch(`ajax/get_votes_by_department.php?election_id=${electionId}`)
      .then(res => res.json())
      .then(data => {
        const ctx = document.getElementById('votesByDepartmentChart').getContext('2d');

        if (votesByDepartmentChart) {
          votesByDepartmentChart.destroy();
        }

        votesByDepartmentChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: data.departments,
            datasets: [{
              label: 'Votes',
              data: data.votes,
              backgroundColor: '#2196f3'
            }]
          },
          options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
              title: {
                display: true,
                text: 'Votes by Department'
              },
              legend: {
                display: false
              }
            },
            scales: {
              x: {
                beginAtZero: true
              }
            }
          }
        });
      })
      .catch(err => {
        console.error('Error loading votes by department:', err);
      });
  }

  
  let candidatesPerPositionChart;
  function loadCandidatesPerPosition(electionId) {
    if (!electionId) return;

    fetch(`ajax/get_candidates_per_position.php?election_id=${electionId}`)
    .then(res => res.json())
    .then(data => {
      const ctx = document.getElementById('candidatesPerPositionChart').getContext('2d');

      if (candidatesPerPositionChart) {
        candidatesPerPositionChart.destroy();
      }

      candidatesPerPositionChart = new Chart(ctx, {
        type: 'bar', // or 'pie'
        data: {
          labels: data.positions,
          datasets: [{
            label: 'Number of Candidates',
            data: data.candidates,
            backgroundColor: '#4caf50'
          }]
        },
        options: {
          responsive: true,
          plugins: {
            title: {
              display: true,
              text: 'Candidates per Position'
            },
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              precision: 0
            }
          }
        }
      });
    })
    .catch(err => {
      console.error('Error loading candidates per position:', err);
    });
  }

  let topCandidatesChart;
  function loadTopCandidates(electionId) {
    if (!electionId) return;

    fetch(`ajax/get_top_candidates.php?election_id=${electionId}`)
    .then(res => res.json())
    .then(data => {
      const ctx = document.getElementById('topCandidatesChart').getContext('2d');

      if (topCandidatesChart) {
        topCandidatesChart.destroy(); // Prevent overlap
      }

      topCandidatesChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: data.candidates,
          datasets: [{
            label: 'Total Votes',
            data: data.votes,
            backgroundColor: '#2196f3'
          }]
        },
        options: {
          responsive: true,
          plugins: {
            title: {
              display: true,
              text: 'Top 10 Candidates by Votes'
            },
            legend: {
              display: false
            },
            tooltip: {
              callbacks: {
                label: function (context) {
                  return `Votes: ${context.raw}`;
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              precision: 0
            },
            x: {
              ticks: {
                autoSkip: false,
                maxRotation: 45,
                minRotation: 45
              }
            }
          }
        }
      });
    })
    .catch(err => {
      console.error('Error loading top candidates chart:', err);
    });
  }

  let voterTurnoutChartTime;
  function loadVoterTurnoutTime(electionId) {
    if (!electionId) return;

    fetch(`ajax/get_voter_turnout_time.php?election_id=${electionId}`)
    .then(res => res.json())
    .then(data => {
      const ctx = document.getElementById('voterTurnoutChartTime').getContext('2d');

      if (voterTurnoutChartTime) {
        voterTurnoutChartTime.destroy();
      }

      voterTurnoutChartTime = new Chart(ctx, {
        type: 'line',
        data: {
          labels: data.labels,
          datasets: [{
            label: 'Votes Cast',
            data: data.data,
            borderColor: '#4caf50',
            backgroundColor: 'rgba(76, 175, 80, 0.1)',
            fill: true,
            tension: 0.3
          }]
        },
        options: {
          responsive: true,
          plugins: {
            title: {
              display: true,
              text: 'Voter Turnout Over Time (Hourly)'
            },
            tooltip: {
              callbacks: {
                label: function (context) {
                  return `Votes: ${context.raw}`;
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'Votes'
              }
            },
            x: {
              ticks: {
                maxRotation: 45,
                minRotation: 45,
                autoSkip: true
              },
              title: {
                display: true,
                text: 'Date & Time'
              }
            }
          }
        }
      });
    })
    .catch(err => {
      console.error('Error loading voter turnout over time:', err);
    });
  }

  // Trigger on election dropdown change
  document.getElementById('election_id').addEventListener('change', function () {
    const electionId = this.value;
    if (electionId) {
      loadVoterTurnout(electionId);
      loadVotesByDepartment(electionId);
      loadCandidatesPerPosition(electionId);
      loadTopCandidates(electionId);
      loadVoterTurnoutTime(electionId); // Add this
    }
  });
      
  document.getElementById('election_id').addEventListener('change', function () {
  const electionId = this.value;

  fetch(`ajax/dashboard_totals.php?election_id=${electionId}`)
    .then(res => res.json())
    .then(data => {
      document.getElementById('totalCandidates').textContent = data.total_candidates;
      document.getElementById('totalVotes').textContent = data.total_votes;
      document.getElementById('totalVoters').textContent = data.total_voters;
      document.getElementById('totalPositions').textContent = data.total_positions;
      document.getElementById('pendingVoters').textContent = data.pending_voters;
    });
  });
  
</script>
</body>
</html>