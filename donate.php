<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Set default language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'];

// Include Stripe configuration
require_once '../portal/include/config.php';
require_once '../portal/vendor/stripe/stripe-php/init.php';

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

// ✅ Verify successful payment from Stripe
if (isset($_GET['payment_success']) && $_GET['payment_success'] === 'true') {
    $session_id = $_GET['session_id'] ?? '';
    if (!empty($session_id)) {
        try {
            $stripe_session = \Stripe\Checkout\Session::retrieve($session_id);
            if ($stripe_session->payment_status === 'paid') {
                $amount  = $stripe_session->amount_total / 100;
                $name    = $_GET['name'] ?? 'Anonymous';
                $email   = $_GET['email'] ?? '';
                $purpose = $_GET['purpose'] ?? 'General Support';

                $db = getDB();
                $stmt = $db->prepare("
                    INSERT INTO donations (name, email, amount, purpose, transaction_id)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $email, $amount, $purpose, $stripe_session->id]);

                header("Location: thankyou.php?amount=$amount");
                exit;
            }
        } catch (Exception $e) {
            error_log('Stripe verification error: ' . $e->getMessage());
        }
    }
}

// Translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'donate_title' => 'Donate - Sadaqah Jariyah',
            'donate_header' => 'Contribute Through Education',
            'donate_subheader' => 'Help build a better future through education 🌱',
            'hadith_text' => 'When a person dies, his deeds come to an end except for three: ongoing charity (Sadaqah Jariyah), knowledge from which benefit is gained, or a righteous child who prays for him.',
            'hadith_ref' => 'Sahih Muslim',
            'make_difference' => 'Your donation will make a real difference',
            'donation_impact' => 'Every dollar you donate opens the door of knowledge to a student in need and brings you continuous reward 🌿',
            'name_label' => 'Name (Optional)',
            'name_placeholder' => 'Your Name',
            'email_label' => 'Email (Optional)',
            'email_placeholder' => 'example@email.com',
            'purpose_label' => 'Donation Purpose',
'purpose_1' => '🎓 Help for Students Struggling with Payments',
'purpose_2' => '📘 Educational Grants for the Poor and Needy',
'purpose_3' => '💻 Support for Academy Technical Infrastructure Development',
'purpose_4' => '🤝 General Support for the Academy',
'purpose_5' => '📝 Student Struggling with Enrollment/Registration',
'purpose_6' => '🤖 Freelancing Using Artificial Intelligence',
            'amount_label' => 'Amount in USD ($)',
            'other_amount' => 'Other Amount',
            'amount_placeholder' => 'Enter amount',
            'donate_button' => 'Donate Now and Contribute to Sadaqah Jariyah',
            'footer_note_1' => 'All donations go towards supporting students and free educational initiatives.',
            'footer_note_2' => 'May Allah reward you with goodness 🌿',
            'quick_links' => 'Quick Links',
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
            'visit_website' => 'Visit Website',
            'back_to_school' => 'Back to School'
        ],
        'ar' => [
            'donate_title' => 'تبرع - صدقة جارية',
            'donate_header' => 'تبرع صدقة جارية',
            'donate_subheader' => 'ساهم في بناء مستقبل أفضل من خلال التعليم 🌱',
            'hadith_text' => 'إذا مات ابن آدم انقطع عمله إلا من ثلاث: صدقة جارية، أو علم ينتفع به، أو ولد صالح يدعو له',
            'hadith_ref' => 'رواه مسلم',
            'make_difference' => 'تبرعك سيحدث فرقاً حقيقياً',
            'donation_impact' => 'كل دولار تبرعت به يفتح باب علم لطالب محتاج ويعود عليك بالأجر الدائم 🌿',
            'name_label' => 'الاسم (اختياري)',
            'name_placeholder' => 'اسمك الكريم',
            'email_label' => 'البريد الإلكتروني (اختياري)',
            'email_placeholder' => 'example@email.com',
'purpose_label' => 'الغرض من التبرع',
'purpose_1' => '🎓 مساعدة طلاب متعثرين في السداد',
'purpose_2' => '📘 منح تعليمية للفقراء والمحتاجين',
'purpose_3' => '💻 دعم تطوير البنية التقنية للأكاديمية',
'purpose_4' => '🤝 دعم عام للأكاديمية',
'purpose_5' => '🧑‍🎓 طالب متعثر في التسجيل',
'purpose_6' => '🧑‍🎓 العمل الحر باستحدام الذكاء الاصطناعي',

            'amount_label' => 'المبلغ بالدولار ($)',
            'other_amount' => 'مبلغ آخر',
            'amount_placeholder' => 'أدخل المبلغ',
            'donate_button' => 'تبرع الآن وساهم في صدقة جارية',
            'footer_note_1' => 'جميع التبرعات تذهب لدعم الطلاب والمبادرات التعليمية المجانية.',
            'footer_note_2' => 'جزاك الله خيراً 🌿',
            'quick_links' => 'روابط سريعة',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البرامج والمنح',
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
            'visit_website' => 'زيارة الموقع',
            'back_to_school' => 'عودة إلى المدرسة'
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('donate_title'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        :root {
            --primary: #2c3e50;
            --primary-dark: #1a252f;
            --primary-blue: #3498db;
            --secondary: #2ecc71;
            --secondary-dark: #27ae60;
            --accent: #ff6b35;
            --light: #f7f9fb;
            --dark: #2c3e50;
            --gradient: linear-gradient(135deg, #2c3e50, #3498db);
            --gradient-reverse: linear-gradient(135deg, #3498db, #2c3e50);
            --shadow: 0 5px 15px rgba(0,0,0,0.1);
            --shadow-hover: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            padding-top: 76px;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .navbar {
            background: var(--gradient) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }
        
        .navbar-scrolled {
            padding-top: 5px;
            padding-bottom: 5px;
            background: var(--gradient-reverse) !important;
        }
        
        .navbar-brand img {
            height: 50px;
            transition: height 0.3s ease;
        }
        
        .navbar-scrolled .navbar-brand img {
            height: 40px;
        }
        
        .lang-switcher-nav {
            display: flex;
            gap: 5px;
            margin-left: 20px;
        }
        
        .rtl .lang-switcher-nav {
            margin-left: 0;
            margin-right: 20px;
        }
        
        .lang-switcher-nav .lang-btn {
            padding: 6px 12px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .lang-switcher-nav .lang-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .lang-switcher-nav .lang-btn.active {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .container-main {
            max-width: 900px;
            margin: 40px auto;
            padding-bottom: 40px;
        }
        
        .header-section {
            background: var(--gradient);
            color: white;
            border-radius: 20px 20px 0 0;
            text-align: center;
            padding: 50px 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,192C1248,192,1344,128,1392,96L1440,64L1440,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
        }
        
        .header-section h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .header-section p {
            font-size: 1.3rem;
            opacity: 0.95;
        }
        
        .hadith-section {
            background: #fff9e6;
            border-<?php echo $lang == 'ar' ? 'right' : 'left'; ?>: 5px solid var(--accent);
            padding: 25px;
            margin: 30px 0;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .hadith-text {
            font-size: 1.2rem;
            color: #8B4513;
            font-weight: 500;
            line-height: 1.8;
            margin-bottom: 10px;
        }
        
        .hadith-reference {
            color: #666;
            font-style: italic;
            font-size: 0.95rem;
        }
        
        .card {
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-radius: 0 0 20px 20px;
            overflow: hidden;
        }
        
        .card-body {
            padding: 40px;
            background: white;
        }
        
        .impact-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .impact-header h4 {
            color: var(--primary);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .impact-header p {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.7;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
        }
        
        .quick-amounts {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin: 15px 0;
        }
        
        .amount-btn {
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid #e1e8ed;
            background: white;
            color: var(--primary);
            cursor: pointer;
        }
        
        .amount-btn:hover {
            border-color: var(--primary-blue);
            background: rgba(52, 152, 219, 0.05);
            transform: translateY(-2px);
        }
        
        .amount-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-donate {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
            font-weight: 700;
            padding: 18px 30px;
            border-radius: 12px;
            border: none;
            font-size: 1.2rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
            width: 100%;
        }
        
        .btn-donate:hover {
            background: linear-gradient(135deg, var(--secondary-dark), #1e8449);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
            color: white;
        }
        
        .footer-note {
            text-align: center;
            color: #666;
            font-size: 1rem;
            margin-top: 30px;
            line-height: 1.8;
            padding: 25px;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow);
        }
        
        .footer-note p {
            margin-bottom: 8px;
        }
        
        .footer {
            background: var(--primary);
            color: white;
            padding: 60px 0 30px;
            margin-top: 80px;
        }
        
        .footer h5 {
            color: white;
            margin-bottom: 25px;
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-blue);
        }
        
        .rtl .footer h5::after {
            left: auto;
            right: 0;
        }
        
        .footer p, .footer a {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
        }
        
        .footer a {
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            margin-top: 50px;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-section h1 {
                font-size: 2rem;
            }
            
            .header-section p {
                font-size: 1.1rem;
            }
            
            .card-body {
                padding: 25px;
            }
            
            .quick-amounts {
                flex-direction: column;
            }
            
            .amount-btn {
                width: 100%;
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
                <li class="nav-item"><a class="nav-link" href="index.php?#about"><?php echo t('about'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="programs.php"><?php echo t('programs'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?#partners"><?php echo t('partners'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>

                <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>

                <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>

			   <li class="nav-item"><a class="nav-link" href="index.php?#testimonials"><?php echo t('testimonials'); ?></a></li>
			   
			   <li class="nav-item"><a class="nav-link" href="faq.php"><?php echo t('faq'); ?></a></li>
               
<li class="nav-item">
    <a class="nav-link donate-btn active" href="#">
        <i class="fas fa-heart"></i> <?php echo t('donate'); ?>
    </a>
</li>
            </ul>
                <div class="lang-switcher-nav">
                    <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ar" class="lang-btn <?php echo $lang == 'ar' ? 'active' : ''; ?>">ع</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container container-main">
        <div class="header-section">
            <div class="header-content">
                <h1><?php echo t('donate_header'); ?></h1>
                <p><?php echo t('donate_subheader'); ?></p>
            </div>
        </div>
        
        <div class="hadith-section">
            <div class="hadith-text">
                <i class="fas fa-quote-<?php echo $lang == 'ar' ? 'right' : 'left'; ?> me-2 text-muted"></i>
                <?php echo t('hadith_text'); ?>
            </div>
            <div class="hadith-reference text-muted"><?php echo t('hadith_ref'); ?></div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="impact-header">
                    <h4><?php echo t('make_difference'); ?></h4>
                    <p><?php echo t('donation_impact'); ?></p>
                </div>
                
                <form id="donationForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label"><?php echo t('name_label'); ?></label>
                            <input type="text" id="name" class="form-control" placeholder="<?php echo t('name_placeholder'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label"><?php echo t('email_label'); ?></label>
                            <input type="email" id="email" class="form-control" placeholder="<?php echo t('email_placeholder'); ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="purpose" class="form-label"><?php echo t('purpose_label'); ?></label>
                        <select id="purpose" class="form-select" required>
                            <option value="<?php echo t('purpose_1'); ?>"><?php echo t('purpose_1'); ?></option>
                            <option value="<?php echo t('purpose_2'); ?>"><?php echo t('purpose_2'); ?></option>
                            <option value="<?php echo t('purpose_3'); ?>"><?php echo t('purpose_3'); ?></option>
                            <option value="<?php echo t('purpose_4'); ?>"><?php echo t('purpose_4'); ?></option>
							<option value="<?php echo t('purpose_5'); ?>"><?php echo t('purpose_5'); ?></option>
							<option value="<?php echo t('purpose_6'); ?>"><?php echo t('purpose_6'); ?></option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><?php echo t('amount_label'); ?></label>
                        <div class="quick-amounts">
                            <button type="button" class="btn amount-btn" data-amount="50">$50</button>
                            <button type="button" class="btn amount-btn" data-amount="100">$100</button>
                            <button type="button" class="btn amount-btn" data-amount="300">$300</button>
                            <button type="button" class="btn amount-btn" data-amount="500">$500</button>
                            <button type="button" class="btn amount-btn" data-amount="other"><?php echo t('other_amount'); ?></button>
                        </div>
                        <input type="number" id="amount" class="form-control mt-3" min="1" max="10000" placeholder="<?php echo t('amount_placeholder'); ?>" style="display:none;">
                    </div>

                    <button type="submit" class="btn btn-donate">
                        <i class="fas fa-heart me-2"></i> <?php echo t('donate_button'); ?>
                    </button>
                </form>
            </div>
        </div>

        <div class="footer-note">
            <p><strong><?php echo t('footer_note_1'); ?></strong></p>
            <p><?php echo t('footer_note_2'); ?></p>
        </div>
    </div>

    <!-- Footer -->
  <?php include('footer.php'); ?>


    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const stripe = Stripe('<?php echo STRIPE_PUBLISHABLE_KEY; ?>');
        let selectedAmount = 0;

        // Amount button selection
        document.querySelectorAll('.amount-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                if (btn.dataset.amount === 'other') {
                    document.getElementById('amount').style.display = 'block';
                    document.getElementById('amount').value = '';
                    selectedAmount = 0;
                } else {
                    document.getElementById('amount').style.display = 'none';
                    selectedAmount = parseFloat(btn.dataset.amount);
                }
            });
        });

        // Form submission
        document.getElementById('donationForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value || 'Anonymous';
            const email = document.getElementById('email').value;
            const purpose = document.getElementById('purpose').value;
            let amount = selectedAmount || parseFloat(document.getElementById('amount').value);
            
            if (!amount || amount < 1) {
                alert('<?php echo $lang == 'ar' ? 'يرجى اختيار أو إدخال مبلغ صالح.' : 'Please select or enter a valid amount.'; ?>');
                return;
            }

            const response = await fetch('../portal/create_stripe_donation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ amount, name, email, purpose, type: 'donation' })
            });

            const result = await response.json();
            if (result.id) {
                stripe.redirectToCheckout({ sessionId: result.id });
            } else {
                alert('<?php echo $lang == 'ar' ? 'حدث خطأ أثناء إنشاء جلسة التبرع.' : 'An error occurred while creating the donation session.'; ?>');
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
