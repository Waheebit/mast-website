<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sections']) && isset($_POST['table'])) {
    $sections = json_decode($_POST['sections'], true);
    $table = $_POST['table'];
    
    try {
        $pdo->beginTransaction();
        
        foreach ($sections as $section) {
            $stmt = $pdo->prepare("UPDATE {$table} SET display_order = ? WHERE id = ?");
            $stmt->execute([$section['order'], $section['id']]);
        }
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Order updated successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>