<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session and include config
session_start();

// Set default language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'];

// Database connection with error handling
$db_file = dirname(__FILE__) . '/mast.db';
$pdo = null;
$news_item = null;

try {
    if (!file_exists($db_file)) {
        throw new Exception("Database file not found: " . $db_file);
    }
    
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
}

// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'alumni' => 'Alumni',
            'news' => 'News',
            'back_to_home' => 'Back to Home',
            'published_on' => 'Published on',
            'related_news' => 'News and Events',
            'read_more' => 'Read More',
            'home' => 'Home',
            'about' => 'About Us',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'testimonials' => 'Testimonials',
            'calendar' => 'Calendar',
            'contact' => 'Contact Us',
            'faq' => 'FAQ',
            'counseling' => 'Advising Committee',
            'donate' => 'Donate',
            'news_not_found' => 'News item not found',
            'return_home' => 'Return to Home Page',
            'quick_links' => 'Quick Links',
            'visit_link' => 'Visit Link',
        ],
        'ar' => [
            'counseling' => 'الهيئة الاستشارية',
            'faq' => 'س&ج',
            'alumni' => 'الخريجين',
            'news' => 'الأخبار',
            'back_to_home' => 'العودة إلى الرئيسية',
            'published_on' => 'تاريخ النشر',
            'related_news' => 'اخبار وأنشطة',
            'read_more' => 'اقرأ المزيد',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البرامج والمنح',
            'partners' => 'شركاؤنا',
            'testimonials' => 'آراء الطلاب',
            'calendar' => 'التقويم',
            'contact' => 'اتصل بنا',
            'donate' => 'تبرع',
            'news_not_found' => 'الخبر غير موجود',
            'return_home' => 'العودة إلى الصفحة الرئيسية',
            'quick_links' => 'روابط سريعة',
            'visit_link' => 'زيارة الرابط',
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}

// Fetch news item if ID is provided
$related_news = [];
if ($pdo && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND is_active = 1");
        $stmt->execute([$_GET['id']]);
        $news_item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Fetch related news (exclude current item)
        if ($news_item) {
            $related_stmt = $pdo->prepare("SELECT * FROM news WHERE id != ? AND is_active = 1 ORDER BY publish_date DESC LIMIT 3");
            $related_stmt->execute([$_GET['id']]);
            $related_news = $related_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        error_log("News query failed: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $news_item ? ($lang == 'ar' ? $news_item['title_ar'] : $news_item['title_en']) : t('news'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />
    <style>
        /* ── News content: renders Quill HTML correctly ── */
        .news-content {
            font-size: 16px;
            line-height: 1.9;
            color: #333;
            word-break: break-word;
        }
        .news-content p {
            margin-bottom: 0.9rem;
        }
        /* Headings are <p><strong>...</strong></p> — tighten their spacing */
        .news-content p:has(> strong:only-child),
        .news-content p:has(> strong:first-child) {
            margin-bottom: 0.3rem;
            margin-top: 1rem;
        }
        /* First heading needs no top margin */
        .news-content p:has(> strong):first-of-type {
            margin-top: 0;
        }
        .news-content strong,
        .news-content b {
            font-weight: 700;
        }
        .news-content ol,
        .news-content ul {
            margin-bottom: 1rem;
            padding-inline-start: 1.8rem;
        }
        .news-content li {
            margin-bottom: 0.1rem;
            line-height: 1.7;
        }
        .news-content li p {
            margin-bottom: 0;
        }
        .news-content a {
            color: #0066cc;
            text-decoration: underline;
        }
        
        /* Enhanced table styles for both bordered and borderless tables */
        .news-content table {
            border-collapse: collapse;
            width: 100%;
            margin: 12px 0;
        }
        .news-content table.bordered-table,
        .news-content table[border="1"] {
            border: 1px solid #dee2e6;
        }
        .news-content table.bordered-table td,
        .news-content table.bordered-table th,
        .news-content table[border="1"] td,
        .news-content table[border="1"] th {
            border: 1px solid #dee2e6;
            padding: 8px 12px;
        }
        .news-content table.borderless-table,
        .news-content table[border="0"] {
            border: none;
        }
        .news-content table.borderless-table td,
        .news-content table.borderless-table th,
        .news-content table[border="0"] td,
        .news-content table[border="0"] th {
            border: none;
            padding: 8px 12px;
        }
        .news-content th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .news-content td {
            vertical-align: top;
        }
        
        /* Hide empty paragraphs (blank table cells or extra spacing) */
        .news-content p:empty,
        .news-content p:blank {
            display: none;
        }
        .news-content p br:only-child {
            display: none;
        }
        /* Make table visible even if Bootstrap resets it */
        .news-content table {
            display: table !important;
        }
        .news-content tr {
            display: table-row !important;
        }
        .news-content td,
        .news-content th {
            display: table-cell !important;
        }
        /* RTL list indent fix */
        [dir="rtl"] .news-content ol,
        [dir="rtl"] .news-content ul {
            padding-inline-start: 0;
            padding-inline-end: 1.8rem;
        }
        /* RTL table text alignment */
        [dir="rtl"] .news-content th,
        [dir="rtl"] .news-content td {
            text-align: right;
        }

/* Override global news-image style for detail page */
.news-detail .news-image {
    height: auto !important;
    overflow: visible !important;
}

.news-detail .news-image img {
    height: auto !important;
    object-fit: contain !important;
    width: 100% !important;
}
		/* Desktop — fixed height, cover crop is fine */
.news-main-img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    object-position: center;
    border-radius: 8px;
    display: block;
}

/* Mobile — show full image, no cropping */
@media (max-width: 767px) {
    .news-main-img {
        height: auto !important;
        object-fit: unset !important;
    }
}
		
    </style>
</head>
<body class="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="images/mast-logo.png" alt="MAST Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><?php echo t('home'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#about"><?php echo t('about'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="programs.php"><?php echo t('programs'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#partners"><?php echo t('partners'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#testimonials"><?php echo t('testimonials'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php"><?php echo t('faq'); ?></a></li>
                    <li class="nav-item"><a class="nav-link donate-btn" href="donate.php">
                        <i class="fas fa-heart"></i> <?php echo t('donate'); ?></a></li>
                </ul>
                <div class="lang-switcher-nav">
                    <a href="?id=<?php echo $_GET['id'] ?? ''; ?>&lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?id=<?php echo $_GET['id'] ?? ''; ?>&lang=ar" class="lang-btn <?php echo $lang == 'ar' ? 'active' : ''; ?>">ع</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1><?php echo t('news'); ?></h1>
                    <p><?php echo $news_item ? htmlspecialchars($lang == 'ar' ? $news_item['title_ar'] : $news_item['title_en']) : ''; ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i><?php echo t('back_to_home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Section -->
    <section class="container my-5">
        <?php if ($news_item): ?>
            <div class="row">
                <!-- Quick Links Sidebar -->
                <div class="col-lg-4 mb-4 order-2 order-lg-1">
                    <div class="quick-links">
                        <h3><?php echo t('quick_links'); ?></h3>
                        <div class="list-group">
                            <a href="index.php" class="list-group-item">
                                <i class="fas fa-home"></i><?php echo t('home'); ?>
                            </a>
                            <a href="index.php#about" class="list-group-item">
                                <i class="fas fa-info-circle"></i><?php echo t('about'); ?>
                            </a>
                            <a href="index.php#programs" class="list-group-item">
                                <i class="fas fa-graduation-cap"></i><?php echo t('programs'); ?>
                            </a>
                            <a href="index.php#partners" class="list-group-item">
                                <i class="fas fa-handshake"></i><?php echo t('partners'); ?>
                            </a>
                            <a href="index.php#testimonials" class="list-group-item">
                                <i class="fas fa-comments"></i><?php echo t('testimonials'); ?>
                            </a>
                            <a href="index.php#contact" class="list-group-item">
                                <i class="fas fa-envelope"></i><?php echo t('contact'); ?>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Related News Sidebar -->
                    <?php if (!empty($related_news)): ?>
                        <div class="quick-links mt-4">
                            <h3><?php echo t('related_news'); ?></h3>
                            <?php foreach ($related_news as $related): ?>
                                <div class="card mb-3">
                                    <?php if ($related['image_path'] && file_exists('uploads/' . $related['image_path'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($related['image_path']); ?>" 
                                             class="card-img-top" 
                                             alt="<?php echo htmlspecialchars($lang == 'ar' ? $related['title_ar'] : $related['title_en']); ?>">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <?php echo htmlspecialchars($lang == 'ar' ? $related['title_ar'] : $related['title_en']); ?>
                                        </h5>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <?php echo date('F d, Y', strtotime($related['publish_date'])); ?>
                                            </small>
                                        </p>
                                        <a href="news-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-primary">
                                            <?php echo t('read_more'); ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- News Content -->
                <div class="col-lg-8 order-1 order-lg-2">
                    <article class="news-detail">
                        <?php if ($news_item['image_path'] && file_exists('uploads/' . $news_item['image_path'])): ?>
<div class="news-image mb-4" style="border-radius: 8px; background: #f8f9fa;">
    <img src="uploads/<?php echo htmlspecialchars($news_item['image_path']); ?>" 
         alt="<?php echo htmlspecialchars($lang == 'ar' ? $news_item['title_ar'] : $news_item['title_en']); ?>" 
         class="img-fluid" style="width: 100%; height: auto; display: block; border-radius: 8px;">
</div>
                        <?php endif; ?>
                        
                        <div class="news-meta mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-2"></i>
                                <?php echo t('published_on'); ?>: <?php echo date('F d, Y', strtotime($news_item['publish_date'])); ?>
                            </small>
                        </div>
                        
                        <h2 class="mb-4"><?php echo htmlspecialchars($lang == 'ar' ? $news_item['title_ar'] : $news_item['title_en']); ?></h2>
                        
                        <!-- Output raw Quill HTML with enhanced table display -->
                        <?php
                        $content = $lang == 'ar' ? ($news_item['content_ar'] ?? '') : ($news_item['content_en'] ?? '');
                        // Remove empty <p> tags that create blank spaces (e.g. <p></p> or <p><br></p>)
                        $content = preg_replace('/<p>\s*(<br\s*\/?>)?\s*<\/p>/i', '', $content);
                        ?>
                        <div class="news-content" <?php echo $lang == 'ar' ? 'dir="rtl"' : ''; ?>>
                            <?php echo $content; ?>
                        </div>
                        
                        <?php if (!empty($news_item['button_url'])): ?>
                            <div class="mt-4 pt-3 border-top">
                                <a href="<?php echo htmlspecialchars($news_item['button_url']); ?>" 
                                   target="<?php echo $news_item['open_new_tab'] ? '_blank' : '_self'; ?>"
                                   class="btn btn-primary btn-lg">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    <?php echo t('visit_link'); ?>
                                    <?php if ($news_item['open_new_tab']): ?>
                                        <i class="fas fa-arrow-up-right-from-square ms-2"></i>
                                    <?php endif; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </article>
                </div>
            </div>
        <?php else: ?>
            <!-- News Not Found -->
            <div class="row">
                <div class="col-12 text-center py-5">
                    <i class="fas fa-exclamation-circle fa-5x text-muted mb-4"></i>
                    <h2><?php echo t('news_not_found'); ?></h2>
                    <p class="text-muted mb-4">The news item you're looking for doesn't exist or has been removed.</p>
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i><?php echo t('return_home'); ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    </script>
</body>
</html>