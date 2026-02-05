<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header('Location: ../login.php');
    exit;
}
include '../db.php';

$id = $_SESSION['user_id'];
$q = $conn->query("SELECT u.name,u.email,e.*
                   FROM users u
                   JOIN employee_details e ON u.id=e.user_id
                   WHERE u.id=$id");
$data = $q->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Desktops & Standard View */
        body {
            background-color: #f5f7fa;
            font-family: 'Poppins', sans-serif;
        }

        .profile-card {
            border: none;
            border-radius: 12px;
            background: #fff;
            overflow: hidden;
        }

        .profile-sidebar {
            padding: 30px;
            text-align: center;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #eef2f5;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .info-row {
            margin-bottom: 15px;
            font-size: 0.95rem;
            color: #555;
        }

        .label {
            font-weight: 600;
            color: #333;
            margin-right: 5px;
        }

        /* ===== Mobile Optimization ===== */
@media (max-width: 576px) {

    body {
        padding: 0 5px;
    }

    .container {
        margin-top: 20px !important;
        margin-bottom: 20px !important;
    }

    /* Header */
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start !important;
    }

    .d-flex.justify-content-between h3 {
        font-size: 1.3rem;
    }

    /* Profile Card */
    .profile-card {
        border-radius: 12px;
    }

    .profile-sidebar {
        padding: 20px 15px;
    }

    .profile-img {
        width: 100px;
        height: 100px;
        margin-bottom: 12px;
    }

    /* Buttons */
    .profile-sidebar .btn {
        font-size: 0.9rem;
        padding: 8px;
    }

    /* Section titles */
    .section-title {
        font-size: 1rem;
    }

    /* Info rows stack */
    .info-row {
        font-size: 0.9rem;
    }

    .info-row .col-sm-4,
    .info-row .col-sm-6 {
        margin-bottom: 6px;
    }

    /* Resume button */
    .btn-sm {
        font-size: 0.8rem;
    }
}

    </style>
</head>

<body>

    <div class="container mt-5 mb-5">

        <div class="text-center mb-4">
            <h1 class="fw-bold" style="background: linear-gradient(45deg, #ff00cc, #3333ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2.5rem;">
                Hi-TechLink Job Portal
            </h1>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">My Profile</h3>
            <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">← Back to Dashboard</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 12px;">
            <i class="fa fa-check-circle me-2"></i> <strong>Success!</strong> Your profile has been updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-md-4 mb-4">
                <div class="card profile-card shadow-sm h-100">
                    <div class="profile-sidebar">
                        <?php
                        $img = !empty($data['profile_img']) ? "../uploads/images/" . $data['profile_img'] : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
                        ?>
                        <img src="<?= $img ?>" class="profile-img shadow-sm" alt="Profile">
                        <h4 class="fw-bold"><?= htmlspecialchars($data['name']) ?></h4>
                        <p class="text-muted mb-1"><?= htmlspecialchars($data['email']) ?></p>
                        <?php 
                        $sidebarQual = 'N/A';
                        $sidebarQuals = json_decode($data['qualification'], true);
                        if ($sidebarQuals && is_array($sidebarQuals)) {
                            // Support both new 'course' and legacy 'type'
                            $sidebarQual = $sidebarQuals[0]['course'] ?? ($sidebarQuals[0]['type'] ?? 'N/A');
                        }
                        ?>
                        <p class="badge bg-primary text-wrap" style="max-width: 100%;"><?= htmlspecialchars($sidebarQual) ?></p>

                        <div class="mt-4">
                            <a href="edit_profile.php" class="btn btn-primary w-100 rounded-pill">✏️ Edit Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Details -->
            <div class="col-md-8">
                <div class="card profile-card shadow-sm p-4">

                    <h5 class="section-title">👤 Personal Details</h5>
                    <div class="row info-row">
                        <div class="col-sm-6"><span class="label">📅 DOB:</span> <?= $data['dob'] ?? '-' ?></div>
                        <div class="col-sm-6"><span class="label">🚻 Gender:</span> <?= $data['gender'] ?? '-' ?></div>
                    </div>
                    <div class="row info-row">
                        <div class="col-sm-6"><span class="label">📞 Mobile:</span> <?= $data['mobile'] ?? '-' ?></div>
                    </div>

                    <h5 class="section-title mt-4">🎓 Professional Info</h5>
                    
                    <!-- Qualifications List -->
                    <div class="mb-3">
                        <span class="label">🎓 Qualifications:</span>
                        <div class="mt-2 ps-3 border-start">
                            <?php 
                            $quals = json_decode($data['qualification'], true);
                            if ($quals && is_array($quals)):
                                foreach ($quals as $q): 
                                    $course_display = $q['course'] ?? ($q['type'] ?? 'N/A');
                                ?>
                                    <div class="mb-2">
                                        <strong><?= htmlspecialchars($course_display) ?></strong> - <?= htmlspecialchars($q['college']) ?> 
                                        <small class="text-muted">(<?= $q['start_year'] ?> - <?= $q['end_year'] ?>)</small>
                                    </div>
                                <?php endforeach;
                            else: ?>
                                <span class="text-muted">No qualifications added.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Experience List -->
                    <div class="mb-3 mt-4">
                        <span class="label">💼 Work Experience:</span>
                        <div class="mt-2 ps-3 border-start">
                            <?php 
                            if ($data['experience'] === 'Fresher'): ?>
                                <span class="badge bg-success">Fresher</span>
                            <?php else: 
                                $exps = json_decode($data['experience'], true);
                                if ($exps && is_array($exps)):
                                    foreach ($exps as $e): ?>
                                        <div class="mb-2">
                                            <strong><?= htmlspecialchars($e['designation'] ?? 'Staff') ?></strong> at <?= htmlspecialchars($e['company']) ?>
                                            <small class="text-muted d-block"><?= htmlspecialchars($e['years']) ?> Years (<?= $e['start_year'] ?> - <?= $e['end_year'] ?>)</small>
                                        </div>
                                    <?php endforeach;
                                else: ?>
                                    <span class="text-muted">No experience history added.</span>
                                <?php endif;
                            endif; ?>
                        </div>
                    </div>

                    <div class="row info-row mt-4">
                        <div class="col-sm-12"><span class="label">💡 Skills:</span> <?= $data['skills'] ?? '-' ?></div>
                    </div>

                    <h5 class="section-title mt-4">📍 Location</h5>
                    <div class="row info-row">
                        <div class="col-sm-4"><span class="label">City:</span> <?= $data['city'] ?? '-' ?></div>
                        <div class="col-sm-4"><span class="label">State:</span> <?= $data['state'] ?? '-' ?></div>
                        <div class="col-sm-4"><span class="label">Country:</span> <?= $data['country'] ?? '-' ?></div>
                    </div>


                </div>
            </div>
        </div>
    </div>

</body>

</html>