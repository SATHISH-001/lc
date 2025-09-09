<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

// Initialize database connection
try {
    $pdo = getPDO();
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Include FPDF library
require('fpdf/fpdf.php');

// Search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$blood_group = isset($_GET['blood_group']) ? sanitizeInput($_GET['blood_group']) : '';

// Build query
$query = "SELECT * FROM blood_donors WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($blood_group)) {
    $query .= " AND blood_group = ?";
    $params[] = $blood_group;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$donors = $stmt->fetchAll();

// Create PDF class extending FPDF
class PDF extends FPDF {
    private $title;
    
    function Header() {
        // Logo - using a placeholder since remote images might not work in all FPDF versions
        $this->Image('https://accet-site-media-trial.s3.ap-northeast-1.amazonaws.com/cocurricular/clubs/leologo.webp', 10, 6, 20);
        
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        $this->Cell(80);
        // Title
        if (!empty($this->title)) {
            $this->Cell(30, 10, $this->title, 0, 0, 'C');
        }
        // Line break
        $this->Ln(20);
    }
    
    // Set title method
    function setTitle($title) {
        $this->title = $title;
    }
    
    // Page footer
    function Footer() {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
        // Generated info
        $this->SetX(-100);
        $this->Cell(0, 10, 'Generated on: ' . date('Y-m-d H:i:s'), 0, 0, 'R');
    }
    
    // Colored table
    function FancyTable($header, $data) {
        // Colors, line width and bold font
        $this->SetFillColor(255, 107, 107);
        $this->SetTextColor(255);
        $this->SetDrawColor(200, 200, 200);
        $this->SetLineWidth(.3);
        $this->SetFont('', 'B');
        
        // Header
        $w = array(15, 40, 15, 25, 35, 30, 30, 30);
        for($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        }
        $this->Ln();
        
        // Color and font restoration
        $this->SetFillColor(255, 245, 245);
        $this->SetTextColor(0);
        $this->SetFont('');
        
        // Data
        $fill = false;
        foreach($data as $row) {
            $this->Cell($w[0], 6, $row['id'], 'LR', 0, 'C', $fill);
            $this->Cell($w[1], 6, substr($row['name'], 0, 25), 'LR', 0, 'L', $fill);
            $this->Cell($w[2], 6, $row['age'], 'LR', 0, 'C', $fill);
            $this->Cell($w[3], 6, $row['blood_group'], 'LR', 0, 'C', $fill);
            $this->Cell($w[4], 6, $row['phone'], 'LR', 0, 'C', $fill);
            $this->Cell($w[5], 6, $row['donor_type'], 'LR', 0, 'C', $fill);
            $this->Cell($w[6], 6, $row['willing'], 'LR', 0, 'C', $fill);
            $this->Cell($w[7], 6, $row['registered_date'], 'LR', 0, 'C', $fill);
            $this->Ln();
            $fill = !$fill;
        }
        
        // Closing line
        $this->Cell(array_sum($w), 0, '', 'T');
    }
    
    // Summary section
    function SummarySection($summary) {
        $this->Ln(10);
        $this->SetFont('', 'B', 12);
        $this->Cell(0, 10, 'Summary:', 0, 1);
        $this->SetFont('', '', 10);
        
        $this->Cell(0, 6, 'Total Donors: ' . $summary['total_donors'], 0, 1);
        $this->Cell(0, 6, 'Willing to Donate: ' . $summary['willing_count'] . ' (' . $summary['willing_percentage'] . '%)', 0, 1);
        $this->Cell(0, 6, 'Blood Group Distribution:', 0, 1);
        
        foreach ($summary['blood_groups'] as $group => $count) {
            $percentage = $summary['total_donors'] > 0 ? round(($count/$summary['total_donors'])*100, 2) : 0;
            $this->Cell(0, 6, '  ' . $group . ': ' . $count . ' (' . $percentage . '%)', 0, 1);
        }
    }
}

// Prepare data for PDF
$header = array('ID', 'Name', 'Age', 'Blood Group', 'Phone', 'Type', 'Willing to Donate', 'Registered Date');
$data = array();
$summary = array(
    'total_donors' => count($donors),
    'willing_count' => 0,
    'willing_percentage' => 0,
    'blood_groups' => array()
);

foreach ($donors as $donor) {
    $donor_type = $donor['donor_type'] == 'college_student' ? 'Student' : 'Other';
    $willing = $donor['willing_to_donate'] ? 'Yes' : 'No';
    $registered_date = date('M j, Y', strtotime($donor['created_at']));
    
    $data[] = array(
        'id' => $donor['id'],
        'name' => $donor['name'],
        'age' => $donor['age'],
        'blood_group' => $donor['blood_group'],
        'phone' => $donor['phone'],
        'donor_type' => $donor_type,
        'willing' => $willing,
        'registered_date' => $registered_date
    );
    
    // Update summary
    if ($donor['willing_to_donate']) {
        $summary['willing_count']++;
    }
    
    $blood_group = $donor['blood_group'];
    if (!isset($summary['blood_groups'][$blood_group])) {
        $summary['blood_groups'][$blood_group] = 0;
    }
    $summary['blood_groups'][$blood_group]++;
}

// Calculate willing percentage
$summary['willing_percentage'] = $summary['total_donors'] > 0 ? 
    round(($summary['willing_count']/$summary['total_donors'])*100, 2) : 0;

// Create PDF instance
$pdf = new PDF('L');
$pdf->setTitle('LEO Club ACGCET - Blood Donors Report');
$pdf->AliasNbPages();
$pdf->AddPage();

// Filters info
$pdf->SetFont('Arial', '', 10);
if (!empty($search) || !empty($blood_group)) {
    $pdf->Cell(0, 6, 'Filters Applied:', 0, 1);
    if (!empty($search)) {
        $pdf->Cell(0, 6, 'Search: ' . $search, 0, 1);
    }
    if (!empty($blood_group)) {
        $pdf->Cell(0, 6, 'Blood Group: ' . $blood_group, 0, 1);
    }
    $pdf->Ln(5);
}

// Create table
$pdf->FancyTable($header, $data);

// Add summary
$pdf->SummarySection($summary);

// Footer note
$pdf->SetY(-30);
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 10, 'Report generated by LEO Club ACGCET Blood Donation System', 0, 0, 'C');

// Output PDF
$pdf->Output('D', 'blood-donors-report-' . date('Y-m-d') . '.pdf');