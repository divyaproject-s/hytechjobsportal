<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header('Location: ../login.php');
    exit;
}
include '../db.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT u.name, u.email, ed.* 
        FROM users u 
        JOIN employee_details ed ON u.id = ed.user_id 
        WHERE u.id = $user_id";
$res = $conn->query($sql);
$user = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Job Portal</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Premium Design Variables */
        :root {
            --primary-color: #4facfe;
            --secondary-color: #00f2fe;
            --text-dark: #2d3436;
            --text-muted: #636e72;
            --card-bg: #ffffff;
            --body-bg: #f0f2f5;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            padding-bottom: 50px;
        }

        /* Container & Header */
        .page-header {
            margin-top: 40px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-weight: 700;
            font-size: 1.8rem;
            background: -webkit-linear-gradient(45deg, #0984e3, #6c5ce7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Card Styling */
        .edit-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            padding: 40px;
            margin-bottom: 40px;
        }

        /* Form Controls */
        label {
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #dfe6e9;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fcfcfc;
        }

        .form-control:focus, .form-select:focus {
            border-color: #74b9ff;
            box-shadow: 0 0 0 4px rgba(116, 185, 255, 0.1);
            background-color: #fff;
        }

        .form-control:disabled {
            background-color: #f1f2f6;
            opacity: 0.7;
        }

        /* Section Dividers */
        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #b2bec3;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #dfe6e9;
            padding-bottom: 10px;
        }

        /* Buttons */
        .btn-save {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50px;
            padding: 14px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            box-shadow: 0 10px 20px rgba(79, 172, 254, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
            width: 100%;
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(79, 172, 254, 0.4);
        }

        .btn-back {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 500;
            border: 2px solid #dfe6e9;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .btn-back:hover {
            background-color: #dfe6e9;
            color: var(--text-dark);
        }

        /* File Upload */
        .file-upload-wrapper {
            background: #f8f9fa;
            border: 2px dashed #dfe6e9;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .file-upload-wrapper:hover {
            border-color: #74b9ff;
            background: #f0f8ff;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
                margin-top: 20px;
            }
            
            .edit-card {
                padding: 20px;
            }

            .form-section-title {
                font-size: 1rem;
            }
            
            .btn-save {
                width: 100%;
                font-size: 1rem;
            }

            .dynamic-row .row > div {
                margin-bottom: 5px;
            }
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
    </style>
</head>

<body>
    <div class="container">
        
        <div class="text-center mt-4">
            <h1 class="fw-bold" style="background: linear-gradient(45deg, #ff00cc, #3333ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2.2rem;">
                Hi-TechLink Job Portal
            </h1>
        </div>

        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Edit Profile</h1>
            <a href="my_profile.php" class="btn btn-back text-decoration-none">Cancel</a>
        </div>

        <div class="edit-card">
            <form method="post" action="process_edit_profile.php" enctype="multipart/form-data">

                <!-- Personal Info -->
                <div class="mb-4">
                    <h5 class="form-section-title">Personal Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                            <small class="text-muted" style="font-size: 0.8rem;">Email cannot be changed.</small>
                        </div>
                        <div class="col-md-6">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" value="<?= htmlspecialchars($user['mobile'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="<?= $user['dob'] ?>">
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="mb-4">
                    <h5 class="form-section-title">Location</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label>City</label>
                            <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label>State</label>
                            <input type="text" name="state" class="form-control" value="<?= htmlspecialchars($user['state'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label>Country</label>
                            <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($user['country'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Professional Details (Dynamic) -->
                <div class="mb-4">
                    <h5 class="form-section-title">Professional Details</h5>
                    
                    <!-- Qualifications -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-bold">🎓 Qualifications</label>
                        <button type="button" class="btn-add" onclick="addQualification()">+</button>
                    </div>
                    <div id="qualificationContainer">
                        <?php 
                        $quals = json_decode($user['qualification'], true) ?: [];
                        if (empty($quals)) $quals = [['course'=>'', 'college'=>'', 'start_year'=>'', 'end_year'=>'']];
                        foreach ($quals as $q): 
                            // Handle legacy 'type' key if upgrading existing data
                            $course_val = $q['course'] ?? ($q['type'] ?? '');
                        ?>
                        <div class="dynamic-row">
                            <div class="row g-2">
                                <div class="col-12 col-md-5">
                                    <input type="text" name="college[]" class="form-control" placeholder="School / College Name" value="<?= htmlspecialchars($q['college']) ?>">
                                </div>
                                <div class="col-12 col-md-3">
                                    <input type="text" name="course[]" class="form-control" placeholder="Course / Degree" value="<?= htmlspecialchars($course_val) ?>">
                                </div>
                                <div class="col-6 col-md-2">
                                    <select name="qual_start_year[]" class="form-select year-select-start" data-selected="<?= $q['start_year'] ?>">
                                        <option value="">Start</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 d-flex gap-2">
                                    <select name="qual_end_year[]" class="form-select year-select-end" data-selected="<?= $q['end_year'] ?>">
                                        <option value="">End</option>
                                    </select>
                                    <button type="button" class="btn-remove" onclick="this.closest('.dynamic-row').remove()">×</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Work Experience -->
                    <div class="d-flex justify-content-between align-items-center mb-2 mt-4">
                        <div class="d-flex align-items-center gap-3">
                            <label class="fw-bold mb-0">💼 Work Experience</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="isFresher" name="is_fresher" value="yes" 
                                    <?= ($user['experience'] === 'Fresher') ? 'checked' : '' ?> onchange="toggleFresher()">
                                <label class="form-check-label text-muted" for="isFresher">I am a Fresher</label>
                            </div>
                        </div>
                        <button type="button" class="btn-add" id="addExpBtn" onclick="addExperience()" 
                            style="display: <?= ($user['experience'] === 'Fresher') ? 'none' : 'flex' ?>;">+</button>
                    </div>
                    <div id="experienceContainer" style="display: <?= ($user['experience'] === 'Fresher') ? 'none' : 'block' ?>;">
                        <?php 
                        $exps = json_decode($user['experience'], true) ?: [];
                        if (empty($exps) && $user['experience'] !== 'Fresher') $exps = [['years'=>'', 'designation'=>'', 'company'=>'', 'start_year'=>'', 'end_year'=>'']];
                        foreach ($exps as $e): ?>
                        <div class="dynamic-row">
                            <div class="row g-2">
                                <div class="col-4 col-md-2">
                                    <input type="number" name="exp_years[]" class="form-control exp-field" placeholder="Years" value="<?= $e['years'] ?>">
                                </div>
                                <div class="col-8 col-md-3">
                                    <input type="text" name="designation[]" class="form-control exp-field" placeholder="Designation" value="<?= htmlspecialchars($e['designation'] ?? '') ?>">
                                </div>
                                <div class="col-12 col-md-3">
                                    <input type="text" name="company_name[]" class="form-control exp-field" placeholder="Company Name" value="<?= htmlspecialchars($e['company']) ?>">
                                </div>
                                <div class="col-6 col-md-2">
                                    <select name="exp_start_year[]" class="form-select year-select-start exp-field" data-selected="<?= $e['start_year'] ?>">
                                        <option value="">Start</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 d-flex gap-2">
                                    <select name="exp_end_year[]" class="form-select year-select-end exp-field" data-selected="<?= $e['end_year'] ?>">
                                        <option value="">End</option>
                                    </select>
                                    <button type="button" class="btn-remove" onclick="this.closest('.dynamic-row').remove()">×</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Skills -->
                    <div class="d-flex justify-content-between align-items-center mb-2 mt-4">
                        <label class="fw-bold">🛠️ Skills</label>
                        <button type="button" class="btn-add" onclick="addSkill()">+</button>
                    </div>
                    <div id="skillsContainer">
                        <?php 
                        $skills_arr = explode(", ", $user['skills'] ?? '');
                        foreach ($skills_arr as $skill): if(empty($skill)) continue; ?>
                        <div class="skill-input-group">
                            <input type="text" name="skills[]" class="form-control" placeholder="e.g. PHP" value="<?= htmlspecialchars($skill) ?>">
                            <button type="button" class="btn-remove" onclick="this.parentNode.remove()">×</button>
                        </div>
                        <?php endforeach; 
                        if (empty($skills_arr[0])): ?>
                        <div class="skill-input-group">
                            <input type="text" name="skills[]" class="form-control" placeholder="e.g. PHP">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Profile Picture -->
                <div class="mb-5">
                    <h5 class="form-section-title">Profile Picture</h5>
                    <div class="row g-4">
                        <div class="col-md-6 mx-auto">
                            <label class="d-block mb-2">Upload Your Photo</label>
                            <div class="file-upload-wrapper">
                                <?php if (!empty($user['profile_img'])): ?>
                                    <div class="mb-3">
                                        <img src="../uploads/images/<?= $user['profile_img'] ?>" width="80" height="80" class="rounded-circle shadow-sm" style="object-fit:cover;">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="profile_img" class="form-control" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button class="btn btn-save">Save Changes</button>

            </form>
        </div>
    </div>
</body>
<script>
    // Helper to get year options
    function getYearOptions(placeholder, selectedValue = '', showPresent = false) {
        let currentYear = new Date().getFullYear();
        let options = `<option value="">${placeholder}</option>`;
        if (showPresent) {
            let presentSelected = (selectedValue === 'Present') ? 'selected' : '';
            options += `<option value="Present" ${presentSelected}>Present</option>`;
        }
        for (let i = currentYear + 5; i >= 1980; i--) {
            let selected = (i == selectedValue) ? 'selected' : '';
            options += `<option value="${i}" ${selected}>${i}</option>`;
        }
        return options;
    }

    // Initialize existing year selects
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('select[name="qual_start_year[]"]').forEach(s => {
            let selected = s.getAttribute('data-selected');
            s.innerHTML = getYearOptions('Start', selected);
        });
        document.querySelectorAll('select[name="qual_end_year[]"]').forEach(s => {
            let selected = s.getAttribute('data-selected');
            s.innerHTML = getYearOptions('End', selected);
        });
        document.querySelectorAll('select[name="exp_start_year[]"]').forEach(s => {
            let selected = s.getAttribute('data-selected');
            s.innerHTML = getYearOptions('Start', selected);
        });
        document.querySelectorAll('select[name="exp_end_year[]"]').forEach(s => {
            let selected = s.getAttribute('data-selected');
            s.innerHTML = getYearOptions('End', selected, true);
        });
    });

    function toggleFresher() {
        const isFresher = document.getElementById('isFresher').checked;
        const container = document.getElementById('experienceContainer');
        const addBtn = document.getElementById('addExpBtn');
        const fields = document.querySelectorAll('.exp-field');

        if (isFresher) {
            container.style.display = 'none';
            addBtn.style.display = 'none';
            fields.forEach(f => f.value = '');
        } else {
            container.style.display = 'block';
            addBtn.style.display = 'flex';
        }
    }

    function addQualification() {
        const container = document.getElementById('qualificationContainer');
        const div = document.createElement('div');
        div.className = 'dynamic-row';
        div.innerHTML = `
            <div class="row g-2">
                <div class="col-12 col-md-5">
                    <input type="text" name="college[]" class="form-control" placeholder="School / College Name">
                </div>
                <div class="col-12 col-md-3">
                    <input type="text" name="course[]" class="form-control" placeholder="Course / Degree">
                </div>
                <div class="col-6 col-md-2">
                    <select name="qual_start_year[]" class="form-select border-primary">${getYearOptions('Start')}</select>
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <select name="qual_end_year[]" class="form-select border-primary">${getYearOptions('End')}</select>
                    <button type="button" class="btn-remove" onclick="this.closest('.dynamic-row').remove()">×</button>
                </div>
            </div>`;
        container.appendChild(div);
    }

    function addExperience() {
        const container = document.getElementById('experienceContainer');
        const div = document.createElement('div');
        div.className = 'dynamic-row';
        div.innerHTML = `
            <div class="row g-2">
                <div class="col-4 col-md-2">
                    <input type="number" name="exp_years[]" class="form-control exp-field" placeholder="Years">
                </div>
                <div class="col-8 col-md-3">
                    <input type="text" name="designation[]" class="form-control exp-field" placeholder="Designation">
                </div>
                <div class="col-12 col-md-3">
                    <input type="text" name="company_name[]" class="form-control exp-field" placeholder="Company Name">
                </div>
                <div class="col-6 col-md-2">
                    <select name="exp_start_year[]" class="form-select exp-field">${getYearOptions('Start')}</select>
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <select name="exp_end_year[]" class="form-select exp-field">${getYearOptions('End', '', true)}</select>
                    <button type="button" class="btn-remove" onclick="this.closest('.dynamic-row').remove()">×</button>
                </div>
            </div>`;
        container.appendChild(div);
    }

    function addSkill() {
        const container = document.getElementById('skillsContainer');
        const div = document.createElement('div');
        div.className = 'skill-input-group';
        div.innerHTML = `
            <input type="text" name="skills[]" class="form-control" placeholder="e.g. Java">
            <button type="button" class="btn-remove" onclick="this.parentNode.remove()">×</button>`;
        container.appendChild(div);
    }
</script>
</html>