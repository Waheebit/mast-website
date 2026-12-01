<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch all sections
$sections = $pdo->query("SELECT * FROM about_us ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="about_us_sections_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, ['ID', 'Section Type', 'English Title', 'Arabic Title', 'English Content', 'Arabic Content', 'Display Order', 'Created At', 'Updated At']);

// Add data rows
foreach ($sections as $section) {
    fputcsv($output, [
        $section['id'],
        $section['section_type'],
        $section['title_en'],
        $section['title_ar'],
        $section['content_en'],
        $section['content_ar'],
        $section['display_order'],
        $section['created_at'],
        $section['updated_at']
    ]);
}

fclose($output);
exit;
?>