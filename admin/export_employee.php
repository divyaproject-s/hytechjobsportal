<?php
require('../db.php');
require('fpdf.php');

class PDF extends FPDF
{
    // Page header
    function Header()
    {
        // Logo
        // $this->Image('logo.png',10,6,30);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        // $this->Cell(80);
        // Title
        $this->Cell(0, 10, 'Employee Details Report', 0, 1, 'C');
        // Line break
        $this->Ln(10);
    }

    // Page footer
    function Footer()
    {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // SINGLE EMPLOYEE - Portrait Mode, Detailed View
    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);

    $sql = "SELECT u.name, u.email, e.* 
            FROM users u 
            LEFT JOIN employee_details e ON u.id = e.user_id 
            WHERE u.role='employee' AND u.id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Profile Image Header
        if (!empty($row['profile_img']) && file_exists("../uploads/images/" . $row['profile_img'])) {
            $pdf->Image("../uploads/images/" . $row['profile_img'], 155, 25, 35, 35);
        }

        // Header Info
        $pdf->SetFont('Arial', 'B', 20);
        $pdf->SetTextColor(30, 60, 114);
        $pdf->Cell(0, 10, strtoupper($row['name']), 0, 1);
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetTextColor(100, 100, 100);
        $pdf->Cell(0, 5, $row['email'] . '  |  ' . $row['mobile'], 0, 1);
        $pdf->Cell(0, 5, ($row['city'] ?? '-') . ', ' . ($row['state'] ?? '-') . ', ' . ($row['country'] ?? '-'), 0, 1);
        $pdf->Ln(10);

        // Section Helper
        function addSectionHeader($pdf, $title) {
            $pdf->Ln(5);
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetTextColor(30, 60, 114);
            $pdf->Cell(0, 8, $title, 'B', 1);
            $pdf->Ln(3);
        }

        // Personal Section
        addSectionHeader($pdf, "PERSONAL INFORMATION");
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(40, 7, "Date of Birth:", 0);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 7, $row['dob'] ?? '-', 0, 1);
        
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(40, 7, "Gender:", 0);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 7, $row['gender'] ?? '-', 0, 1);

        // Qualifications Section
        addSectionHeader($pdf, "EDUCATION / QUALIFICATIONS");
        $quals = json_decode($row['qualification'], true);
        if ($quals && is_array($quals)) {
            foreach ($quals as $q) {
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->Cell(0, 6, ($q['course'] ?? 'N/A'), 0, 1);
                $pdf->SetFont('Arial', '', 10);
                $pdf->SetTextColor(100, 100, 100);
                $pdf->Cell(0, 5, ($q['college'] ?? 'N/A') . " (" . ($q['start_year'] ?? '') . " - " . ($q['end_year'] ?? '') . ")", 0, 1);
                $pdf->SetTextColor(0,0,0);
                $pdf->Ln(2);
            }
        }

        // Experience Section
        addSectionHeader($pdf, "WORK EXPERIENCE");
        if ($row['experience'] === 'Fresher' || $row['experience'] === 'None') {
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(0, 7, $row['experience'], 0, 1);
        } else {
            $exps = json_decode($row['experience'], true);
            if ($exps && is_array($exps)) {
                foreach ($exps as $e) {
                    $pdf->SetFont('Arial', 'B', 10);
                    $pdf->Cell(0, 6, ($e['designation'] ?? 'Staff'), 0, 1);
                    $pdf->SetFont('Arial', 'I', 10);
                    $pdf->Cell(0, 5, ($e['company'] ?? 'N/A'), 0, 1);
                    $pdf->SetFont('Arial', '', 10);
                    $pdf->SetTextColor(100, 100, 100);
                    $pdf->Cell(0, 5, $e['years'] . " yrs (" . ($e['start_year'] ?? '') . " - " . ($e['end_year'] ?? '') . ")", 0, 1);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->Ln(2);
                }
            }
        }

        // Skills Section
        addSectionHeader($pdf, "TECHNICAL SKILLS");
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, $row['skills'], 0, 'L');

    } else {
        $pdf->Cell(0, 10, 'No employee found.', 0, 1, 'C');
    }
    $pdf->Output('D', 'Employee_Details_' . $id . '.pdf');

} else {
    // ALL EMPLOYEES - Landscape Mode, Table View
    $pdf = new PDF('L', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 10);

    // Table Header
    $pdf->SetFillColor(200, 220, 255);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 10, 'Name', 1, 0, 'C', true);
    $pdf->Cell(60, 10, 'Email', 1, 0, 'C', true);
    $pdf->Cell(30, 10, 'Mobile', 1, 0, 'C', true);
    $pdf->Cell(30, 10, 'Qualification', 1, 0, 'C', true);
    $pdf->Cell(25, 10, 'Experience', 1, 0, 'C', true);
    $pdf->Cell(90, 10, 'Skills', 1, 1, 'C', true); // End of line

    $pdf->SetFont('Arial', '', 9);

    $sql = "SELECT u.name, u.email, e.* 
            FROM users u 
            LEFT JOIN employee_details e ON u.id = e.user_id 
            WHERE u.role='employee'";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        // Handle long text in cells - Simple truncation for now to fit one line
        // A better approach would be MultiCell but that breaks table alignment easily in simple scripts
        // Format for table view (one line truncation)
        $q_text = '-';
        $quals = json_decode($row['qualification'], true);
        if ($quals && is_array($quals)) {
            $q_text = ($quals[0]['course'] ?? ($quals[0]['type'] ?? 'N/A'));
        } else {
            $q_text = $row['qualification'] ?? '-';
        }

        $e_text = '-';
        if ($row['experience'] === 'Fresher' || $row['experience'] === 'None') {
            $e_text = $row['experience'];
        } else {
            $exps = json_decode($row['experience'], true);
            if ($exps && is_array($exps)) {
                $e_text = ($exps[0]['designation'] ?? 'Staff') . " at " . ($exps[0]['company'] ?? 'N/A');
            } else {
                $e_text = ($row['experience'] ?? '-') . ' Yrs';
            }
        }

        $pdf->Cell(40, 10, substr($row['name'], 0, 20), 1);
        $pdf->Cell(60, 10, substr($row['email'], 0, 30), 1);
        $pdf->Cell(30, 10, $row['mobile'] ?? '-', 1);
        $pdf->Cell(30, 10, substr($q_text, 0, 15), 1);
        $pdf->Cell(25, 10, substr($e_text, 0, 12), 1);
        $pdf->Cell(90, 10, substr($row['skills'] ?? '-', 0, 50), 1);
        $pdf->Ln();
    }
    $pdf->Output('D', 'All_Employees.pdf');
}
?>
