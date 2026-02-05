<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employer') {
  header('Location: ../login.php');
  exit;
}

include '../db.php';

$employer_id = $_SESSION['user_id'];

$sql = "
SELECT 
  job_applications.id AS app_id,
  jobs.job_title,
  users.name AS employee_name,
  users.email AS employee_email,
  job_applications.applied_at,
  job_applications.status
FROM job_applications
JOIN jobs ON job_applications.job_id = jobs.id
JOIN users ON job_applications.employee_id = users.id
LEFT JOIN employee_details ON users.id = employee_details.user_id
WHERE jobs.employer_id = ?
ORDER BY job_applications.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Job Applications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* ===== Mobile responsiveness ===== */
@media (max-width: 576px) {

  body {
    padding: 0 8px;
  }

  /* Table card adjustments */
  .table-card {
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
  }

  /* Table responsiveness */
  .table-responsive {
    overflow-x: auto; /* allow horizontal scroll on small screens */
  }

  .table thead {
    font-size: 0.85rem;
  }

  .table td, .table th {
    font-size: 0.8rem;
    padding: 6px 8px;
    white-space: nowrap; /* prevent text wrapping */
  }

  /* Applicant name smaller font */
  .applicant-name {
    font-size: 0.9rem;
  }
}

  </style>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
</head>

<body>

  <div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold">📩 Received Applications</h3>
      <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">← Back to Dashboard</a>
    </div>

    <div class="table-card">
      <?php if ($result->num_rows > 0): ?>
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th class="p-3">Job Role</th>
              <th class="p-3">Candidate</th>
              <th class="p-3">Applied On</th>
              <th class="p-3">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()) {
              $statusClass = match ($row['status']) {
                'approved' => 'bg-success',
                'rejected' => 'bg-danger',
                default => 'bg-warning text-dark'
              };
              ?>
              <tr>
                <td class="p-3"><?= htmlspecialchars($row['job_title']) ?></td>
                <td class="p-3">
                  <div class="applicant-name"><?= htmlspecialchars($row['employee_name']) ?></div>
                  <small class="text-muted"><?= htmlspecialchars($row['employee_email']) ?></small>
                </td>
                <td class="p-3 text-muted"><?= date('d M Y', strtotime($row['applied_at'])) ?></td>

                <td class="p-3">
                  <span class="badge <?= $statusClass ?> rounded-pill px-3"><?= ucfirst($row['status']) ?></span>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="text-center py-5 text-muted">
          <h4>📭 No applications received yet.</h4>
        </div>
      <?php endif; ?>
    </div>

  </div>

</body>

</html>