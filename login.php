<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login | Job Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-grad: linear-gradient(135deg, #0060FF 0%, #633BF2 100%);
    }

    body {
      margin: 0;
      min-height: 100svh;
      font-family: 'Poppins', sans-serif;
      background: var(--primary-grad);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
    }

    .login-wrapper {
      display: flex;
      flex-direction: row;
      width: 100%;
      max-width: 1300px;
      min-height: 100svh;
      align-items: center;
      justify-content: center;
      padding: 0 50px;
    }

    /* Brading Section (Left) */
    .branding-section {
      flex: 1.2;
      display: flex;
      justify-content: center;
      padding-right: 50px;
    }

    .branding-section h1 {
      font-size: 3.8rem;
      font-weight: 800;
      line-height: 1.1;
      background: linear-gradient(45deg, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    /* Form Section (Right) */
    .form-section {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-card {
      background: #fff;
      width: 100%;
      max-width: 380px; /* Reduced box size */
      padding: 35px 30px; /* More compact padding */
      border-radius: 35px;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
    }

    .login-header h3 {
      font-weight: 700;
      font-size: 28px;
      color: #1a202c;
      margin-bottom: 5px;
    }

    .login-header p {
      font-size: 14px;
      color: #718096;
      margin-bottom: 30px;
    }

    .form-label {
      font-size: 14px;
      font-weight: 600;
      color: #4a5568;
      margin-left: 10px;
      margin-bottom: 8px;
    }

    .form-control {
      border-radius: 50px;
      padding: 14px 22px;
      font-size: 14px;
      background: #F7FAFC;
      border: 1px solid #EDF2F7;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-control:focus {
      background: #fff;
      border-color: #007bff;
      box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
    }

    .input-group {
      position: relative;
    }

    .password-toggle {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 10;
      cursor: pointer;
      color: #718096;
    }

    .btn-login {
      background: #0084FF;
      color: #fff;
      border-radius: 50px;
      padding: 14px;
      font-weight: 700;
      font-size: 16px;
      margin-top: 15px;
      transition: all 0.3s;
      border: none;
      box-shadow: 0 10px 20px rgba(0, 132, 255, 0.25);
    }

    .btn-login:hover {
      background: #006ED4;
      transform: translateY(-2px);
      box-shadow: 0 15px 30px rgba(0, 132, 255, 0.35);
    }

    .footer-links p {
       color: #718096;
    }

    .footer-links a {
      color: #0084FF;
      text-decoration: none;
      font-weight: 700;
      transition: 0.2s;
    }

    .footer-links a:hover {
      text-decoration: underline;
    }

    /* ONLY MOBILE VIEW MODIFICATIONS */
    @media (max-width: 991px) {
      .login-wrapper {
        flex-direction: column;
        justify-content: flex-start;
        padding: 0 20px; /* Space on left and right */
      }
      .branding-section {
        padding: 60px 20px 30px;
        text-align: center;
        width: 100%;
        justify-content: center;
        flex: none;
      }
      .branding-section h1 {
        font-size: 2.5rem;
        text-align: center;
      }
      .form-section {
        width: 100%;
        padding-top: 10px;
        align-items: center;
        flex: none;
      }
      .login-card {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        padding: 35px 25px;
        border-radius: 35px; /* Full rounded corners for mobile card */
        max-width: 380px;
        margin-bottom: 50px;
      }
    }
  </style>
</head>

<body>

 
  <div class="login-wrapper">
    <!-- Desktop Left Branding -->
    <div class="branding-section">
      <h1>Hi-TechLink<br>Job Portal</h1>
    </div>

    <!-- Desktop Right Login Card -->
    <div class="form-section">
      <div class="login-card">
        <div class="login-header text-center">
            <h3>👋 Welcome Back</h3>
            <p>Login to your account</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2 small border-0 text-center mb-4" style="background: #fff5f5; color: #c53030; border-radius: 12px;">
                Invalid credentials. Please try again.
            </div>
        <?php endif; ?>

        <form method="post" action="process_login.php">
          <div class="mb-4">
            <label class="form-label">Mobile Number</label>
            <input type="text" name="login_id" class="form-control" placeholder="Enter Mobile Number" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="🔒 Password" required style="border-radius: 50px;">
                <span class="password-toggle" onclick="togglePassword()">
                    <i class="fa fa-eye" id="toggleIcon"></i>
                </span>
            </div>
          </div>

          <div class="text-end mb-4">
            <a href="forgot_password.php" class="text-decoration-none small text-muted">Forgot Password?</a>
          </div>

          <button type="submit" class="btn btn-login w-100">
            Login
          </button>
        </form>

        <div class="text-center mt-5 footer-links">
          <p class="small mb-1">Don't have an account?</p>
          <a href="register/register.php">Create an Account</a>
        </div>

        <div class="text-center mt-4">
          <a href="index.php" class="small text-muted text-decoration-none">← Back to Home</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      var passwordField = document.getElementById("password");
      var toggleIcon = document.getElementById("toggleIcon");
      if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
      } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
      }
    }
  </script>

</body>

</html>
