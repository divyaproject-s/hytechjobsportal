<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}
include '../db.php';

// Stats
$user_count = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$job_count = $conn->query("SELECT COUNT(*) as c FROM jobs")->fetch_assoc()['c'];
$app_count = $conn->query("SELECT COUNT(*) as c FROM job_applications")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f4f6f9;
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      top: 0;
      left: 0;
      background: #343a40;
      color: white;
      padding-top: 20px;
      transition: transform 0.3s ease;
      z-index: 1050;
    }

    .sidebar a {
      padding: 15px 25px;
      text-decoration: none;
      font-size: 1rem;
      color: #ddd;
      display: block;
    }

    .sidebar a:hover {
      background: #495057;
      color: white;
      border-left: 4px solid #0d6efd;
    }

    .sidebar .brand {
      font-size: 1.4rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 25px;
    }

    /* Content */
    .content {
      margin-left: 250px;
      padding: 30px;
      transition: margin-left 0.3s ease;
    }

    /* Stats */
    .stats-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-left: 5px solid #007bff;
    }

    .stats-number {
      font-size: 2.3rem;
      font-weight: 700;
    }

    .stats-label {
      color: #777;
      font-weight: 500;
    }

    .stats-icon {
      font-size: 2.8rem;
      opacity: 0.2;
    }

    /* Welcome */
    .welcome-banner {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      padding: 30px;
      border-radius: 15px;
      margin-bottom: 30px;
    }

    /* Mobile Navbar */
    .mobile-nav {
      display: none;
      background: #343a40;
      color: white;
      padding: 12px 15px;
      position: sticky;
      top: 0;
      z-index: 1100;
    }

    .hamburger {
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .content {
        margin-left: 0;
        padding: 20px;
      }

      .mobile-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
    }
  </style>
</head>

<body>

<!-- Mobile Navbar -->
<div class="mobile-nav">
  <span class="hamburger" onclick="toggleSidebar()">☰</span>
  <span>Admin Dashboard</span>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="brand">Admin Panel 🛡️</div>
  <a href="dashboard.php" class="bg-secondary bg-opacity-25">📊 Dashboard</a>
  <a href="manage_users.php">👥 Manage Users</a>
  <a href="manage_employees.php">👨‍💼 Employee Details</a>
  <a href="manage_employers.php">🏢 Employer Details</a>
  <a href="manage_jobs.php">💼 Job Management</a>
  <a href="../logout.php" class="text-danger mt-4">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content" onclick="closeSidebar()">

  <div class="welcome-banner">
    <h2>Hi-TechLink Job Portal 👋</h2>
    <p class="mb-0 opacity-75">Welcome back, Admin!</p>
  </div>

  <!-- Stats -->
  <div class="row g-4">
    <div class="col-md-4">
      <div class="stats-card" style="border-left-color:#0d6efd;">
        <div>
          <div class="stats-number"><?= $user_count ?></div>
          <div class="stats-label">Total Users</div>
        </div>
        <div class="stats-icon">👥</div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="stats-card" style="border-left-color:#28a745;">
        <div>
          <div class="stats-number"><?= $job_count ?></div>
          <div class="stats-label">Active Jobs</div>
        </div>
        <div class="stats-icon">💼</div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="stats-card" style="border-left-color:#ffc107;">
        <div>
          <div class="stats-number"><?= $app_count ?></div>
          <div class="stats-label">Applications</div>
        </div>
        <div class="stats-icon">📝</div>
      </div>
    </div>
  </div>

</div>

<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
  }

  function closeSidebar() {
    if (window.innerWidth <= 768) {
      document.getElementById('sidebar').classList.remove('show');
    }
  }
</script>

</body>
</html>
