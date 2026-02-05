<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Job Management</title>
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

        /* Content */
        .content {
            margin-left: 250px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }

        /* Card */
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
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

        /* Mobile */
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
    <span>Job Management</span>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="text-center mb-4 fw-bold fs-4 text-white">Admin Panel 🛡️</div>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="manage_users.php">👥 Manage Users</a>
    <a href="manage_employees.php">👨‍💼 Employee Details</a>
    <a href="manage_employers.php">🏢 Employer Details</a>
    <a href="manage_jobs.php" class="bg-secondary bg-opacity-25">💼 Job Management</a>
    <a href="../logout.php" class="text-danger mt-4">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content" onclick="closeSidebar()">

    <h3 class="mb-4">💼 All Posted Jobs</h3>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Vacancies</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT jobs.*, employers.company_name
                            FROM jobs
                            LEFT JOIN employer_details AS employers
                            ON jobs.employer_id = employers.user_id
                            ORDER BY jobs.id DESC";
                    $res = $conn->query($sql);

                    while ($row = $res->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['job_title']) ?></td>
                            <td><?= htmlspecialchars($row['company_name'] ?? 'Unknown') ?></td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td><?= htmlspecialchars($row['salary']) ?></td>
                            <td><?= htmlspecialchars($row['vacancy_count'] ?? 1) ?></td>
                            <td>
                                <a href="view_applications.php?job_id=<?= $row['id'] ?>"
                                   class="btn btn-sm btn-info text-white mb-1">
                                    View Apps
                                </a>
                                <a href="../employer/delete_job.php?id=<?= $row['id'] ?>"
                                   class="btn btn-sm btn-danger mb-1"
                                   onclick="return confirm('Delete this job?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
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
