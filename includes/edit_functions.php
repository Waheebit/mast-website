<?php
// Common edit functions for all tables

/**
 * Update record in any table
 */
function updateRecord($pdo, $table, $id, $data) {
    try {
        $setClause = [];
        $params = [];
        
        foreach ($data as $field => $value) {
            $setClause[] = "$field = ?";
            $params[] = $value;
        }
        
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE $table SET " . implode(', ', $setClause) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        return $stmt->execute($params);
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}

/**
 * Delete record from any table
 */
function deleteRecord($pdo, $table, $id, $image_field = null) {
    try {
        // If image field is specified, get image path first
        $image_path = null;
        if ($image_field) {
            $stmt = $pdo->prepare("SELECT $image_field FROM $table WHERE id = ?");
            $stmt->execute([$id]);
            $record = $stmt->fetch();
            $image_path = $record[$image_field] ?? null;
        }
        
        // Delete record
        $stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        // Delete image file if exists
        if ($image_path && !empty($image_path) && file_exists('../uploads/' . $image_path)) {
            unlink('../uploads/' . $image_path);
        }
        
        return $result;
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}

/**
 * Upload image file
 */
function uploadImage($file, $upload_dir, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    if ($file['error'] != 0) {
        return ['error' => 'File upload error: ' . $file['error']];
    }
    
    // Create upload directory if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($file['name']);
    $target_file = $upload_dir . $file_name;
    
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    if (!in_array($imageFileType, $allowed_types)) {
        return ['error' => 'Only ' . implode(', ', $allowed_types) . ' files are allowed'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Return relative path from uploads directory
        $relative_path = str_replace('../uploads/', '', $target_file);
        return ['success' => true, 'path' => $relative_path];
    } else {
        return ['error' => 'Error uploading file'];
    }
}

/**
 * Get record by ID
 */
function getRecord($pdo, $table, $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Get all records with pagination
 */
function getAllRecords($pdo, $table, $order_by = 'id DESC', $limit = null) {
    try {
        $sql = "SELECT * FROM $table ORDER BY $order_by";
        if ($limit) {
            $sql .= " LIMIT $limit";
        }
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}
?>