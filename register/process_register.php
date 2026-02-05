<?php
session_start();
include '../db.php';

if (!isset($_POST['role'])) {
    die("Invalid request");
}

$role = $_POST['role'];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';

if (empty($role) || empty($name) || empty($email) || empty($password)) {
    header("Location: register.php?error=empty_fields");
    exit;
}

/* -------------------------
   0️⃣ Check if email exists
--------------------------*/
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    header("Location: register.php?error=email_exists");
    exit;
}
$check->close();

/* -------------------------
   1️⃣ Insert into users
--------------------------*/
$userSql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($userSql);
$stmt->bind_param("ssss", $name, $email, $password, $role);
$stmt->execute();
$user_id = $stmt->insert_id;

/* ================= EMPLOYEE ================= */
if ($role === 'employee') {
    $dob = $_POST['dob'] ?? NULL;
    $gender = $_POST['gender'] ?? 'Other';
    $mobile = trim($_POST['mobile'] ?? '');

    // Check if mobile exists in employee_details
    $mCheck = $conn->prepare("SELECT id FROM employee_details WHERE mobile=?");
    $mCheck->bind_param("s", $mobile);
    $mCheck->execute();
    $mCheck->store_result();
    if ($mCheck->num_rows > 0) {
        $conn->query("DELETE FROM users WHERE id=$user_id");
        header("Location: register.php?error=mobile_exists");
        exit;
    }
    $mCheck->close();

    // Qualifications
    $quals = [];
    if (isset($_POST['course'])) {
        foreach ($_POST['course'] as $key => $course) {
            $college_name = trim($_POST['college'][$key] ?? '');
            $course_name = trim($course);
            if (!empty($course_name) && !empty($college_name)) {
                $quals[] = [
                    'course' => $course_name,
                    'college' => $college_name,
                    'start_year' => $_POST['qual_start_year'][$key] ?? '',
                    'end_year' => $_POST['qual_end_year'][$key] ?? ''
                ];
            }
        }
    }
    $qualification = json_encode($quals);

    // Experience
    $experience = "None";
    if (isset($_POST['is_fresher']) && $_POST['is_fresher'] === 'yes') {
        $experience = "Fresher";
    } else if (isset($_POST['exp_years'])) {
        $exps = [];
        foreach ($_POST['exp_years'] as $key => $years) {
            $comp = trim($_POST['company_name'][$key] ?? '');
            if (!empty($years) && !empty($comp)) {
                $exps[] = [
                    'years' => $years,
                    'designation' => trim($_POST['designation'][$key] ?? ''),
                    'company' => $comp,
                    'start_year' => $_POST['exp_start_year'][$key] ?? '',
                    'end_year' => $_POST['exp_end_year'][$key] ?? ''
                ];
            }
        }
        if (!empty($exps)) $experience = json_encode($exps);
    }

    // Skills
    $skills = implode(", ", array_filter($_POST['skills'] ?? []));
    
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $year_of_passing = !empty($quals) ? $quals[0]['end_year'] : NULL;
    $primary_college = !empty($quals) ? $quals[0]['college'] : NULL;

    // Profile Image
    $profileImgName = NULL;
    if (!empty($_FILES['profile_img']['name'])) {
        $profileImgName = time() . '_' . $_FILES['profile_img']['name'];
        if (!is_dir("../uploads/images")) mkdir("../uploads/images", 0777, true);
        move_uploaded_file($_FILES['profile_img']['tmp_name'], "../uploads/images/" . $profileImgName);
    }

    $sql = "INSERT INTO employee_details 
            (user_id, dob, qualification, experience, gender, skills, city, state, country, year_of_passing, mobile, college, profile_img) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssssssisss", $user_id, $dob, $qualification, $experience, $gender, $skills, $city, $state, $country, $year_of_passing, $mobile, $primary_college, $profileImgName);
    $stmt->execute();

    // Auto Login
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = 'employee';
    $_SESSION['name'] = $name;
    header("Location: ../employee/dashboard.php?msg=welcome");
    exit;

} else if ($role === 'employer') {
    $comp_name = trim($_POST['company_name'] ?? '');
    $comp_email = trim($_POST['company_email'] ?? '');
    $comp_phone = trim($_POST['company_phone'] ?? '');
    $comp_addr = trim($_POST['company_address'] ?? '');
    $comp_web = trim($_POST['company_website'] ?? '');
    $hr_name = trim($_POST['hr_name'] ?? '');
    $hr_phone = trim($_POST['hr_phone'] ?? '');
    $hr_email = trim($_POST['hr_email'] ?? '');
    $comp_desc = trim($_POST['company_description'] ?? '');

    $logoName = NULL;
    if (!empty($_FILES['company_logo']['name'])) {
        $logoName = time() . '_' . $_FILES['company_logo']['name'];
        if (!is_dir("../uploads/logos")) mkdir("../uploads/logos", 0777, true);
        move_uploaded_file($_FILES['company_logo']['tmp_name'], "../uploads/logos/" . $logoName);
    }

    $sql = "INSERT INTO employer_details 
            (user_id, company_name, company_email, company_phone, company_address, company_website, hr_name, hr_phone, hr_email, company_logo, company_description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssssssss", $user_id, $comp_name, $comp_email, $comp_phone, $comp_addr, $comp_web, $hr_name, $hr_phone, $hr_email, $logoName, $comp_desc);
    $stmt->execute();

    // Auto Login
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = 'employer';
    $_SESSION['name'] = $name;
    header("Location: ../employer/dashboard.php?msg=welcome");
    exit;
}
?>
