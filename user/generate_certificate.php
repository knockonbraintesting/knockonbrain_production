<?php
require('fpdf/fpdf.php');

// Get user ID from URL
$rid = isset($_GET['rid']) ? intval($_GET['rid']) : 0;

// Database connection
$conn = new mysqli("localhost", "u551834981_testphpdb", "1A!i-E_MjibT{", "u551834981_testphpdb");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch user name, quiz name, and score
$stmt = $conn->prepare("SELECT can_name, quiz_name, correct_Score, scoreper FROM results WHERE result_id = ?");
$stmt->bind_param("i", $rid);
$stmt->execute();
$stmt->bind_result($can_name, $quiz_name, $correct_Score, $scoreper);
$stmt->fetch();
$stmt->close();
$conn->close();

// Fallbacks
if (!$can_name) {
    $can_name = "Test Name";
}
if (!$quiz_name) {
    $quiz_name = "Certification Test";
}

// Check score condition
if ($scoreper > 80) {
    // Generate PDF Certificate
    $pdf = new FPDF('L', 'mm', 'A4');
    $pdf->AddPage();

    // Background Image
    $pdf->Image('certificatee.png', 0, 0, 297, 210);

    // Candidate Name
    $pdf->SetFont('Arial', 'B', 28);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetXY(0, 98);
    $pdf->Cell(0, 15, $can_name, 0, 1, 'C');

    // Award Text
    $pdf->SetFont('Arial', '', 14);
    $pdf->SetTextColor(64, 64, 64);
    $pdf->SetXY(0, 112);
    $pdf->Cell(0, 10, "Awarded for Outstanding Performance in " . $quiz_name, 0, 1, 'C');

    // Score Line
    $pdf->SetXY(0, 120);
    $pdf->Cell(0, 10, "with a Score Above ".$scoreper, 0, 1, 'C');

    // Output PDF
    $pdf->Output();
} else {
    // Show popup and redirect
    echo "<script>
        alert('You haven’t reached the passing score to download the certificate.');
        window.location.href='certificationresult.php'; // Change to your quiz page
    </script>";
}
?>
