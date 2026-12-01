<?php
session_start();

// Simple authentication check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get username
$username = $_SESSION['admin_username'] ?? 'Admin';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Database connection
$db_file = dirname(__FILE__) . '/../mast.db';
try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - MAST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://mast-edu.org/site/admin/includes/site_style.css">

</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0">MAST Admin</h4>
            <small>Welcome, <?php echo htmlspecialchars($username); ?></small>
        </div>
        
        <div class="sidebar-menu">
            <a href="?page=dashboard" class="<?php echo (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="?page=slider" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'slider') ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> Home Slider
            </a>
            <a href="?page=programs" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'programs') ? 'active' : ''; ?>">
                <i class="fas fa-graduation-cap"></i> Programs
            </a>
			<a href="?page=courses" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'courses') ? 'active' : ''; ?>">
                <i class="fas fa-graduation-cap"></i> Courses
            </a>
			
            <a href="?page=partners" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'partners') ? 'active' : ''; ?>">
                <i class="fas fa-handshake"></i> Partners
            </a>
            <a href="?page=news" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'news') ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i> News
            </a>
            <a href="?page=testimonials" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'testimonials') ? 'active' : ''; ?>">
                <i class="fas fa-comment"></i> Testimonials
            </a>
            <a href="?page=committee" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'committee') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Committee
            </a>
            <a href="?page=faq" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'faq') ? 'active' : ''; ?>">
                <i class="fas fa-question-circle"></i> FAQ
            </a>
            <a href="?page=calendar" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'calendar') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Calendar
            </a>
            <a href="?page=admissions" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'admissions') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i> Admissions
            </a>
			<!-- Add this after the Admissions link and before the Settings link -->
<a href="?page=about" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'about') ? 'active' : ''; ?>">
    <i class="fas fa-info-circle"></i> About Us
</a>
            <a href="?page=settings" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'settings') ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
            <a href="?action=logout" style="margin-top: 30px; background: rgba(220, 53, 69, 0.1);">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <button class="btn btn-custom d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i> Menu
                </button>
                <h4 class="d-inline ms-3">
                    <?php 
                    $page_title = 'Dashboard';
                    if (isset($_GET['page'])) {
                        switch($_GET['page']) {
                            case 'slider': $page_title = 'Slider Management'; break;
                            case 'programs': $page_title = 'Programs Management'; break;
							case 'partners': $page_title = 'Partners Management'; break;
                            case 'courses': $page_title = 'Courses Management'; break;
                            case 'news': $page_title = 'News Management'; break;
                            case 'testimonials': $page_title = 'Testimonials Management'; break;
                            case 'committee': $page_title = 'Committee Management'; break;
                            case 'faq': $page_title = 'FAQ Management'; break;
                            case 'calendar': $page_title = 'Calendar Management'; break;
                            case 'admissions': $page_title = 'Admissions Management'; break;
							case 'about': $page_title = 'About Us Management'; break;

                            case 'settings': $page_title = 'Settings'; break;
                        }
                    }
                    echo $page_title;
                    ?>
                </h4>
            </div>
            <div class="d-flex align-items-center">
                <span class="me-3"><?php echo htmlspecialchars($username); ?></span>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?page=settings"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="?action=logout"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Page Content -->
        <div class="container-fluid">
            <?php
            // Include the requested page
            $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
            $valid_pages = [
                'dashboard', 'slider', 'programs','courses','partners', 'news', 
                'testimonials', 'committee', 'faq', 'calendar', 'admissions', 'settings','about'
            ];
            
            if (in_array($page, $valid_pages)) {
                $page_file = "pages/{$page}.php";
                if (file_exists($page_file)) {
                    include $page_file;
                } else {
                    // Create default page if it doesn't exist
                    echo '<div class="alert alert-info">';
                    echo "<h4>Page Under Construction</h4>";
                    echo "<p>The {$page} management page is being prepared.</p>";
                    echo '<a href="?page=dashboard" class="btn btn-custom">Back to Dashboard</a>';
                    echo '</div>';
                }
            } else {
                include 'pages/dashboard.php';
            }
            ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
        
        // Confirm delete
        function confirmDelete(msg) {
            return confirm(msg || 'Are you sure you want to delete this item?');
        }
        
        // Preview image before upload
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-height: 200px;">`;
                }
                reader.readAsDataURL(file);
            }
        }
        
        // Toggle password visibility
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>