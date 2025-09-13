<?php
// We must start the session to access user data
session_start();

// --- DEPENDENCIES ---
require_once '../config/db.php';
require_once '../libs/fpdf/fpdf.php'; // Include the FPDF library

// --- AUTHENTICATION CHECK ---
// If the user is not logged in, kill the script
if (!isset($_SESSION['user_id'])) {
    die("Access Denied. Please log in to generate a resume.");
}

// --- INPUT & DATA FETCHING ---
$user_id = $_SESSION['user_id'];
$template = $_POST['template'] ?? 'modern'; // Default to 'modern' if not set

// Fetch all profile data for the logged-in user
// 1. User's basic info
$stmt_user = $conn->prepare("SELECT us_name, us_email FROM tbl_users WHERE us_id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

// 2. User's education
$stmt_edu = $conn->prepare("SELECT * FROM tbl_education WHERE ed_us_id = ? ORDER BY ed_end_year DESC");
$stmt_edu->bind_param("i", $user_id);
$stmt_edu->execute();
$education = $stmt_edu->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_edu->close();

// 3. User's experience
$stmt_exp = $conn->prepare("SELECT * FROM tbl_experience WHERE ex_us_id = ? ORDER BY ex_start_date DESC");
$stmt_exp->bind_param("i", $user_id);
$stmt_exp->execute();
$experience = $stmt_exp->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_exp->close();

// 4. User's skills
$stmt_skills = $conn->prepare("SELECT * FROM tbl_skills WHERE sk_us_id = ? ORDER BY sk_name ASC");
$stmt_skills->bind_param("i", $user_id);
$stmt_skills->execute();
$skills = $stmt_skills->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_skills->close();


// --- PDF GENERATION ---

// We create a custom PDF class that extends FPDF to create a common header/footer if needed
class PDF extends FPDF
{
    // Page header (optional)
    function Header()
    {
        // We can add a header if we want, but for a resume, it's often best to leave it blank.
    }

    // Page footer (optional)
    function Footer()
    {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

// Instantiate the PDF object
$pdf = new PDF();
$pdf->SetTitle("Resume for " . $user['us_name']);
$pdf->SetAuthor("PathSeeker");
$pdf->AddPage();

// Set margins
$pdf->SetMargins(20, 20, 20);

// Use a simple, clean font
$pdf->SetFont('Arial', '', 12);


// --- BUILD THE PDF CONTENT BASED ON THE CHOSEN TEMPLATE ---

if ($template == 'modern') {
    // --- MODERN TEMPLATE ---
    // Name (Large, Centered)
    $pdf->SetFont('Arial', 'B', 28);
    $pdf->Cell(0, 15, $user['us_name'], 0, 1, 'C');

    // Email (Smaller, Centered)
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, $user['us_email'], 0, 1, 'C');
    $pdf->Ln(10); // Add a line break

    // --- Experience Section ---
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Work Experience', 0, 1);
    $pdf->SetLineWidth(0.5);
    $pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 170, $pdf->GetY());
    $pdf->Ln(5);

    foreach ($experience as $exp) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 8, $exp['ex_job_title'], 0, 1);
        $pdf->SetFont('Arial', 'I', 11);
        $pdf->Cell(0, 6, $exp['ex_company_name'] . ' | ' . date('M Y', strtotime($exp['ex_start_date'])) . ' - ' . ($exp['ex_end_date'] ? date('M Y', strtotime($exp['ex_end_date'])) : 'Present'), 0, 1);
        $pdf->SetFont('Arial', '', 11);
        $pdf->MultiCell(0, 6, $exp['ex_description']);
        $pdf->Ln(5);
    }

    // --- Education Section ---
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Education', 0, 1);
    $pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 170, $pdf->GetY());
    $pdf->Ln(5);
    
    foreach ($education as $edu) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 8, $edu['ed_degree'], 0, 1);
        $pdf->SetFont('Arial', 'I', 11);
        $pdf->Cell(0, 6, $edu['ed_institute'] . ' | ' . $edu['ed_start_year'] . ' - ' . $edu['ed_end_year'], 0, 1);
        $pdf->Ln(5);
    }
    
    // --- Skills Section ---
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Skills', 0, 1);
    $pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 170, $pdf->GetY());
    $pdf->Ln(5);

    $skills_string = '';
    foreach ($skills as $skill) {
        $skills_string .= $skill['sk_name'] . ' (' . $skill['sk_level'] . '), ';
    }
    $skills_string = rtrim($skills_string, ', '); // Remove trailing comma

    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 6, $skills_string);
    $pdf->Ln(5);

} else {
    // We can add 'classic' and 'creative' templates here later
    // For now, they will just get a basic output
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Template not yet implemented.');
}


// --- OUTPUT THE PDF ---
// The 'D' parameter forces a download with the given filename.
$pdf->Output('D', 'PathSeeker_Resume.pdf');
?>