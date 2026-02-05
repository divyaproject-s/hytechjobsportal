
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

date_default_timezone_set('Asia/Kolkata');

$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update = $conn->prepare(
            "UPDATE users SET reset_token=?, reset_expires_at=? WHERE email=?"
        );
        $update->bind_param("sss", $token, $expiry, $email);

        if ($update->execute()) {
            $resetLink = "http://localhost/Myprojects/hytechjobsportal/reset_password.php?token=$token";
            
            // Styled Email Message
            $msg = "
            <div class='text-center'>
                <p>Click the button below to reset your password:</p>
                <a href='$resetLink' class='btn btn-success fw-bold px-4 py-2' style='border-radius: 50px;'>
                    Reset Password
                </a>
                <p class='small text-muted mt-2'>This link expires in 1 hour.</p>
            </div>";
            
            $msgType = "success";
        } else {
            $msg = "DB update failed";
            $msgType = "danger";
        }
    } else {
        $msg = "No account found with this email";
        $msgType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Forgot Password | Job Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: #eef2f5;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .card-custom {
            max-width: 500px;
            width: 100%;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <div class="container d-flex flex-column align-items-center">
        <div class="text-center mb-4">
            <h1 class="fw-bold" style="background: linear-gradient(45deg, #ff00cc, #3333ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2.2rem;">
                Hi-TechLink Job Portal
            </h1>
        </div>
        <div class="card-custom">
        <h3 class="fw-bold text-center mb-4">Forgot Password? 🔒</h3>
        <p class="text-muted text-center mb-4">Enter your email to generate a reset link.</p>

        <?php if ($msg): ?>
            <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                <?= $msg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <button class="btn btn-primary w-100 py-2">Generate Reset Link</button>
        </form>

        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none">Back to Login</a>
        </div>
    </div>

</body>

</html>
