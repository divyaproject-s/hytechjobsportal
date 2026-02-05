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
    <title>Employee Details</title>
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

        /* Table Card */
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .table th {
            font-size: 0.8rem;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table td {
            font-size: 0.9rem;
            vertical-align: top;
        }

        .qual-list,
        .exp-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .qual-list li,
        .exp-list li {
            margin-bottom: 6px;
            padding-bottom: 6px;
            border-bottom: 1px solid #eee;
        }

        .qual-list li:last-child,
        .exp-list li:last-child {
            border-bottom: none;
        }

        .badge-skill {
            background-color: #e9ecef;
            color: #495057;
            margin: 2px;
            font-weight: normal;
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
    <span>Employee Details</span>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="text-center mb-4 fw-bold fs-4 text-white">Admin Panel 🛡️</div>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="manage_users.php">👥 Manage Users</a>
    <a href="manage_employees.php" class="bg-secondary bg-opacity-25">👨‍💼 Employee Details</a>
    <a href="manage_employers.php">🏢 Employer Details</a>
    <a href="manage_jobs.php">💼 Job Management</a>
    <a href="../logout.php" class="text-danger mt-4">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content" onclick="closeSidebar()">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="mb-2">👨‍💼 Employee Directory</h3>
        <a href="export_employee.php" class="btn btn-success rounded-pill px-4">
            Download All Employees
        </a>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name & Email</th>
                        <th>Contact</th>
                        <th>Qualification</th>
                        <th>Experience</th>
                        <th>Skills</th>
                        <th>Location</th>
                        <th>Profile</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT u.id as u_id, u.name, u.email, e.*
                            FROM users u
                            LEFT JOIN employee_details e ON u.id = e.user_id
                            WHERE u.role='employee'";
                    $res = $conn->query($sql);

                    while ($row = $res->fetch_assoc()):
                    ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($row['name']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($row['email']) ?></div>
                            </td>

                            <td>
                                <div class="small">📞 <?= htmlspecialchars($row['mobile'] ?? '-') ?></div>
                                <div class="small text-muted">🎂 <?= htmlspecialchars($row['dob'] ?? '-') ?> (<?= htmlspecialchars($row['gender'] ?? '-') ?>)</div>
                            </td>

                            <td>
                                <ul class="qual-list">
                                    <?php
                                    $quals = json_decode($row['qualification'], true);
                                    if ($quals && is_array($quals)) {
                                        foreach ($quals as $q) {
                                            echo "<li><strong>{$q['course']}</strong><br>
                                                  <span class='text-muted small'>{$q['college']} ({$q['start_year']}-{$q['end_year']})</span></li>";
                                        }
                                    } else {
                                        echo "<li>" . htmlspecialchars($row['qualification'] ?? '-') . "</li>";
                                    }
                                    ?>
                                </ul>
                            </td>

                            <td>
                                <ul class="exp-list">
                                    <?php
                                    if ($row['experience'] === 'Fresher') {
                                        echo "<li><span class='badge bg-info'>Fresher</span></li>";
                                    } else {
                                        $exps = json_decode($row['experience'], true);
                                        if ($exps && is_array($exps)) {
                                            foreach ($exps as $e) {
                                                echo "<li><strong>{$e['designation']}</strong> at {$e['company']}
                                                      <br><span class='text-muted small'>{$e['years']} yrs ({$e['start_year']}-{$e['end_year']})</span></li>";
                                            }
                                        }
                                    }
                                    ?>
                                </ul>
                            </td>

                            <td>
                                <?php
                                foreach (explode(',', $row['skills'] ?? '') as $skill) {
                                    if (trim($skill)) {
                                        echo "<span class='badge badge-skill'>" . htmlspecialchars(trim($skill)) . "</span>";
                                    }
                                }
                                ?>
                            </td>

                            <td class="small">
                                <?= htmlspecialchars($row['city'] ?? '-') ?>,
                                <?= htmlspecialchars($row['state'] ?? '-') ?><br>
                                <span class="text-muted"><?= htmlspecialchars($row['country'] ?? '-') ?></span>
                            </td>

                            <td>
                                <?php if (!empty($row['profile_img'])): ?>
                                    <img src="../uploads/images/<?= htmlspecialchars($row['profile_img']) ?>"
                                         width="45" height="45"
                                         class="rounded-circle shadow-sm border">
                                <?php else: ?>
                                    <div class="bg-light rounded-circle text-center pt-2"
                                         style="width:45px;height:45px;font-size:20px;">👤</div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="export_employee.php?id=<?= $row['u_id'] ?>"
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    PDF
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
