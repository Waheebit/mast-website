<?php
session_start();
// config.php - Database configuration
$db_file = dirname(__FILE__) . '/mast.db';

try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Create uploads directory if it doesn't exist
$upload_dir = dirname(__FILE__) . '/uploads/about';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}


// Language settings
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'];

// Site configuration
define('SITE_NAME', 'Michigan Academy of Science and Technology');
define('SITE_URL', 'http://mast-edu.org/');
define('UPLOAD_PATH', dirname(__FILE__) . '/uploads/');
define('BASE_URL', '/site/');

// Include database
require_once 'includes/db.php';

// Language arrays
$translations = [
    'en' => [
        'home' => 'Home',
        'about' => 'About Us',
        'programs' => 'Our Programs',
        'partners' => 'Partners',
        'news' => 'News',
        'calendar' => 'University Calendar',
        'faq' => 'FAQ',
        'testimonials' => 'Testimonials',
        'counseling' => 'Counseling Committee',
        'admissions' => 'Admission Requirements',
        'donate' => 'Donate',
        'login' => 'Student Login',
        'staff_login' => 'Staff Portal',
        'email' => 'Email',
        'educational_channel' => 'Educational Channel',
        'mission' => 'Mission',
        'vision' => 'Vision & Values',
        'contact' => 'Contact Us'
    ],
    'ar' => [
        'home' => 'الرئيسية',
        'about' => 'من نحن',
        'programs' => 'برامجنا',
        'partners' => 'شركاؤنا',
        'news' => 'أخبار الأكاديمية',
        'calendar' => 'التقويم الجامعي',
        'faq' => 'الأسئلة الشائعة',
        'testimonials' => 'آراء الطلاب',
        'counseling' => 'لجنة الإرشاد',
        'admissions' => 'متطلبات القبول',
        'donate' => 'تبرع',
        'login' => 'بوابة الطالب',
        'staff_login' => 'بوابة هيئة التدريس',
        'email' => 'البريد الإلكتروني',
        'educational_channel' => 'القناة التعليمية',
        'mission' => 'الرسالة',
        'vision' => 'الرؤية والقيم',
        'contact' => 'اتصل بنا'
    ]
];

function t($key) {
    global $lang, $translations;
    return $translations[$lang][$key] ?? $key;
}



?>