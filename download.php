<?php
session_start();
// Set the file path of the PDF
$pdfPath = 'sign.jpg';

// Ensure the file exists
if (file_exists($pdfPath)) {
    // Set headers to force download
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="Signature ' . $_SESSION['nom'] . '.jpg"');

    header('Content-Length: ' . filesize($pdfPath));

    // Read the file and output it to the browser
    readfile($pdfPath);
} else {
    echo 'File not found.';
}
?>