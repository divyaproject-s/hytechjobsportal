<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Account | Job Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
body {
    background: #eef2f5;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    min-height: 100svh;
    display: flex;
    justify-content: center;
    padding: env(safe-area-inset-top) 12px env(safe-area-inset-bottom);
}


/* Card */
.register-card {
     margin: 20px auto;
    width: 100%;
    max-width: 420px; /* 🔥 perfect mobile width */
    background: #fff;
    padding: 32px 24px;
    border-radius: 16px;
    margin-top: 15px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
}



/* Main heading */
.register-card h2 {
    font-size: 1.35rem;
}

/* Section titles */
.section-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #007bff;
    border-bottom: 1px solid #eee;
    padding-bottom: 6px;
    margin: 24px 0 14px;
}

/* Labels */
label {
    font-size: 13px;
    margin-bottom: 6px;
}

    /* Inputs */
    .form-control,
    .form-select {
        height: 46px; /* 🔥 mobile friendly */
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 14px;
        border: 1px solid #ddd;
    }

    textarea.form-control {
        height: auto;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
    }

    /* Button */
    .btn-register {
        height: 48px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 14px;
    }

    .hidden {
        display: none;
    }

    /* Dynamic Row Styles */
    .dynamic-row {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        position: relative;
        border: 1px dashed #dee2e6;
    }

    .btn-add {
        background: #28a745;
        color: white;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: 0.3s;
    }
    
    .btn-add:hover { background: #218838; }

    .btn-remove {
        background: #dc3545;
        color: white;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: 0.3s;
    }

    .btn-remove:hover { background: #c82333; }

    .skill-input-group {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }

    /* Desktop enhancement */
    @media (min-width: 768px) {
        .register-card {
            max-width: 900px;
            padding: 40px;
        }

        .register-card h2 {
            font-size: 2rem;
        }
    }


    </style>
</head>

<body>

    <div class="container">
        <div class="text-center mt-4">
            <h1 class="fw-bold" style="background: linear-gradient(45deg, #ff00cc, #3333ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2.2rem;">
                Hi-TechLink Job Portal
            </h1>
        </div>
        <div class="register-card">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">Create an Account 🚀</h2>
                <p class="text-muted">Join us to find your dream job or hire top talent</p>
            </div>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> This email is already registered. Please login or use a different email.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'mobile_exists'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> This mobile number is already registered. Please use a different number.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'no_role'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Please select a valid role (Employee or Employer).
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="post" action="process_register.php" enctype="multipart/form-data">

                <!-- Role Selection -->
                <div class="row justify-content-center mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">I want to register as: <span class="text-danger">*</span></label>
                        <select name="role" id="role" class="form-select border-primary" required
                            onchange="toggleRole()">
                            <option value="">-- Select Role --</option>
                            <option value="employee">👨‍ Job Seeker (Employee)</option>
                            <option value="employer">🏢 Employer (Company)</option>
                        </select>
                    </div>
                </div>

                <!-- Common Fields -->
                <div id="commonFields" class="hidden">
                    <h5 class="section-title">👤 Basic Information</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Create a strong password" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                👁️
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ================= EMPLOYEE FIELDS ================= -->
                <div id="employeeFields" class="hidden">
                    <h5 class="section-title">🎓 Professional Details</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-select">
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Qualifications Section -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-bold">🎓 Qualifications</label>
                        <button type="button" class="btn-add" onclick="addQualification()">+</button>
                    </div>
                    <div id="qualificationContainer">
                        <div class="dynamic-row">
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <input type="text" name="college[]" class="form-control" placeholder="School / College Name">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="course[]" class="form-control" placeholder="Qualification / Course (e.g. 10th, B.Sc)">
                                </div>
                                <div class="col-md-2">
                                    <select name="qual_start_year[]" class="form-select year-select-start">
                                        <option value="">Start</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="qual_end_year[]" class="form-select year-select-end">
                                        <option value="">End</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Experience Section -->
                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                        <div class="d-flex align-items-center gap-3">
                            <label class="fw-bold mb-0">💼 Work Experience</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="isFresher" name="is_fresher" value="yes" onchange="toggleFresher()">
                                <label class="form-check-label text-muted" for="isFresher">I am a Fresher</label>
                            </div>
                        </div>
                        <button type="button" class="btn-add" id="addExpBtn" onclick="addExperience()">+</button>
                    </div>
                    <div id="experienceContainer">
                        <div class="dynamic-row">
                            <div class="row g-2">
                                <div class="col-md-2">
                                    <input type="number" name="exp_years[]" class="form-control exp-field" placeholder="Years">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="designation[]" class="form-control exp-field" placeholder="Designation (e.g. Developer)">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="company_name[]" class="form-control exp-field" placeholder="Company Name">
                                </div>
                                <div class="col-md-2">
                                    <select name="exp_start_year[]" class="form-select year-select exp-field">
                                        <option value="">Start</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="exp_end_year[]" class="form-select year-select exp-field">
                                        <option value="">End</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Skills Section -->
                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                        <label class="fw-bold">🛠️ Skills</label>
                        <button type="button" class="btn-add" onclick="addSkill()">+</button>
                    </div>
                    <div id="skillsContainer">
                        <div class="skill-input-group">
                            <input type="text" name="skills[]" class="form-control" placeholder="e.g. PHP">
                        </div>
                    </div>

                    <h5 class="section-title">📍 Location & Contact</h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>City</label>
                            <input type="text" name="city" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>State</label>
                            <input type="text" name="state" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Country</label>
                            <input type="text" name="country" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label>Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" maxlength="10" class="form-control" required pattern="[0-9]{10}" title="Please enter valid 10 digit mobile number">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Profile Image 🖼️</label>
                        <input type="file" name="profile_img" class="form-control" accept="image/*">
                    </div>

                <!-- Resume Removed per user request -->
                <!-- <div class="mb-3">
                    <label>Upload Resume 📄 (PDF only)</label>
                    <input type="file" name="resume" class="form-control" accept=".pdf">
                </div> -->
                </div>

                <!-- ================= EMPLOYER FIELDS ================= -->
                <div id="employerFields" class="hidden">
                    <h5 class="section-title">🏢 Company Details</h5>

                    <div class="mb-3">
                        <label>Company Name</label>
                        <input type="text" name="company_name" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Company Email 📧</label>
                            <input type="email" name="company_email" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Company Phone 📞</label>
                            <input type="text" name="company_phone" maxlength="10" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Company Address 🌍</label>
                        <textarea name="company_address" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Website 🌐</label>
                        <input type="text" name="company_website" class="form-control">
                    </div>

                    <h5 class="section-title">👤 HR Contact</h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>HR Name</label>
                            <input type="text" name="hr_name" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>HR Phone</label>
                            <input type="text" name="hr_phone" maxlength="10" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>HR Email</label>
                            <input type="email" name="hr_email" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Company Logo 🖼️</label>
                        <input type="file" name="company_logo" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Description 📝</label>
                        <textarea name="company_description" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <button id="submitBtn" class="btn btn-primary w-100 btn-register mt-4 shadow hidden">Create Account</button>

                <div class="d-flex justify-content-center mt-3">
                    <span>Already have an account? <a href="../login.php" class="text-decoration-none fw-bold">Login here</a></span>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleRole() {
            let role = document.getElementById("role").value;

            // Hide everything initially
            document.getElementById("employeeFields").style.display = "none";
            document.getElementById("employerFields").style.display = "none";
            document.getElementById("commonFields").style.display = "none";
            document.getElementById("submitBtn").style.display = "none";

            // Remove required attribute from mobile to avoid blocking form submission when hidden
            document.getElementsByName("mobile")[0].removeAttribute("required");

            // Show based on selection
            if (role === "employee") {
                document.getElementById("employeeFields").style.display = "block";
                document.getElementById("commonFields").style.display = "block";
                document.getElementById("submitBtn").style.display = "block";
                document.getElementsByName("mobile")[0].setAttribute("required", "true");
            } else if (role === "employer") {
                document.getElementById("employerFields").style.display = "block";
                document.getElementById("commonFields").style.display = "block";
                document.getElementById("submitBtn").style.display = "block";
            }
        }

        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye icon
            this.textContent = type === 'password' ? '👁️' : '🙈';
        });

        // Helper to get year options
        function getYearOptions(placeholder, showPresent = false) {
            let currentYear = new Date().getFullYear();
            let options = `<option value="">${placeholder}</option>`;
            if (showPresent) {
                options += `<option value="Present">Present</option>`;
            }
            for (let i = currentYear + 5; i >= 1980; i--) {
                options += `<option value="${i}">${i}</option>`;
            }
            return options;
        }

        // Initialize existing year selects
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('select[name="qual_start_year[]"]').forEach(s => s.innerHTML = getYearOptions('Start'));
            document.querySelectorAll('select[name="qual_end_year[]"]').forEach(s => s.innerHTML = getYearOptions('End'));
            document.querySelectorAll('select[name="exp_start_year[]"]').forEach(s => s.innerHTML = getYearOptions('Start'));
            document.querySelectorAll('select[name="exp_end_year[]"]').forEach(s => s.innerHTML = getYearOptions('End', true));
        });

        // Dynamic Field Handlers
        function addQualification() {
            const container = document.getElementById('qualificationContainer');
            const div = document.createElement('div');
            div.className = 'dynamic-row';
            div.innerHTML = `
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="college[]" class="form-control" placeholder="School / College Name">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="course[]" class="form-control" placeholder="Qualification / Course">
                    </div>
                    <div class="col-md-2">
                        <select name="qual_start_year[]" class="form-select">
                            ${getYearOptions('Start')}
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <select name="qual_end_year[]" class="form-select">
                            ${getYearOptions('End')}
                        </select>
                        <button type="button" class="btn-remove" onclick="this.closest('.dynamic-row').remove()">×</button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }

        function addExperience() {
            const container = document.getElementById('experienceContainer');
            const div = document.createElement('div');
            div.className = 'dynamic-row';
            div.innerHTML = `
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="number" name="exp_years[]" class="form-control exp-field" placeholder="Years">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="designation[]" class="form-control exp-field" placeholder="Designation">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="company_name[]" class="form-control exp-field" placeholder="Company Name">
                    </div>
                    <div class="col-md-2">
                        <select name="exp_start_year[]" class="form-select exp-field">
                            ${getYearOptions('Start')}
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <select name="exp_end_year[]" class="form-select exp-field">
                            ${getYearOptions('End', true)}
                        </select>
                        <button type="button" class="btn-remove" onclick="this.closest('.dynamic-row').remove()">×</button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }

        function toggleFresher() {
            const isFresher = document.getElementById('isFresher').checked;
            const container = document.getElementById('experienceContainer');
            const addBtn = document.getElementById('addExpBtn');
            const fields = document.querySelectorAll('.exp-field');

            if (isFresher) {
                container.style.display = 'none';
                addBtn.style.display = 'none';
                // Optional: clear fields or disable them
                fields.forEach(f => f.value = '');
            } else {
                container.style.display = 'block';
                addBtn.style.display = 'flex';
            }
        }
        function addSkill() {
            const container = document.getElementById('skillsContainer');
            const div = document.createElement('div');
            div.className = 'skill-input-group';
            div.innerHTML = `
                <input type="text" name="skills[]" class="form-control" placeholder="e.g. Java">
                <button type="button" class="btn-remove" onclick="this.parentNode.remove()">×</button>
            `;
            container.appendChild(div);
        }
    </script>

</body>

</html>