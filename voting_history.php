<?php
    include "includes/autoload.php";
    if (!isset($_SESSION['student_id'])) {
        header("Location: login.php");
        exit;
    }

    include "includes/header.php";
    
?>
<style>

/* Style for the select dropdown */
#electionSelect {
  padding: 10px 14px;
  font-size: 16px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  margin-bottom: 20px;
  width: min(100%, 400px);
  background-color: #fff;
  transition: border-color 0.3s;
}

#electionSelect:focus {
  //border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
label {
    padding:10px;
    margin:10px 0;
}

/* Voting Summary Table */
#votingSummaryContainer {
  margin-top: 30px;
}

#votingSummaryContainer h3 {
  font-size: 20px;
  margin-bottom: 10px;
  color: #333;
}

#votingSummaryTable {
  width: 100%;
  max-width: 800px;
  border-collapse: collapse;
  font-family: Arial, sans-serif;
  background-color: #fff;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  border-radius: 8px;
  overflow: hidden;
}

#votingSummaryTable th,
#votingSummaryTable td {
  padding: 12px 16px;
  text-align: left;
}

#votingSummaryTable thead {
  background-color: #4f46e5;
  color: #fff;
}

#votingSummaryTable tbody tr:nth-child(odd) {
  background-color: #f9f9f9;
}

#votingSummaryTable tbody tr:hover {
  background-color: #f1f5ff;
}
</style>
<main>
    <div class="page-header">
        <h1>Voting History</h1>
        <small>Home <i class="las la-angle-right"></i> <a href="voting_history.php">voting history</a></small>
    </div>

    <div class="page-content">
        <h2 style="padding:10px 0;color:gray">Voting History Charts</h2>

<!--<canvas id="positionChart" width="400" height="200"></canvas>
<canvas id="candidateChart" width="400" height="200" style="margin-top: 40px;"></canvas>-->

<!--<div id="votingHistoryContainer"></div>-->

<div>
  <label for="electionSelect">Select Election:</label>
  <select id="electionSelect">
    <option value="">-- Select an Election --</option>
  </select>
</div>

<div id="votingChartContainer">
  <canvas id="votingHistoryChart" height="200"></canvas>
</div>

<div id="votingSummaryContainer" style="margin-top: 20px;">
  <h2 style="padding:10px 0;color:gray">Voting Summary</h2>
  <table id="votingSummaryTable" border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>Position</th>
        <th>Candidate Voted</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!--<script>
document.addEventListener('DOMContentLoaded', function () {
  fetch('ajax/get_voting_chart_data.php')
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        // Position Chart
        const ctxPos = document.getElementById('positionChart').getContext('2d');
        new Chart(ctxPos, {
          type: 'bar',
          data: {
            labels: data.positions,
            datasets: [{
              label: 'Votes Cast',
              data: data.posVotes,
              backgroundColor: '#3b82f6',
              borderRadius: 6
            }]
          },
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: 'Your Votes by Position'
              }
            }
          }
        });

        // Candidate Chart
        const ctxCan = document.getElementById('candidateChart').getContext('2d');
        new Chart(ctxCan, {
          type: 'pie',
          data: {
            labels: data.candidates,
            datasets: [{
              label: 'Votes',
              data: data.canVotes,
              backgroundColor: ['#f87171', '#34d399', '#60a5fa', '#facc15']
            }]
          },
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: 'Your Votes by Candidate'
              }
            }
          }
        });
      } else {
        alert(data.message || 'No voting data found.');
      }
    })
    .catch(error => {
      console.error('Fetch error:', error);
      alert('An error occurred while fetching voting history.');
    });
});
</script>-->

    <!--<script>
document.addEventListener('DOMContentLoaded', function () {
  fetch('ajax/get_voting_chart_data.php')
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        const container = document.getElementById('votingHistoryContainer');
        container.innerHTML = '';

        if (data.history.length === 0) {
          container.innerHTML = '<p>You have not voted in any election yet.</p>';
          return;
        }

        data.history.forEach((election, index) => {
          const chartId = `chart-${index}`;
          const html = `
            <div class="election-block">
              <h3>${election.title}</h3>
              <p>${election.description}</p>
              <canvas id="${chartId}" height="200"></canvas>
            </div>
          `;
          container.insertAdjacentHTML('beforeend', html);

          const ctx = document.getElementById(chartId).getContext('2d');
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: election.positions,
              datasets: [{
                label: 'Candidate Voted',
                data: election.positions.map((_, i) => 1), // 1 per vote
                backgroundColor: '#3b82f6'
              }]
            },
            options: {
              indexAxis: 'y',
              responsive: true,
              plugins: {
                tooltip: {
                  callbacks: {
                    label: (tooltipItem) => 'Candidate: ' + election.candidates[tooltipItem.dataIndex]
                  }
                },
                title: {
                  display: true,
                  text: 'Your Votes for ' + election.title
                }
              },
              scales: {
                x: {
                  display: false // Since it's 1 per vote
                }
              }
            }
          });
        });
      } else {
        alert(data.message || 'No voting data found.');
      }
    })
    .catch(error => {
      console.error('Fetch error:', error);
      alert('An error occurred while fetching voting history.');
    });
});
</script>-->

</main>
<!--<script>
document.addEventListener('DOMContentLoaded', function () {
  fetch('ajax/get_voting_chart_data.php')
    .then(res => res.json())
    .then(data => {
      if (data.status !== 'success') {
        document.getElementById('votingHistoryContainer').innerHTML = '<p>' + (data.message || 'No voting history found.') + '</p>';
        return;
      }

      const container = document.getElementById('votingHistoryContainer');
      container.innerHTML = '';

      data.history.forEach((election, index) => {
        const chartId = `chart-${index}`;
        const listId = `list-${index}`;
        const toggleBtnId = `toggle-btn-${index}`;

        const html = `
          <div class="election-block" style="margin-bottom:30px; border:1px solid #ccc; padding:20px; border-radius:10px;">
            <h3>${election.title}</h3>
            <p>${election.description}</p>
            <button id="${toggleBtnId}" style="margin-bottom:10px;">Switch to List View</button>
            <canvas id="${chartId}" height="200"></canvas>
            <ul id="${listId}" style="display:none; list-style-type:disc; margin-left:20px;">
              ${election.positions.map((position, i) => `<li><strong>${position}</strong>: ${election.candidates[i]}</li>`).join('')}
            </ul>
          </div>
        `;
        container.insertAdjacentHTML('beforeend', html);

        const ctx = document.getElementById(chartId).getContext('2d');
        const chart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: election.positions,
            datasets: [{
              label: 'Candidate Voted',
              data: election.positions.map(() => 1), // 1 per vote
              backgroundColor: '#3b82f6'
            }]
          },
          options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
              tooltip: {
                callbacks: {
                  label: (tooltipItem) => 'Candidate: ' + election.candidates[tooltipItem.dataIndex]
                }
              },
              title: {
                display: true,
                text: 'Your Votes for ' + election.title
              },
              legend: {
                display: false
              }
            },
            scales: {
              x: {
                display: false
              }
            }
          }
        });

        // Add toggle behavior
        document.getElementById(toggleBtnId).addEventListener('click', () => {
          const chartEl = document.getElementById(chartId);
          const listEl = document.getElementById(listId);
          const btnEl = document.getElementById(toggleBtnId);

          if (chartEl.style.display !== 'none') {
            chartEl.style.display = 'none';
            listEl.style.display = 'block';
            btnEl.textContent = 'Switch to Chart View';
          } else {
            chartEl.style.display = 'block';
            listEl.style.display = 'none';
            btnEl.textContent = 'Switch to List View';
          }
        });
      });
    })
    .catch(error => {
      console.error('Error loading voting history:', error);
      document.getElementById('votingHistoryContainer').innerHTML = '<p>Error loading voting history.</p>';
    });
});
</script>-->

<script>
let chartInstance = null;
let elections = [];

document.addEventListener('DOMContentLoaded', function () {
  fetch('ajax/get_voting_chart_data.php')
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success' && data.history.length > 0) {
        elections = data.history;
        const select = document.getElementById('electionSelect');

        // Populate dropdown
        elections.forEach((election, index) => {
          const option = document.createElement('option');
          option.value = index;
          option.textContent = election.title;
          select.appendChild(option);
        });

        // On change, render chart
        select.addEventListener('change', function () {
          const index = this.value;
          if (index === '') return;

          const election = elections[index];
          renderChart(election.positions, election.candidates, election.title);
        });
      } else {
        document.getElementById('votingChartContainer').innerHTML = '<p>No voting history found for ended elections.</p>';
      }
    })
    .catch(err => {
      console.error(err);
      alert('Error loading voting history.');
    });
});

function renderChart(positions, candidates, title) {
  const ctx = document.getElementById('votingHistoryChart').getContext('2d');

  // Destroy previous chart if exists
  if (chartInstance) {
    chartInstance.destroy();
  }

  chartInstance = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: positions,
      datasets: [{
        label: 'Candidate Voted',
        data: positions.map(() => 1),
        backgroundColor: '#4f46e5'
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      plugins: {
        tooltip: {
          callbacks: {
            label: (tooltipItem) => 'Candidate: ' + candidates[tooltipItem.dataIndex]
          }
        },
        title: {
          display: true,
          text: `Your Votes in: ${title}`
        }
      },
      scales: {
        x: {
          display: false
        }
      }
    }
  });

  // Render table
  const tbody = document.querySelector('#votingSummaryTable tbody');
  tbody.innerHTML = ''; // Clear previous rows

  positions.forEach((pos, index) => {
    const row = document.createElement('tr');

    const positionCell = document.createElement('td');
    positionCell.textContent = pos;

    const candidateCell = document.createElement('td');
    candidateCell.textContent = candidates[index];

    row.appendChild(positionCell);
    row.appendChild(candidateCell);
    tbody.appendChild(row);
  });
}
</script>