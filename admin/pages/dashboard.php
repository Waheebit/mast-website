<?php
// Get statistics - FIXED VERSION
$stats = [];

try {
    // Check if tables exist first
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    
    $table_checks = [
        'slider' => 'slider',
        'programs' => 'programs', 
        'partners' => 'partners',
        'news' => 'news',
        'testimonials' => 'testimonials',
        'committee' => 'counseling_committee',
        'faqs' => 'faqs',
        'calendar' => 'calendar_events',
        'admissions' => 'admissions',
	    'about' => 'about_us'  // Add this line
    ];
    
    foreach ($table_checks as $key => $table) {
        if (in_array($table, $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $stats[$key] = $stmt->fetchColumn();
        } else {
            $stats[$key] = 0;
        }
    }
    
} catch (Exception $e) {
    // If error, set all to 0
    $stats = array_fill_keys(array_keys($table_checks), 0);
}
?>
<div class="row">
    <div class="col-12 mb-4">
        <div class="stats-card">
            <h3>Welcome to MAST Admin Panel</h3>
            <p class="text-muted">Manage your website content efficiently</p>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Database Status: Connected
                <?php 
                $table_count = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table'")->fetchColumn();
                echo " | Tables: $table_count";
                ?>
            </div>
        </div>
    </div>
</div>



<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <i class="fas fa-images"></i>
            <h3><?php echo $stats['slider']; ?></h3>
            <p>Slider Images</p>
            <a href="?page=slider" class="btn btn-sm btn-outline-primary">Manage</a>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <i class="fas fa-graduation-cap"></i>
            <h3><?php echo $stats['programs']; ?></h3>
            <p>Programs</p>
            <a href="?page=programs" class="btn btn-sm btn-outline-primary">Manage</a>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <i class="fas fa-handshake"></i>
            <h3><?php echo $stats['partners']; ?></h3>
            <p>Partners</p>
            <a href="?page=partners" class="btn btn-sm btn-outline-primary">Manage</a>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <i class="fas fa-newspaper"></i>
            <h3><?php echo $stats['news']; ?></h3>
            <p>News Articles</p>
            <a href="?page=news" class="btn btn-sm btn-outline-primary">Manage</a>
        </div>
    </div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card">
        <i class="fas fa-info-circle"></i>
        <h3><?php echo $stats['about']; ?></h3>
        <p>About Us Sections</p>
        <a href="?page=about" class="btn btn-sm btn-outline-primary">Manage</a>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="table-container">
            <h5>System Status</h5>
            <div class="row">
                <div class="col-md-3">
                    <div class="alert <?php echo $stats['slider'] > 0 ? 'alert-success' : 'alert-warning'; ?>">
                        <strong>Slider:</strong> <?php echo $stats['slider']; ?> items
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="alert <?php echo $stats['programs'] > 0 ? 'alert-success' : 'alert-warning'; ?>">
                        <strong>Programs:</strong> <?php echo $stats['programs']; ?> programs
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="alert <?php echo $stats['partners'] > 0 ? 'alert-success' : 'alert-warning'; ?>">
                        <strong>Partners:</strong> <?php echo $stats['partners']; ?> partners
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="alert <?php echo $stats['news'] > 0 ? 'alert-success' : 'alert-warning'; ?>">
                        <strong>News:</strong> <?php echo $stats['news']; ?> articles
                    </div>
                </div>
            </div>
            
            
        </div>
    </div>
</div>