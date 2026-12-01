<?php
require_once 'path_to/HijriDates.php'; // Adjust the path
use Alhoqbani\HijriDates\Hijri;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'gregorian_to_hijri') {
    $date = $_POST['date'] ?? '';
    
    if (empty($date)) {
        echo json_encode(['error' => 'Date is required']);
        exit;
    }
    
    try {
        // Parse the date
        $dateObj = new DateTime($date);
        $year = (int)$dateObj->format('Y');
        $month = (int)$dateObj->format('m');
        $day = (int)$dateObj->format('d');
        
        // Convert to Hijri using the library
        $hijri = Hijri::gregorianToHijri($year, $month, $day);
        
        echo json_encode([
            'success' => true,
            'year' => $hijri['year'],
            'month' => $hijri['month'],
            'day' => $hijri['day']
        ]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Invalid date format']);
    }
    
} elseif ($action === 'hijri_to_gregorian') {
    $year = (int)($_POST['year'] ?? 0);
    $month = (int)($_POST['month'] ?? 0);
    $day = (int)($_POST['day'] ?? 0);
    
    if ($year < 1300 || $year > 1500 || $month < 1 || $month > 12 || $day < 1 || $day > 30) {
        echo json_encode(['error' => 'Invalid Hijri date']);
        exit;
    }
    
    try {
        // Convert to Gregorian using the library
        $gregorian = Hijri::hijriToGregorian($year, $month, $day);
        
        // Format as YYYY-MM-DD
        $date = sprintf("%04d-%02d-%02d", $gregorian['year'], $gregorian['month'], $gregorian['day']);
        
        echo json_encode([
            'success' => true,
            'date' => $date,
            'year' => $gregorian['year'],
            'month' => $gregorian['month'],
            'day' => $gregorian['day']
        ]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Conversion failed']);
    }
    
} else {
    echo json_encode(['error' => 'Invalid action']);
}