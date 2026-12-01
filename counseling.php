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
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    $counseling_members = [];
}

// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'counseling' => 'Advising Committee',
            'welcome' => 'Welcome to Our Advising Committee Page',
            'our_team' => 'Meet Our Expert Counselors',
            'professional_guidance' => '<center>The presence of the Advisory Board reflects our belief in partnership and integration;
			,<br> they are the voice of wisdom and the eyes of experience that support and guide our journey forward.</center>',
            'academic_excellence' => 'Academic Excellence',
            'personal_development' => 'Personal Development',
            'career_counseling' => 'Career Counseling',
            'mental_health' => 'Mental Health Support',
            'services' => 'Advising Committee',
            'about_counseling' => 'About Counseling Services',
            'mission' => 'Our Mission',
            'commitment' => 'Our Commitment',
            'contact_counseling' => 'Contact Counseling Services',
            'schedule_appointment' => 'Schedule Appointment',
            'learn_more' => 'Learn More',
            'name' => 'Name',
            'profession' => 'Profession',
            'biography' => 'Biography',
            'services_offered' => 'Services Offered',
            'academic_support' => 'Academic Support',
            'building_strategics' => 'Advising',
            'career_guidance' => 'Career Guidance',
            'partnership_growth' => 'Partnership Growth',
            'quick_links' => 'Quick Links',
            'home' => 'Home',
            'about' => 'About Us',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'calendar' => 'Calendar',
            'alumni' => 'Alumni',
            'testimonials' => 'Testimonials',
            'contact' => 'Contact Us',
            'back_to_school' => 'Back to Home',
            'read_more' => 'Read More',
			'faq' => 'FAQ',
			'donate' => 'Donate',

            'read_less' => 'Read Less',
        ],
        'ar' => [
		    'faq' => 'س&ج',
			 'donate' => 'تبرع',
            'counseling' => 'الهيئة الاستشارية',
            'welcome' => 'مرحباً بكم في صفحة الهيئة الاستشارية',
            'our_team' => 'تعرف على فريق الإرشاد المتخصص',
            'professional_guidance' => '<center>وجود الهيئة الاستشارية يعكس إيماننا بالشراكة والتكامل؛ <br>فهم صوت الحكمة وعيون الخبرة التي تسند مسيرتنا.</center>',
            'academic_excellence' => 'التميز الأكاديمي',
            'personal_development' => 'التطوير الشخصي',
            'career_counseling' => 'الإرشاد المهني',
            'mental_health' => 'دعم الصحة النفسية',
            'services' => 'الهيئةالاستشارية',
            'about_counseling' => 'حول خدمات الإرشاد',
            'mission' => 'رسالتنا',
            'commitment' => 'التزامنا',
            'contact_counseling' => 'اتصل بخدمات الإرشاد',
            'schedule_appointment' => 'احجز موعداً',
            'learn_more' => 'تعلم المزيد',
            'name' => 'الاسم',
            'profession' => 'المهنة',
            'biography' => 'السيرة الذاتية',
            'services_offered' => 'الخدمات المقدمة',
            'academic_support' => 'الدعم الأكاديمي',
            'building_strategics' => 'المشورة',
            'career_guidance' => 'الإرشاد المهني',
            'partnership_growth' => 'تنمية الشراكات',
            'quick_links' => 'روابط سريعة',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البربامج والمنح',

            'partners' => 'شركاؤنا',
            'calendar' => 'التقويم',
            'alumni' => 'الخريجين',
            'testimonials' => 'آراء الطلاب',
            'contact' => 'اتصل بنا',
            'back_to_school' => 'العودة إلى الرئيسية',
            'read_more' => 'اقرأ المزيد',
            'read_less' => 'اقرأ أقل',
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}

// Function to truncate text to approximately N words
function truncate_words($text, $word_limit = 120) {
    $words = preg_split('/\s+/', $text);
    if (count($words) <= $word_limit) {
        return ['preview' => $text, 'full' => $text, 'truncated' => false];
    }
    
    $preview = implode(' ', array_slice($words, 0, $word_limit)) . '...';
    return ['preview' => $preview, 'full' => $text, 'truncated' => true];
}

// Fetch counseling members data
$counseling_members = [];

if ($pdo) {
    try {
        $counseling_stmt = $pdo->query("SELECT * FROM counseling_committee ORDER BY display_order, id");
        $counseling_members = $counseling_stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("Fetched " . count($counseling_members) . " counseling members");
    } catch (Exception $e) {
        error_log("Counseling query failed: " . $e->getMessage());
        $counseling_members = [];
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('counseling'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
           <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />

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
                <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><?php echo t('counseling'); ?></a></li>
			    <li class="nav-item"><a class="nav-link" href="index.php?#testimonials"><?php echo t('testimonials'); ?></a></li>
			    <li class="nav-item"><a class="nav-link" href="faq.php"><?php echo t('faq'); ?></a></li>
  			    <li class="nav-item"><a class="nav-link donate-btn" href="donate.php"><i class="fas fa-heart"></i> <?php echo t('donate'); ?></a></li>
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
                    <h1><?php echo t('counseling'); ?></h1>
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
<div class="section-title text-center">
                <h2><?php echo t('services'); ?></h2>
                <p><?php echo t('professional_guidance'); ?></p>
            </div>
    <!-- Counseling Carousel -->
    <section class="counseling-carousel">
        <div class="carousel-container">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <?php if (!empty($counseling_members)): ?>
                        <?php foreach ($counseling_members as $index => $member): ?>
                            <?php 
                            $name = $lang == 'ar' ? $member['name_ar'] : $member['name_en'];
                            $profession = $lang == 'ar' ? $member['profession_ar'] : $member['profession_en'];
                            $bio = $lang == 'ar' ? $member['bio_ar'] : $member['bio_en'];
                            $image = $member['image_path'];
                            
                            // Truncate bio to 120 words for preview
                            $bio_data = truncate_words($bio, 120);
                            ?>
                            <div class="swiper-slide">
                                <div class="counselor-card">
                                    <div class="counselor-avatar">
                                        <?php if (!empty($image) && file_exists('uploads/' . $image)): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($name); ?>">
                                        <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                                <i class="fas fa-user fa-4x text-secondary"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="counselor-info">
                                        <h3 class="counselor-name"><?php echo htmlspecialchars($name); ?></h3>
                                        <div class="counselor-profession">
                                            <i class="fas fa-user-tie"></i>
                                            <?php echo htmlspecialchars($profession); ?>
                                        </div>
                                        <div class="counselor-bio">
                                            <div class="bio-preview" id="bio-preview-<?php echo $index; ?>">
                                                <?php echo nl2br(htmlspecialchars($bio_data['preview'])); ?>
                                            </div>
                                            <?php if ($bio_data['truncated']): ?>
                                                <div class="bio-full" id="bio-full-<?php echo $index; ?>">
                                                    <?php echo nl2br(htmlspecialchars($bio_data['full'])); ?>
                                                </div>
                                                <button class="read-more-btn" onclick="toggleBio(<?php echo $index; ?>)" id="toggle-btn-<?php echo $index; ?>">
                                                    <span id="toggle-text-<?php echo $index; ?>"><?php echo t('read_more'); ?></span>
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="swiper-slide">
                            <div class="counselor-card">
                                <div class="counselor-info text-center">
                                    <h3 class="counselor-name">No Counselors Available</h3>
                                    <div class="counselor-profession">
                                        <i class="fas fa-user-tie"></i>
                                        Counseling Services
                                    </div>
                                    <p class="counselor-bio">No counselor information is available at the moment. Please check back later.</p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4 class="service-title"><?php echo t('academic_support'); ?></h4>
                        <p class="service-description"><?php echo $lang == 'ar' ? 'دعم أكاديمي لتحقيق الأهداف الدراسية' : 'Academic support to achieve educational goals'; ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4 class="service-title"><?php echo t('building_strategics'); ?></h4>
                        <p class="service-description"><?php echo $lang == 'ar' ? 'بناء الشراكات ومواءمة البرامج' : 'Building strategic partnerships and collaboration'; ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h4 class="service-title"><?php echo t('career_guidance'); ?></h4>
                        <p class="service-description"><?php echo $lang == 'ar' ? 'موائمة برامج المؤسسة مع احتياجات الواقع العملي وسوق العمل' : 'Align institutional programs with real-world needs'; ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h4 class="service-title"><?php echo t('partnership_growth'); ?></h4>
                        <p class="service-description"><?php echo $lang == 'ar' ? 'يقدّم المشورة بشأن بناء الشراكات والتعاونات الاستراتيجية' : 'Advises on building strategic partnerships and collaborations'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <?php include('footer.php');?>
    

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        // Translation strings for JavaScript
        const readMoreText = "<?php echo t('read_more'); ?>";
        const readLessText = "<?php echo t('read_less'); ?>";
        
        // Toggle bio read more/less
        function toggleBio(index) {
            const preview = document.getElementById('bio-preview-' + index);
            const full = document.getElementById('bio-full-' + index);
            const toggleBtn = document.getElementById('toggle-btn-' + index);
            const toggleText = document.getElementById('toggle-text-' + index);
            
            if (full.classList.contains('show')) {
                // Hide full bio, show preview
                full.classList.remove('show');
                preview.style.display = 'block';
                toggleText.textContent = readMoreText;
                toggleBtn.classList.remove('expanded');
            } else {
                // Hide preview, show full bio
                preview.style.display = 'none';
                full.classList.add('show');
                toggleText.textContent = readLessText;
                toggleBtn.classList.add('expanded');
            }
        }
        
        // Initialize Counseling Carousel
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                768: {
                    slidesPerView: 1,
                    spaceBetween: 40,
                },
                1024: {
                    slidesPerView: 1,
                    spaceBetween: 50,
                }
            },
            on: {
                slideChange: function () {
                    // Reset all bios to preview state when changing slides
                    document.querySelectorAll('.bio-full.show').forEach(function(el) {
                        el.classList.remove('show');
                    });
                    document.querySelectorAll('.bio-preview').forEach(function(el) {
                        el.style.display = 'block';
                    });
                    document.querySelectorAll('.read-more-btn').forEach(function(btn) {
                        btn.classList.remove('expanded');
                        const index = btn.id.replace('toggle-btn-', '');
                        const toggleText = document.getElementById('toggle-text-' + index);
                        if (toggleText) {
                            toggleText.textContent = readMoreText;
                        }
                    });
                }
            }
        });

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