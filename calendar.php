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
$pdo = null;
try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Log the error but don't display it to users
    error_log("Database connection failed: " . $e->getMessage());
    $calendar_events = [];
}
$currentYear  = (int)date('Y');
$currentMonth = (int)date('n');

/*
 Academic year logic:
 Aug (8) – Dec → currentYear / currentYear+1
 Jan – Jul     → previousYear / currentYear
*/
if ($currentMonth >= 8) {
    $academicYear = $currentYear . '-' . ($currentYear + 1);
} else {
    $academicYear = ($currentYear - 1) . '-' . $currentYear;
}

// Simple translation function
function t($key) {
    global $lang, $academicYear; // ✅ IMPORTANT

    $translations = [
        'en' => [
		'day_name' => 'Day',
		'gregorian_date' => 'Gregorian Date',
		'hijri_date' => 'Hijri Date',
		'event_description' => 'Event',
		    'faq' => 'FAQ',
            'calendar' => 'Calendar',
            'academic_year' => 'Academic Year ' . $academicYear,
            'semester' => 'Semester Schedule',
            'important_dates' => 'Important Dates',
            'holidays' => 'Holidays',
            'exam_schedule' => 'Exam Schedule',
            'registration' => 'Registration Period',
            'add_drop' => 'Add/Drop Period',
            'withdrawal' => 'Withdrawal Deadline',
            'graduation' => 'Graduation Ceremony',
            'orientation' => 'New Student Orientation',
            'first_day' => 'First Day of Classes',
            'last_day' => 'Last Day of Classes',
            'break' => 'Break',
            'winter_break' => 'Winter Break',
            'spring_break' => 'Spring Break',
            'summer_session' => 'Summer Session',
            'back_to_school' => 'Back to School',
            'view_all_events' => 'View All Events',
            'event_details' => 'Event Details',
            'date' => 'Date',
            'event' => 'Event',
            'description' => 'Description',
            'location' => 'Location',
            'time' => 'Time',
            'contact' => 'Contact Us',
            'quick_links' => 'Quick Links',
            'home' => 'Home',
            'about' => 'About Us',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'testimonials' => 'Testimonials',
			'donate' => 'Donate',
            'alumni' => 'Alumni',
			'counseling' => 'Advising Committee',
        ],
        'ar' => [
		
		'day_name' => 'اليوم',
		'gregorian_date' => 'التاريخ الميلادي',
		'hijri_date' => 'التاريخ الهجري',
		'event_description' => 'الحدث',
		   'faq' => 'س&ج',
		    'counseling' => 'الهيئة الاستشارية',
            'calendar' => 'التقويم',
			 'donate' => 'تبرع',
            'academic_year' => 'العام الجامعي ' . $academicYear,
            'semester' => 'جدول الفصل الدراسي',
            'important_dates' => 'التواريخ المهمة',
            'holidays' => 'العطلات',
            'exam_schedule' => 'جدول الامتحانات',
            'registration' => 'فترة التسجيل',
            'add_drop' => 'فترة الإضافة/الحذف',
            'withdrawal' => 'موعد الانسحاب',
            'graduation' => 'حفلة التخرج',
            'orientation' => 'توجيه الطلاب الجدد',
            'first_day' => 'أول يوم من الدراسة',
            'last_day' => 'آخر يوم من الدراسة',
            'break' => 'إجازة',
            'winter_break' => 'إجازة الشتاء',
            'spring_break' => 'إجازة الربيع',
            'summer_session' => 'دورة الصيف',
            'back_to_school' => 'العودة إلى الرئيسية',
            'view_all_events' => 'عرض جميع الأحداث',
            'event_details' => 'تفاصيل الحدث',
            'date' => 'التاريخ',
            'event' => 'الحدث',
            'description' => 'الوصف',
            'location' => 'الموقع',
            'time' => 'الوقت',
            'contact' => 'اتصل بنا',
            'quick_links' => 'روابط سريعة',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البربامج والمنح',

            'partners' => 'شركاؤنا',
            'testimonials' => 'آراء الطلاب',
            'alumni' => 'الخريجين',
        ]
    ];

    return $translations[$lang][$key] ?? $key;
}

// Fetch calendar data from academic_calendar table
$calendar_events = [];
if ($pdo) {
    try {
        $calendar_stmt = $pdo->query("SELECT * FROM academic_calendar ORDER BY gregorian_date_iso, display_order");
        $calendar_events = $calendar_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        $calendar_events = [];
    }
}

// Group events by semester
$events_by_semester = [];
foreach ($calendar_events as $event) {
    $semester_title = $lang == 'ar' ? $event['semester_title_ar'] : $event['semester_title_en'];
    if (!isset($events_by_semester[$semester_title])) {
        $events_by_semester[$semester_title] = [];
    }
    $events_by_semester[$semester_title][] = $event;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('calendar'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <li class="nav-item"><a class="nav-link" href="programs.php"><?php echo t('programs'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?#partners"><?php echo t('partners'); ?></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><?php echo t('calendar'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>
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
                    <h1><?php echo t('calendar'); ?></h1>
                    <p><?php echo t('academic_year'); ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i><?php echo t('back_to_school'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Calendar Section -->
    <section class="calendar-section">
        <div class="container">
            <?php if (!empty($calendar_events)): ?>
                <?php foreach ($events_by_semester as $semester_title => $semester_events): ?>
                    <div class="semester-section">
                        <h2 class="semester-title"><?php echo htmlspecialchars($semester_title); ?></h2>
                        
                        <div class="table-responsive">
                            <table class="calendar-table">
                                <thead>
                                    <tr>
                                        <th><?php echo t('day_name'); ?></th>
                                        <th><?php echo t('gregorian_date'); ?></th>
                                        <th><?php echo t('hijri_date'); ?></th>
                                        <th><?php echo t('event_description'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($semester_events as $event): ?>
                                        <tr>
                                            <td class="date-info"><?php echo htmlspecialchars($lang == 'ar' ? $event['day_name_ar'] : ''); ?></td>
                                            <td class="date-info"><?php echo htmlspecialchars($event['gregorian_date']); ?></td>
                                            <td class="date-info"><?php echo htmlspecialchars($event['hijri_date']); ?></td>
                                            <td class="event-cell">
                                                <?php 
                                                $description = $lang == 'ar' ? $event['event_description_ar'] : $event['event_description_en'];
                                                echo htmlspecialchars($description); 
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                    <h3 class="text-muted"><?php echo $lang == 'ar' ? 'لا توجد أحداث متاحة حالياً' : 'No events available at the moment'; ?></h3>
                    <p class="text-muted"><?php echo $lang == 'ar' ? 'سيتم إضافة الأحداث قريباً' : 'Events will be added soon'; ?></p>
                </div>
            <?php endif; ?>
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
                        <a href="index.php#testimonials" class="list-group-item">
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
                    <h3><?php echo t('important_dates'); ?></h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <h5><?php echo t('registration'); ?></h5>
                                <p class="text-muted mb-0">August 1-15, 2024</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <h5><?php echo t('first_day'); ?></h5>
                                <p class="text-muted mb-0">August 26, 2024</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <h5><?php echo t('winter_break'); ?></h5>
                                <p class="text-muted mb-0">December 20, 2024 - January 10, 2025</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <h5><?php echo t('spring_break'); ?></h5>
                                <p class="text-muted mb-0">March 15-22, 2025</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
     <?php include('footer.php');?>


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
