<?php
session_start();
include 'db.php';

/* Safety check */
if (!isset($_POST['login_id'], $_POST['password'])) {
    die("Invalid Request");
}

$login_id = trim($_POST['login_id']);
$password = $_POST['password'];

/**
 * STRATEGY: Mixed Login
 * 1. Admin -> Email Only
 * 2. Employee/Employer -> Mobile Only
 */

$user = null;

// 1. Check if it's an Admin Email
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
$stmt->bind_param("s", $login_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
}

// 2. If not Admin, check Employee Mobile
if (!$user) {
    $stmt = $conn->prepare("
        SELECT u.* 
        FROM users u 
        JOIN employee_details e ON u.id = e.user_id 
        WHERE e.mobile = ?
    ");
    $stmt->bind_param("s", $login_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
}

// 3. If still not found, check Employer Mobile
if (!$user) {
    $stmt = $conn->prepare("
        SELECT u.* 
        FROM users u 
        JOIN employer_details ed ON u.id = ed.user_id 
        WHERE ed.hr_phone = ? OR ed.company_phone = ?
    ");
    $stmt->bind_param("ss", $login_id, $login_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
}

/**
 * VERIFY PASSWORD
 */
if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['user_name'] = $user['name'];

    // Redirect based on role
    switch ($user['role']) {
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'employee':
            header("Location: employee/dashboard.php");
            break;
        case 'employer':
            header("Location: employer/dashboard.php");
            break;
        default:
            header("Location: index.php");
    }
    exit;

} else {
    // FAILED: Redirect back with error flag
    header("Location: login.php?error=invalid");
    exit;
}
?>
