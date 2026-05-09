<!DOCTYPE html><html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --bg-light: #f3f4f6;
      --bg-white: #ffffff;
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --danger: #ef4444;
      --success: #10b981;
      --muted: #6b7280;
    }* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Inter', sans-serif;
  background: var(--bg-light);
  color: #1f2937;
}

.dashboard-wrapper {
  display: grid;
  grid-template-columns: 250px 1fr;
  min-height: 100vh;
}

aside {
  background: #1f2937;
  color: white;
  padding: 30px 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.profile-section {
  text-align: center;
}

.profile-img {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  margin-bottom: 10px;
  border: 3px solid #3b82f6;
}

.profile-section h3 {
  font-size: 1.1rem;
  margin-bottom: 4px;
}

.sidebar-menu a {
  display: block;
  color: white;
  padding: 12px 0;
  text-decoration: none;
  font-weight: 500;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  transition: color 0.3s;
}

.sidebar-menu a:hover {
  color: #3b82f6;
}

main {
  padding: 40px 30px;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 40px;
}

.header h1 {
  font-size: 1.8rem;
}

.logout-btn {
  background: var(--danger);
  color: white;
  padding: 10px 16px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
}

.grid-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 24px;
}

.card {
  background: var(--bg-white);
  border-radius: 14px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.06);
  padding: 24px;
  position: relative;
  transition: 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card h4 {
  font-size: 1.1rem;
  margin-bottom: 10px;
}

.card p {
  color: var(--muted);
}

.candidate-section {
  margin-top: 50px;
}

.candidate-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.candidate {
  background: var(--bg-white);
  border-radius: 12px;
  display: flex;
  align-items: center;
  padding: 16px;
  gap: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.candidate img {
  width: 60px;
  height: 60px;
  border-radius: 8px;
}

.candidate-info {
  flex: 1;
}

.candidate-info h5 {
  margin-bottom: 6px;
  font-size: 1rem;
}

.candidate-info small {
  color: var(--muted);
}

.vote-btn {
  margin-top: 10px;
  display: inline-block;
  background: var(--primary);
  color: white;
  padding: 8px 14px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
}

.no-election {
  text-align: center;
  margin-top: 100px;
  color: var(--muted);
}

.no-election h2 {
  font-size: 1.8rem;
  margin-bottom: 10px;
}

.no-election p {
  font-size: 1rem;
}

@media (max-width: 768px) {
  .dashboard-wrapper {
    grid-template-columns: 1fr;
  }
  aside {
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
  }
  .sidebar-menu {
    display: none;
  }
}

  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <aside>
      <div class="profile-section">
        <img src="user.png" alt="User" class="profile-img">
        <h3>John Doe</h3>
      </div>
      <nav class="sidebar-menu">
        <a href="#">Dashboard</a>
        <a href="#">Voting History</a>
        <a href="#">Help</a>
      </nav>
    </aside><main>
  <div class="header">
    <h1>Welcome Back</h1>
    <a href="#" class="logout-btn">Logout</a>
  </div>

  <!-- Election available -->
  <div class="grid-cards">
    <div class="card">
      <h4>Election Status</h4>
      <p>🟢 Voting is Open — Ends in 2h 30m</p>
    </div>
    <div class="card">
      <h4>Voting Status</h4>
      <p>❌ You have not voted yet</p>
      <a href="#" class="vote-btn">Vote Now</a>
    </div>
    <div class="card">
      <h4>Upcoming Events</h4>
      <p>Debate: Oct 2, 3 PM at Main Hall</p>
    </div>
  </div>

  <section class="candidate-section">
    <h2 style="margin-bottom: 20px;">SUG Presidential Candidates</h2>
    <div class="candidate-list">
      <div class="candidate">
        <img src="candidate1.jpg" alt="Candidate">
        <div class="candidate-info">
          <h5>Samuel John</h5>
          <small>Computer Science</small><br>
          <a href="#" class="vote-btn">View Manifesto</a>
        </div>
      </div>

      <div class="candidate">
        <img src="candidate2.jpg" alt="Candidate">
        <div class="candidate-info">
          <h5>Grace Amadi</h5>
          <small>Political Science</small><br>
          <a href="#" class="vote-btn">View Manifesto</a>
        </div>
      </div>
    </div>
  </section>

  <!-- No Election -->
  <!--
  <div class="no-election">
    <h2>No Active Elections</h2>
    <p>Please check back later or view your voting history.</p>
  </div>
  -->
</main>

  </div>
</body>
</html>