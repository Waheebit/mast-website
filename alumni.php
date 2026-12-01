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

try {
    if (!file_exists($db_file)) {
        throw new Exception("Database file not found: " . $db_file);
    }
    
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Test query
    $test_stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table';");
    $tables = $test_stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Available tables: " . print_r($tables, true));
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    $alumni = [];
    $events = [];
    $news_items = [];
    $testimonials = [];
}

// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'alumni' => 'Alumni',
            'welcome' => 'Welcome Alumni',
            'join_community' => 'Join Our Alumni Community',
            'success_stories' => 'Success Stories',
            'networking' => 'Networking Opportunities',
            'career_services' => 'Career Services',
            'events' => 'Upcoming Events',
            'news' => 'Alumni News',
            'donate' => 'Donate',
            'contact_alumni' => 'Contact Alumni Office',
            'year_graduated' => 'Year Graduated',
            'current_position' => 'Current Position',
            'company' => 'Company',
            'location' => 'Location',
            'achievements' => 'Achievements',
            'read_more' => 'Read More',
            'alumni_directory' => 'Alumni Directory',
            'update_profile' => 'Update Profile',
            'newsletter' => 'Newsletter',
            'mentorship' => 'Mentorship Program',
            'scholarships' => 'Scholarships',
            'reunion' => 'Reunion Events',
            'quick_links' => 'Quick Links',
            'home' => 'Home',
            'about' => 'About Us',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'testimonials' => 'Testimonials',
            'calendar' => 'Calendar',
            'contact' => 'Contact Us',
            'faq' => 'FAQ',
            'counseling' => 'Advising Committee',
            'back_to_school' => 'Back to School',
            'verify_student' => 'Student Verification',
            'verify_desc' => 'Verify the enrollment or graduation status of a MAST student or alumni.',
            'verify_btn' => 'Verify a Student',
            'verify_portal' => 'Verification Portal',
        ],
        'ar' => [
            'counseling' => 'الهيئة الاستشارية',
            'faq' => 'س&ج',
            'alumni' => 'الخريجين',
            'welcome' => 'مرحباً بالخريجين',
            'join_community' => 'انضم لمجتمع الخريجين',
            'success_stories' => 'قصص النجاح',
            'networking' => 'فرص التشبيك',
            'career_services' => 'خدمات التوظيف',
            'events' => 'الفعاليات القادمة',
            'news' => 'أخبار الخريجين',
            'donate' => 'تبرع',
            'contact_alumni' => 'اتصل بمنسق الخريجين',
            'year_graduated' => 'سنة التخرج',
            'current_position' => 'المنصب الحالي',
            'company' => 'الشركة',
            'location' => 'الموقع',
            'achievements' => 'الإنجازات',
            'read_more' => 'اقرأ المزيد',
            'alumni_directory' => 'دليل الخريجين',
            'update_profile' => 'تحديث الملف الشخصي',
            'newsletter' => 'نشرة الأخبار',
            'mentorship' => 'الهيئة الاستشارية',
            'scholarships' => 'المنح الدراسية',
            'reunion' => 'فعاليات التخرج',
            'quick_links' => 'روابط سريعة',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البرامج والمنح',
            'partners' => 'شركاؤنا',
            'testimonials' => 'آراء الطلاب',
            'calendar' => 'التقويم',
            'contact' => 'اتصل بنا',
            'back_to_school' => 'العودة إلى الرئيسية',
            'verify_student' => 'التحقق من سجل الطالب',
            'verify_desc' => 'تحقق من حالة التسجيل أو التخرج لطالب أو خريج في أكاديمية ميتشجان للعلوم والتكنولوجيا.',
            'verify_btn' => 'التحقق من طالب',
            'verify_portal' => 'بوابة التحقق',
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}

// Fetch data only if database connection is successful
$alumni = [];
$events = [];
$news_items = [];
$testimonials = [];

if ($pdo) {
    try {
        $alumni_stmt = $pdo->query("SELECT * FROM alumni ORDER BY graduation_year DESC LIMIT 6");
        $alumni = $alumni_stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("Fetched " . count($alumni) . " alumni records");
    } catch (Exception $e) {
        error_log("Alumni query failed: " . $e->getMessage());
        $alumni = [];
    }

    try {
        $events_stmt = $pdo->query("SELECT * FROM alumni_events ORDER BY event_date ASC LIMIT 6");
        $events = $events_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Alumni events query failed: " . $e->getMessage());
        $events = [];
    }

    try {
        $news_stmt = $pdo->query("SELECT * FROM alumni_news ORDER BY publish_date DESC LIMIT 6");
        $news_items = $news_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Alumni news query failed: " . $e->getMessage());
        $news_items = [];
    }

    try {
        $testimonials_stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 10");
        $testimonials = $testimonials_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Testimonials query failed: " . $e->getMessage());
        $testimonials = [];
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('alumni'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />

    <style>
        /* ── Student Verification Card ── */
        .verify-card {
            background: linear-gradient(135deg, #0d3b6e 0%, #1565c0 100%);
            border-radius: 16px;
            padding: 2rem 2.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        .verify-card::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            pointer-events: none;
        }
        .verify-card::after {
            content: '';
            position: absolute;
            bottom: -60px;
            right: 60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            pointer-events: none;
        }
        .verify-card .verify-icon {
            flex-shrink: 0;
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        .verify-card .verify-body {
            flex: 1;
        }
        .verify-card h4 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }
        .verify-card p {
            font-size: 0.92rem;
            margin-bottom: 0;
            opacity: 0.85;
        }
        .verify-card .verify-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 0.75rem;
        }
        .verify-card .badge-pill {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            color: #fff;
            font-size: 0.78rem;
            padding: 4px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-verify {
            flex-shrink: 0;
            background: #fff;
            color: #0d3b6e;
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            transition: background 0.2s, transform 0.15s;
            z-index: 1;
        }
        .btn-verify:hover {
            background: #e3eefe;
            color: #0d3b6e;
            transform: translateY(-1px);
        }
        @media (max-width: 768px) {
            .verify-card {
                flex-direction: column;
                text-align: center;
                padding: 1.5rem;
                gap: 1.25rem;
            }
            .verify-card .verify-badges {
                justify-content: center;
            }
        }
        /* RTL adjustments */
        [dir="rtl"] .verify-card::before {
            right: auto;
            left: -40px;
        }
        [dir="rtl"] .verify-card::after {
            right: auto;
            left: 60px;
        }

        /* Tighten page header bottom */
        .page-header {
            padding-bottom: 1rem !important;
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
                <li class="nav-item"><a class="nav-link" href="index.php?#about"><?php echo t('about'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?#programs"><?php echo t('programs'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?#partners"><?php echo t('partners'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><?php echo t('alumni'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials"><?php echo t('testimonials'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="faq.php"><?php echo t('faq'); ?></a></li>
                <li class="nav-item"><a class="nav-link donate-btn" href="donate.php">
                <i class="fas fa-heart"></i> <?php echo t('donate'); ?></a></li>
            </ul>
                <div class="lang-switcher-nav">
                    <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ar" class="lang-btn <?php echo $lang == 'ar' ? 'active' : ''; ?>">ع</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1><?php echo t('alumni'); ?></h1>
                    <p><?php echo t('welcome'); ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i><?php echo t('back_to_school'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Student Verification Section -->
    <section class="container mt-3 mb-2">
        <div class="verify-card">
            <div class="verify-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="verify-body">
                <h4><?php echo t('verify_student'); ?></h4>
                <p><?php echo t('verify_desc'); ?></p>
                <div class="verify-badges">
                    <span class="badge-pill">
                        <i class="fas fa-shield-alt fa-xs"></i>
                        <?php echo $lang == 'ar' ? 'التحقق الرسمي' : 'Official verification'; ?>
                    </span>
                    <span class="badge-pill">
                        <i class="fas fa-clock fa-xs"></i>
                        <?php echo $lang == 'ar' ? 'نتائج فورية' : 'Instant results'; ?>
                    </span>
                    <span class="badge-pill">
                        <i class="fas fa-lock fa-xs"></i>
                        <?php echo $lang == 'ar' ? 'آمن وموثوق' : 'Secure & trusted'; ?>
                    </span>
                </div>
            </div>
            <a href="https://mast-edu.org/portal/verify.php" target="_blank" class="btn-verify">
                <i class="fas fa-search"></i>
                <?php echo t('verify_btn'); ?>
            </a>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section class="container mb-5">
      <div class="row">
            <div class="col-lg-4">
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
                        <a href="#testimonials" class="list-group-item">
                            <i class="fas fa-comments"></i><?php echo t('testimonials'); ?>
                        </a>
                        <a href="index.php#contact" class="list-group-item">
                            <i class="fas fa-envelope"></i><?php echo t('contact'); ?>
                        </a>
                    </div>
                </div>
            </div>

        <div class="col-lg-8">
          <div class="quick-links">
                    <h3><?php echo t('join_community'); ?></h3>
            <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5><a target="_blank" href="alumni/alumni23/"><?php echo t('alumni_directory'); ?></a></h5>
                                <p class="text-muted mb-0"><?php echo $lang == 'ar' ? 'العام الجامعي 2022-2023 الدفعةالأولى' : 'Academic Year 2022-2023'; ?></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5><a target="_blank" href="alumni/alumni24/"><?php echo t('alumni_directory'); ?></a></h5>
                                <p class="text-muted mb-0"><?php echo $lang == 'ar' ? 'العام الجامعي 2023-2024 الدفعة الثانية' : 'Academic Year 2023-2024'; ?></p>
                           </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5><a target="_blank" href="alumni/alumni25/"><?php echo t('alumni_directory'); ?></a></h5>
                                <p class="text-muted mb-0"><?php echo $lang == 'ar' ? 'العام الجامعي 2024-2025 الدفعة الثالثة' : 'Academic Year 2024-2025'; ?></p>
                           </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5><a target="_blank" href="#"><?php echo t('alumni_directory'); ?></a></h5>
                                <p class="text-muted mb-0"><?php echo $lang == 'ar' ? 'العام الجامعي 2025-2026' : 'Academic Year 2025-2026'; ?></p>
                           </div>
                        </div>
            </div>
         </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials-section" style="padding-top: 0; margin-top: -2rem;">
        <div class="container">
            <div class="section-title <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <h2><?php echo $lang == 'ar' ? '🗣️ آراء الطلاب' : '🗣️ Student Testimonials'; ?></h2>
                <p><?php echo $lang == 'ar' ? 'ماذا يقول طلابنا عن تجربتهم معنا' : 'What our students say about their experience'; ?></p>
            </div>

            <?php if (!empty($testimonials)): ?>
            <div class="swiper testimonialsSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($testimonials as $testimonial):
                        $name       = $lang == 'ar' ? $testimonial['student_name_ar'] : $testimonial['student_name_en'];
                        $program    = $lang == 'ar' ? $testimonial['program_ar']       : $testimonial['program_en'];
                        $text       = $lang == 'ar' ? $testimonial['testimonial_ar']   : $testimonial['testimonial_en'];
                        $occupation = $lang == 'ar' ? $testimonial['occupation_ar']    : $testimonial['occupation_en'];
                        $country    = $lang == 'ar' ? $testimonial['country_ar']       : $testimonial['country_en'];
                        $rating     = $testimonial['rating'];
                        $image      = $testimonial['image_path'];
                        $maxLength  = 150;
                        $truncatedText = strlen($text) > $maxLength ? substr($text, 0, $maxLength) . '...' : $text;
                    ?>
                    <div class="swiper-slide">
                        <div class="testimonial-card <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                            <div class="student-image-wrapper">
                                <?php if (!empty($image) && file_exists('uploads/' . $image)): ?>
                                <img src="uploads/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($name); ?>">
                                <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                    <i class="fas fa-user fa-3x text-secondary"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="student-info mb-3">
                                <h5 class="mb-1"><?php echo htmlspecialchars($name); ?></h5>
                                <?php if (!empty($occupation)): ?>
                                <p class="text-muted mb-1"><small><?php echo htmlspecialchars($occupation); ?></small></p>
                                <?php endif; ?>
                                <?php if (!empty($country)): ?>
                                <p class="text-muted mb-1"><small>
                                    <i class="fas fa-map-marker-alt <?php echo $lang == 'ar' ? 'ms-1' : 'me-1'; ?>"></i>
                                    <?php echo htmlspecialchars($country); ?>
                                </small></p>
                                <?php endif; ?>
                                <p class="text-muted mb-0"><small><?php echo htmlspecialchars($program); ?></small></p>
                            </div>
                            <div class="rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $rating ? 'text-warning' : 'text-secondary'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="testimonial-text mb-2"><?php echo htmlspecialchars($truncatedText); ?></p>
                            <?php if (strlen($text) > $maxLength): ?>
                            <a href="#" class="read-more-link"
                               data-full-text="<?php echo htmlspecialchars($text); ?>"
                               data-short-text="<?php echo htmlspecialchars($truncatedText); ?>">
                                <?php echo $lang == 'ar' ? 'اقرأ المزيد' : 'Read more'; ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
            <?php else: ?>
            <div class="text-center">
                <p class="text-muted"><?php echo $lang == 'ar' ? 'لا توجد آراء متاحة حالياً' : 'No testimonials available at the moment.'; ?></p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php include('footer.php');?>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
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

        // Testimonials Swiper
        if (document.querySelector('.testimonialsSwiper')) {
            new Swiper('.testimonialsSwiper', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: true,
                autoplay: { delay: 4000, disableOnInteraction: false },
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev'
                },
                breakpoints: {
                    768:  { slidesPerView: 2 },
                    1024: { slidesPerView: 3 }
                }
            });
        }

        // Read more / Read less toggle for testimonials
        document.querySelectorAll('.read-more-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                var p = this.previousElementSibling;
                var isExpanded = this.dataset.expanded === 'true';
                p.textContent = isExpanded ? this.dataset.shortText : this.dataset.fullText;
                this.textContent = isExpanded
                    ? (document.documentElement.lang === 'ar' ? 'اقرأ المزيد' : 'Read more')
                    : (document.documentElement.lang === 'ar' ? 'اقرأ أقل'   : 'Read less');
                this.dataset.expanded = isExpanded ? 'false' : 'true';
            });
        });
    </script>
</body>
</html>