<?php
session_start();

// Check if we can connect to database
$db_file = dirname(__FILE__) . '/../mast.db';
echo "<h2>Debug Information</h2>";
echo "<p>1. Database path: " . $db_file . "</p>";

if (file_exists($db_file)) {
    echo "<p style='color: green;'>✅ Database file exists</p>";
} else {
    echo "<p style='color: red;'>❌ Database file NOT found</p>";
}

try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Check partners table
    $partners = $pdo->query("SELECT * FROM partners")->fetchAll();
    echo "<p>Partners found: " . count($partners) . "</p>";
    
    if (count($partners) > 0) {
        echo "<h3>Partners:</h3><pre>";
        print_r($partners);
        echo "</pre>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

// Check if pages directory exists
$pages_dir = dirname(__FILE__) . '/pages';
echo "<hr><h3>2. Pages Directory Check:</h3>";
echo "<p>Looking for: $pages_dir</p>";

if (file_exists($pages_dir)) {
    echo "<p style='color: green;'>✅ Pages directory exists</p>";
    
    // List all files in pages directory
    $files = scandir($pages_dir);
    echo "<h4>Files in pages directory:</h4><ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>$file";
            if ($file == 'partners.php') {
                echo " <strong style='color: green;'>← THIS IS WHAT WE NEED!</strong>";
            }
            echo "</li>";
        }
    }
    echo "</ul>";
    
    // Check if partners.php exists
    $partners_file = $pages_dir . '/partners.php';
    if (file_exists($partners_file)) {
        echo "<p style='color: green;'>✅ partners.php exists!</p>";
        echo "<p>File size: " . filesize($partners_file) . " bytes</p>";
    } else {
        echo "<p style='color: red;'>❌ partners.php NOT FOUND!</p>";
        echo "<p><strong>This is the problem!</strong></p>";
    }
} else {
    echo "<p style='color: red;'>❌ Pages directory does NOT exist</p>";
}

// Check uploads directory
echo "<hr><h3>3. Uploads Directory Check:</h3>";
$uploads_dir = dirname(__FILE__) . '/../uploads/partners';
echo "<p>Looking for: $uploads_dir</p>";

if (file_exists($uploads_dir)) {
    echo "<p style='color: green;'>✅ Uploads directory exists</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Uploads directory does NOT exist (will be created when needed)</p>";
}

// Show current directory structure
echo "<hr><h3>4. Current Directory Structure:</h3>";
echo "<pre>";
echo "admin/\n";
echo "├── index.php (or dashboard.php)\n";
echo "├── pages/\n";
echo "│   ├── dashboard.php\n";
echo "│   ├── partners.php  ← NEED THIS FILE\n";
echo "│   └── about.php\n";
echo "├── mast.db\n";
echo "└── test_page.php (this file)\n";
echo "</pre>";

echo "<hr><h3>What to do:</h3>";
echo "<ol>";
echo "<li>Make sure the 'pages' folder exists in your admin directory</li>";
echo "<li>Create a file named 'partners.php' inside the pages folder</li>";
echo "<li>Copy the partners CRUD code into that file</li>";
echo "<li>Then go to: <a href='index.php?page=partners'>index.php?page=partners</a></li>";
echo "</ol>";

echo "<hr>";
echo "<a href='index.php' class='btn btn-primary' style='display: inline-block; padding: 10px 20px; background: blue; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Dashboard</a>";
?>