<?php
session_start();
include 'db.php';

date_default_timezone_set('Asia/Kolkata');

$msg = "";
$msgType = "";

// 1️⃣ Token get pannrom
$token = $_GET['token'] ?? "";

if (empty($token)) {
    die("Invalid request. Token missing.");
}

// 2️⃣ Current time (PHP)
$currentTime = date("Y-m-d H:i:s");

// 3️⃣ Token + expiry check (CORRECT WAY)
$stmt = $conn->prepare(
    "SELECT id FROM users 
     WHERE reset_token = ? 
     AND reset_expires_at > ?"
);
$stmt->bind_param("ss", $token, $currentTime);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    die("Invalid or expired token. <a href='forgot_password.php'>Try again</a>");
}

$stmt->bind_result($user_id);
$stmt->fetch();

// 4️⃣ Password update
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $msg = "Passwords do not match!";
        $msgType = "danger";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $update = $conn->prepare(
            "UPDATE users 
             SET password=?, reset_token=NULL, reset_expires_at=NULL 
             WHERE id=?"
        );
        $update->bind_param("si", $hashed_password, $user_id);

        if ($update->execute()) {
            $msg = "Password updated successfully! <a href='login.php' class='alert-link'>Login Now</a>";
            $msgType = "success";
            $token = ""; // form hide
        } else {
            $msg = "Error updating password.";
            $msgType = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Reset Password | Job Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .card-custom {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .card-custom h3 {
            color: #2d3748;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .form-label {
            font-weight: 500;
            color: #4a5568;
            font-size: 0.95rem;
        }

        /* Input Group styling */
        .input-group {
            background: #fff;
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .input-group:focus-within {
            border-color: #4299e1;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15);
        }

        .form-control {
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            color: #2d3748;
        }

        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }

        /* Eye Icon Button */
        .input-group-text {
            border: none;
            background: transparent;
            color: #a0aec0;
            cursor: pointer;
            padding-right: 20px;
            transition: color 0.2s;
        }

        .input-group-text:hover {
            color: #4299e1;
        }

        /* Action Button */
        .btn-primary {
            background: linear-gradient(to right, #4299e1, #3182ce);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(66, 153, 225, 0.3);
            background: linear-gradient(to right, #3182ce, #2b6cb0);
        }

        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            border: none;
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
        <h3 class="text-center mb-2">Reset Password</h3>
        <p class="text-center text-muted mb-4 small">Enter your new secure password below</p>

        <?php if ($msg): ?>
            <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                <?= $msg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($token)): ?>
        <form method="post">
            
            <!-- New Password -->
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="new_pass" class="form-control" placeholder="Create new password" required>
                    <span class="input-group-text" onclick="togglePass('new_pass', 'icon_new')">
                        <i class="fa fa-eye" id="icon_new"></i>
                    </span>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <input type="password" name="confirm_password" id="confirm_pass" class="form-control" placeholder="Confirm new password" required>
                    <span class="input-group-text" onclick="togglePass('confirm_pass', 'icon_confirm')">
                        <i class="fa fa-eye" id="icon_confirm"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary w-100">Update Password</button>
        </form>
        <?php endif; ?>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>

</body>
</html>
