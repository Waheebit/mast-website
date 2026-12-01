<?php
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

// Database connection
$db_file = dirname(__FILE__) . '/mast.db';
try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'home' => 'Home',
            'about' => 'About',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'news' => 'News',
			'alumni' => 'Alumni',
            'calendar' => 'Calendar',
            'faq' => 'FAQ',
            'testimonials' => 'Testimonials',
            'counseling' => 'Advising Committee',
            'admissions' => 'Admission Requirements',
            'donate' => 'Donate',
            'login' => 'Student Login',
            'staff_login' => 'Staff Portal',
            'email' => 'Email',
            'educational_channel' => 'Educational Channel',
            'mission' => 'Mission',
            'vision' => 'Vision',
            'Values' => 'Values',
            'contact' => 'Contact Us',
            'view' => 'View',
            'view_all' => 'View All',
            'learn_more' => 'Learn More',
            'view_details' => 'View Details',
            'our_partners' => '🌐Our Partners',
            'latest_news' => 'Latest News',
            'student_testimonials' => '🗣️ Student Testimonials',
            'counseling_committee' => 'Advising Committee',
            'admission_requirements' => 'Admission Requirements',
            'quick_links' => 'Quick Links',
            'connect_with_us' => 'Connect With Us',
            'all_rights_reserved' => 'All rights reserved',
            'phone' => 'Phone',
            'address' => 'Address',
            'follow_us' => 'Follow Us',
            'read_more' => 'Read more',
            'read_less' => 'Read less',
            'visit_website' => 'Visit Website'
        ],
        'ar' => [
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'المنح والبرامج',
            'partners' => 'شركاؤنا',
            'news' => 'أخبار الأكاديمية',
			'alumni' => 'الخريجين',
            'calendar' => 'التقويم',
            'faq' => 'س&ج',
            'testimonials' => 'آراء الطلاب',
            'counseling' => 'الهيئة الاستشارية',
            'admissions' => 'متطلبات القبول',
            'donate' => 'تبرع',
            'login' => 'بوابة الطالب',
            'staff_login' => 'بوابة هيئة التدريس',
            'email' => 'البريد الإلكتروني',
            'educational_channel' => 'القناة التعليمية',
            'mission' => 'الرسالة',
            'vision' => 'الرؤية',
            'Values' => 'القيم',
            'contact' => 'اتصل بنا',
            'view' => 'عرض',
            'view_all' => 'عرض الكل',
            'learn_more' => 'اقرأ المزيد',
            'view_details' => 'عرض التفاصيل',
            'our_partners' => '🌐شركاؤنا',
            'latest_news' => 'أحدث الأخبار',
            'student_testimonials' => '🗣️ آراء الطلاب',
            'counseling_committee' => 'الهيئةالاستشارية',
            'admission_requirements' => 'متطلبات القبول',
            'quick_links' => 'روابط سريعة',
            'connect_with_us' => 'تواصل معنا',
            'all_rights_reserved' => 'جميع الحقوق محفوظة',
            'phone' => 'الهاتف',
            'address' => 'العنوان',
            'follow_us' => 'تابعونا',
            'read_more' => 'اقرأ المزيد',
            'read_less' => 'اقرأ أقل',
            'visit_website' => 'زيارة الموقع'
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}

// Fetch slider data
$slider_stmt = $pdo->query("SELECT * FROM slider WHERE is_active = 1 ORDER BY display_order LIMIT 5");
$sliders = $slider_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch programs data
$programs_stmt = $pdo->query("SELECT * FROM programs ORDER BY display_order LIMIT 10");
$programs = $programs_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch partners
$partners_stmt = $pdo->query("SELECT * FROM partners ORDER BY display_order LIMIT 12");
$partners = $partners_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch news
$news_stmt = $pdo->query("SELECT * FROM news WHERE is_active = 1 ORDER BY publish_date DESC LIMIT 3");
$news_items = $news_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch testimonials
$testimonials_stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 10");
$testimonials = $testimonials_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch committee
$committee_stmt = $pdo->query("SELECT * FROM counseling_committee ORDER BY display_order LIMIT 8");
$committee = $committee_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch about us content (Vision, Mission, Values)
$about_stmt = $pdo->query("SELECT * FROM about_us ORDER BY display_order");
$about_sections = $about_stmt->fetchAll(PDO::FETCH_ASSOC);

// Organize by section type for easy access
$about_content = [];
foreach ($about_sections as $section) {
    $about_content[$section['section_type']] = $section;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="facebook-domain-verification" content="4m942e34lcstdp99b097xo2rzqad82" />
    <title>Michigan Academy of Science & Technology</title>
	
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />

<link rel="icon" type="image/png" sizes="32x32" href="/site/images/favicon.png">
<link rel="icon" type="image/svg+xml" href="/site/images/favicon.svg" />
<link rel="shortcut icon" href="/site/images/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/site/images/apple-touch-icon.png" />
<meta name="apple-mobile-web-app-title" content="Michigan Academy of Science & Technology" />
<link rel="manifest" href="/site/images/site.webmanifest" />

</head>

<body class="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
    <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="images/mast-logo.png" alt="MAST Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#home"><?php echo t('home'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#about"><?php echo t('about'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="programs.php"><?php echo t('programs'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#partners"><?php echo t('partners'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>
			    <li class="nav-item"><a class="nav-link" href="#testimonials"><?php echo t('testimonials'); ?></a></li>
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




    <!-- Hero Slider -->
    <section id="home" class="hero-slider">
        <?php if (!empty($sliders)): ?>
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php foreach ($sliders as $slide): ?>
                <div class="swiper-slide">
                    <?php if ($slide['image_path'] && file_exists('uploads/' . $slide['image_path'])): ?>
                        <img src="uploads/<?php echo $slide['image_path']; ?>" class="slide-image" 
                             alt="<?php echo $lang == 'ar' ? $slide['title_ar'] : $slide['title_en']; ?>">
                    <?php else: ?>
                        <div class="slide-image" style="background: linear-gradient(135deg, #2c3e50, #3498db);"></div>
                    <?php endif; ?>
                    
                    <div class="slide-content">
                        <div class="container">
                            <div class="slide-text <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                                <h1><?php echo htmlspecialchars($lang == 'ar' ? $slide['title_ar'] : $slide['title_en']); ?></h1>
                                <p><?php echo htmlspecialchars($lang == 'ar' ? $slide['description_ar'] : $slide['description_en']); ?></p>
                                <a href="<?php echo htmlspecialchars($slide['button_link'] ?? '#about'); ?>" 
                                   target="<?php echo ($slide['open_new_tab'] ?? 0) ? '_blank' : '_self'; ?>"
                                   class="btn btn-primary">
                                    <?php echo htmlspecialchars($lang == 'ar' ? ($slide['button_text_ar'] ?? 'تعرف أكثر') : ($slide['button_text_en'] ?? 'Learn More')); ?>
                                    <?php if ($slide['open_new_tab'] ?? 0): ?>
                                        <i class="fas fa-external-link-alt ms-1"></i>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
        <?php else: ?>
        <div class="slide-content">
            <div class="container">
                <div class="slide-text <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                    <h1><?php echo $lang == 'ar' ? 'أكاديمية ميتشجان للعلوم والتكنولوجيا' : 'Michigan Academy of Science & Technology'; ?></h1>
                    <p><?php echo $lang == 'ar' ? 'التميز في التعليم، الابتكار في العلوم والتكنولوجيا' : 'Excellence in Education, Innovation in Science & Technology'; ?></p>
                    <a href="#about" class="btn btn-primary"><?php echo t('learn_more'); ?></a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </section>
	
	
	
<!-- Portal Access Cards Section -->
<section class="portal-access-section py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2><?php echo $lang == 'ar' ? 'البوابات الإلكترونية' : 'Portal Access'; ?></h2>
            <p><?php echo $lang == 'ar' ? 'الوصول السريع إلى البوابات الإلكترونية' : 'Quick access to our online portals'; ?></p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- New Student Portal -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="../portal/?lang=<?php echo $lang; ?>" class="portal-card-link">
                    <div class="portal-card">
                        <div class="portal-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5><?php echo $lang == 'ar' ? 'طالب جديد' : 'New Student'; ?></h5>
                        <p><?php echo $lang == 'ar' ? 'التقديم للالتحاق بالأكاديمية' : 'Apply to join our academy'; ?></p>
                        <div class="portal-arrow">
                            <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'left' : 'right'; ?>"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Current Student Portal -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="../portal/students/login.php?lang=<?php echo $lang; ?>" class="portal-card-link">
                    <div class="portal-card">
                        <div class="portal-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5><?php echo $lang == 'ar' ? 'بوابة الطالب' : 'Student Portal'; ?></h5>
                        <p><?php echo $lang == 'ar' ? 'الدخول إلى حسابك الطلابي' : 'Access your student account'; ?></p>
                        <div class="portal-arrow">
                            <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'left' : 'right'; ?>"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Instructor Portal -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="../portal/instructors/?lang=<?php echo $lang; ?>" class="portal-card-link">
                    <div class="portal-card">
                        <div class="portal-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h5><?php echo $lang == 'ar' ? 'بوابة المحاضر' : 'Instructor Portal'; ?></h5>
                        <p><?php echo $lang == 'ar' ? 'الدخول إلى حساب المحاضر' : 'Access instructor account'; ?></p>
                        <div class="portal-arrow">
                            <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'left' : 'right'; ?>"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Agent Portal -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="../portal/agents/agent_login.php?lang=<?php echo $lang; ?>" class="portal-card-link">
                    <div class="portal-card">
                        <div class="portal-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h5><?php echo $lang == 'ar' ? 'شركاء النجاح' : 'Agent Portal'; ?></h5>
                        <p><?php echo $lang == 'ar' ? 'الدخول إلى منصة شركاء النجاح' : 'Access agent account'; ?></p>
                        <div class="portal-arrow">
                            <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'left' : 'right'; ?>"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>


    <!-- Vision, Mission, Values Section -->
    <section id="about" class="vmv-section">
        <div class="container">
            <div class="section-title <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <h2><?php echo $lang == 'ar' ? 'رؤيتنا ورسالتنا وقيمنا' : 'Our Vision, Mission & Values'; ?></h2>
                <p><?php echo $lang == 'ar' ? 'ما نؤمن به وما نسعى لتحقيقه' : 'What we believe in and strive to achieve'; ?></p>
            </div>
            
            <div class="vmv-cards">
                <?php 
                // Display only vision, mission, and values as cards
                foreach ($about_sections as $section): 
                    $section_type = $section['section_type'];
                    
                    // Skip "about" section - we'll display it separately
                    if ($section_type == 'about') {
                        continue;
                    }
                    
                    $title = $lang == 'ar' ? $section['title_ar'] : $section['title_en'];
                    $content = $lang == 'ar' ? $section['content_ar'] : $section['content_en'];
                    
                    // Determine icon based on section type
                    if ($section_type == 'vision') {
                        $icon = 'fas fa-eye';
                    } elseif ($section_type == 'mission') {
                        $icon = 'fas fa-bullseye';
                    } elseif ($section_type == 'values') {
                        $icon = 'fas fa-heart';
                    } else {
                        $icon = 'fas fa-info-circle';
                    }
                ?>
                <div class="vmv-card <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                    <div class="vmv-icon">
                        <i class="<?php echo $icon; ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($title); ?></h3>
                    <p><?php echo htmlspecialchars($content); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- About Us content displayed as regular text -->
            <hr>
            <div class="section-title <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <h2><?php echo t('about'); ?></h2>
                <p><?php echo $lang == 'ar' ? 'اكتشف مبادئنا التوجيهية والتزامنا بالتميز' : 'Discover our guiding principles and commitment to excellence'; ?></p>
            </div>

            <?php 
            // Find and display the "about" section
            foreach ($about_sections as $section): 
                if ($section['section_type'] == 'about'): 
                    $about_title = $lang == 'ar' ? $section['title_ar'] : $section['title_en'];
                    $about_content = $lang == 'ar' ? $section['content_ar'] : $section['content_en'];
            ?>
            <div class="about-content mt-5 pt-5 border-top">
                <h3 class="mb-4 <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                    <?php echo htmlspecialchars($about_title); ?>
                </h3>
                <div class="row">
                    <div class="col-lg-10 mx-auto">
                        <p class="about-text mb-0 <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                            <?php echo nl2br(htmlspecialchars($about_content)); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php 
                    break; // Exit after finding the about section
                endif;
            endforeach; 
            ?>
        </div>
    </section>

   <Hr>

    <!-- Partners Section -->
    <section id="partners" class="partners-section">
        <div class="container">
            <div class="section-title <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <h2><?php echo t('our_partners'); ?></h2>
                <p><?php echo $lang == 'ar' ? 'شركاؤنا في التميز الأكاديمي' : 'Our partners in academic excellence'; ?></p>
            </div>
            
            <div class="row g-4">
                <?php if (!empty($partners)): ?>
                    <?php foreach ($partners as $partner): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="partner-logo">
                            <div class="partner-logo-image">
                                <?php if (!empty($partner['logo_path']) && file_exists('uploads/' . $partner['logo_path'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($partner['logo_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($lang == 'ar' ? $partner['name_ar'] : $partner['name_en']); ?>">
                                <?php else: ?>
                                    <span><?php echo htmlspecialchars($lang == 'ar' ? $partner['name_ar'] : $partner['name_en']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($partner['website_url'])): ?>
                            <a href="<?php echo htmlspecialchars($partner['website_url']); ?>" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="partner-website-btn">
                                <i class="fas fa-external-link-alt"></i>
                                <?php echo t('visit_website'); ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted"><?php echo $lang == 'ar' ? 'لا توجد شراكات متاحة حالياً' : 'No partners available at the moment.'; ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>



<!-- News Section -->
<section id="news" class="news-section py-5">
    <div class="container">
        <div class="section-title <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
            <h2><?php echo t('latest_news'); ?></h2>
            <p><?php echo $lang == 'ar' ? 'آخر أخبار وفعاليات الأكاديمية' : 'Latest news and events from the academy'; ?></p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($news_items)): ?>
                <?php foreach ($news_items as $news): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="news-card h-100">
                        <?php if (!empty($news['image_path']) && file_exists('uploads/' . $news['image_path'])): ?>
                        <div class="news-image">
                            <img src="uploads/<?php echo htmlspecialchars($news['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($lang == 'ar' ? $news['title_ar'] : $news['title_en']); ?>">
                            <div class="news-date">
                                <span><?php echo date('d M Y', strtotime($news['publish_date'])); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <h4 class="<?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                                <?php echo htmlspecialchars($lang == 'ar' ? $news['title_ar'] : $news['title_en']); ?>
                            </h4>
                            
                            <?php 
$content = $lang == 'ar' ? $news['content_ar'] : $news['content_en'];
$maxLength = 150;
$plainContent = strip_tags($content); // strip for truncation preview
$truncatedContent = strlen($plainContent) > $maxLength 
    ? substr($plainContent, 0, $maxLength) . '...' 
    : $plainContent;
?>
                            
                           <p class="<?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
    <?php echo $truncatedContent; ?>
</p>
                            
                            <a href="news-detail.php?id=<?php echo $news['id']; ?>" class="read-more-btn">
                                <?php echo t('read_more'); ?> 
                                <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'left' : 'right'; ?>"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted"><?php echo $lang == 'ar' ? 'لا توجد أخبار متاحة حالياً' : 'No news available at the moment.'; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>


   
    <!-- Testimonials Section with Carousel -->
    <section id="testimonials" class="testimonials-section">
        <div class="container">
            <div class="section-title <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <h2><?php echo t('student_testimonials'); ?></h2>
                <p><?php echo $lang == 'ar' ? 'ماذا يقول طلابنا عن تجربتهم معنا' : 'What our students say about their experience'; ?></p>
            </div>
            
            <?php if (!empty($testimonials)): ?>
            <div class="swiper testimonialsSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($testimonials as $testimonial): 
                        $name = $lang == 'ar' ? $testimonial['student_name_ar'] : $testimonial['student_name_en'];
                        $program = $lang == 'ar' ? $testimonial['program_ar'] : $testimonial['program_en'];
                        $text = $lang == 'ar' ? $testimonial['testimonial_ar'] : $testimonial['testimonial_en'];
                        $occupation = $lang == 'ar' ? $testimonial['occupation_ar'] : $testimonial['occupation_en'];
                        $country = $lang == 'ar' ? $testimonial['country_ar'] : $testimonial['country_en'];
                        $rating = $testimonial['rating'];
                        $image = $testimonial['image_path'];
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
                                <p class="text-muted mb-1"><small><i class="fas fa-map-marker-alt <?php echo $lang == 'ar' ? 'ms-1' : 'me-1'; ?>"></i><?php echo htmlspecialchars($country); ?></small></p>
                                <?php endif; ?>
                                <p class="text-muted mb-0"><small><?php echo htmlspecialchars($program); ?></small></p>
                            </div>
                            <div class="rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $rating ? 'text-warning' : 'text-secondary'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <?php 
                            $maxLength = 150;
                            $truncatedText = strlen($text) > $maxLength ? substr($text, 0, $maxLength) . '...' : $text;
                            ?>
                            <p class="testimonial-text mb-2"><?php echo htmlspecialchars($truncatedText); ?></p>
                            <?php if (strlen($text) > $maxLength): ?>
                            <a href="#" class="read-more-link" data-full-text="<?php echo htmlspecialchars($text); ?>" data-short-text="<?php echo htmlspecialchars($truncatedText); ?>">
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
        // Pass PHP variables to JavaScript
        window.siteConfig = {
            hasSliders: <?php echo !empty($sliders) ? 'true' : 'false'; ?>,
            hasTestimonials: <?php echo !empty($testimonials) ? 'true' : 'false'; ?>,
            lang: '<?php echo $lang; ?>',
            readMoreText: '<?php echo $lang == 'ar' ? 'اقرأ المزيد' : 'Read more'; ?>',
            readLessText: '<?php echo $lang == 'ar' ? 'اقرأ أقل' : 'Read less'; ?>'
        };
    </script>
    <script src="includes/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</body>
</html>