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
    <title>Employer Details</title>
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

        .company-logo-sm {
            height: 40px;
            width: 40px;
            object-fit: contain;
            border-radius: 6px;
            border: 1px solid #eee;
            background: #fff;
            margin-right: 10px;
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
    <span>Employer Details</span>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="text-center mb-4 fw-bold fs-4 text-white">Admin Panel 🛡️</div>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="manage_users.php">👥 Manage Users</a>
    <a href="manage_employees.php">👨‍💼 Employee Details</a>
    <a href="manage_employers.php" class="bg-secondary bg-opacity-25">🏢 Employer Details</a>
    <a href="manage_jobs.php">💼 Job Management</a>
    <a href="../logout.php" class="text-danger mt-4">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content" onclick="closeSidebar()">

    <h3 class="mb-4">🏢 Employer Directory</h3>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Company</th>
                        <th>Official Email</th>
                        <th>Phone</th>
                        <th>HR Contact</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT u.name AS username, u.email, e.*
                            FROM users u
                            LEFT JOIN employer_details e ON u.id = e.user_id
                            WHERE u.role='employer'";
                    $res = $conn->query($sql);

                    while ($row = $res->fetch_assoc()):
                        $logo = !empty($row['company_logo'])
                            ? "../uploads/logos/" . htmlspecialchars($row['company_logo'])
                            : "https://cdn-icons-png.flaticon.com/512/4300/4300059.png";
                    ?>
                        <tr>
                            <td class="fw-bold d-flex align-items-center">
                                <img src="<?= $logo ?>" class="company-logo-sm">
                                <?= htmlspecialchars($row['company_name'] ?? $row['username']) ?>
                            </td>

                            <td><?= htmlspecialchars($row['company_email'] ?? $row['email']) ?></td>

                            <td><?= htmlspecialchars($row['company_phone'] ?? '-') ?></td>

                            <td>
                                <?= htmlspecialchars($row['hr_name'] ?? '-') ?><br>
                                <small class="text-muted"><?= htmlspecialchars($row['hr_phone'] ?? '-') ?></small>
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
