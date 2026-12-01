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

// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'privacy_policy' => 'Privacy Policy',
            'home' => 'Home',
            'about' => 'About Us',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'calendar' => 'Calendar',
            'alumni' => 'Alumni',
            'counseling' => 'Advising Committee',
            'testimonials' => 'Testimonials',
            'faq' => 'FAQ',
            'donate' => 'Donate',
            'back_to_home' => 'Back to Home',
            'last_updated' => 'Last Updated',
            'privacy_title' => 'Privacy Policy',
            'privacy_intro' => 'The Academy is committed to protecting the privacy of all users, including students, faculty members, and website visitors, and respects the confidentiality of personal information collected and used in accordance with applicable laws and recognized standards.',
            'info_collection_title' => 'Information Collection',
            'info_collection_text' => 'We collect basic information voluntarily provided by users, such as registration and contact details, solely for academic, administrative, and service-related purposes. Personal information is not used or shared with any external party except as required by law or as necessary to fulfill the educational and administrative objectives of the institution.',
            'data_security_title' => 'Data Security',
            'data_security_text' => 'The Academy implements appropriate technical and organizational measures to ensure the security of information and to protect it from unauthorized access, misuse, or disclosure. The Privacy Policy is reviewed and updated periodically to maintain compliance with best practices.',
            'acceptance_title' => 'Acceptance of Policy',
            'acceptance_text' => 'By using this website or any of the Academy\'s services, you acknowledge and agree to this Privacy Policy.',
            'contact_info_title' => 'Contact Information',
            'contact_info_text' => 'If you have any questions or concerns about our Privacy Policy, please contact us through our official channels.',
        ],
        'ar' => [
            'privacy_policy' => 'سياسة الخصوصية',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البرامج والمنح',
            'partners' => 'شركاؤنا',
            'calendar' => 'التقويم',
            'alumni' => 'الخريجين',
            'counseling' => 'الهيئة الاستشارية',
            'testimonials' => 'آراء الطلاب',
            'faq' => 'س&ج',
            'donate' => 'تبرع',
            'back_to_home' => 'العودة إلى الرئيسية',
            'last_updated' => 'آخر تحديث',
            'privacy_title' => 'سياسة الخصوصية',
            'privacy_intro' => 'تلتزم الأكاديمية بحماية خصوصية جميع المستخدمين، بما في ذلك الطلاب وأعضاء هيئة التدريس وزوار الموقع، وتحترم سرية المعلومات الشخصية التي يتم جمعها واستخدامها وفقًا للقوانين المعمول بها والمعايير المعترف بها.',
            'info_collection_title' => 'جمع المعلومات',
            'info_collection_text' => 'نقوم بجمع المعلومات الأساسية المقدمة طوعًا من المستخدمين، مثل تفاصيل التسجيل والاتصال، فقط للأغراض الأكاديمية والإدارية والخدمية. لا يتم استخدام المعلومات الشخصية أو مشاركتها مع أي طرف خارجي إلا كما يقتضيه القانون أو حسب الضرورة لتحقيق الأهداف التعليمية والإدارية للمؤسسة.',
            'data_security_title' => 'أمن البيانات',
            'data_security_text' => 'تطبق الأكاديمية التدابير التقنية والتنظيمية المناسبة لضمان أمن المعلومات وحمايتها من الوصول غير المصرح به أو سوء الاستخدام أو الإفشاء. يتم مراجعة وتحديث سياسة الخصوصية بشكل دوري للحفاظ على الامتثال لأفضل الممارسات.',
            'acceptance_title' => 'قبول السياسة',
            'acceptance_text' => 'باستخدام هذا الموقع أو أي من خدمات الأكاديمية، فإنك تقر وتوافق على سياسة الخصوصية هذه.',
            'contact_info_title' => 'معلومات الاتصال',
            'contact_info_text' => 'إذا كان لديك أي أسئلة أو استفسارات حول سياسة الخصوصية الخاصة بنا، يرجى الاتصال بنا من خلال قنواتنا الرسمية.',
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
    <title><?php echo t('privacy_policy'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />
    <style>
        .privacy-content {
            background: white;
            border-radius: 15px;
            padding: 50px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .privacy-section {
            margin-bottom: 40px;
        }

        .privacy-section:last-child {
            margin-bottom: 0;
        }

        .privacy-section h3 {
            color: var(--primary-dark);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--primary-blue);
            display: inline-block;
        }

        .privacy-section p {
            color: #555;
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .privacy-intro {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(44, 62, 80, 0.1) 100%);
            border-left: 5px solid var(--primary-blue);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 40px;
        }

        .rtl .privacy-intro {
            border-left: none;
            border-right: 5px solid var(--primary-blue);
        }

        .privacy-intro p {
            font-size: 1.1rem;
            color: var(--primary-dark);
            margin-bottom: 0;
            font-weight: 500;
        }

        .last-updated {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            padding: 20px 0;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: var(--gradient);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .icon-box i {
            font-size: 1.8rem;
            color: white;
        }

        @media (max-width: 768px) {
            .privacy-content {
                padding: 30px 20px;
            }

            .privacy-section h3 {
                font-size: 1.5rem;
            }

            .privacy-section p,
            .privacy-intro p {
                font-size: 1rem;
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
                    <h1><?php echo t('privacy_policy'); ?></h1>
                    <p><?php echo $lang == 'ar' ? 'التزامنا بحماية خصوصيتك' : 'Our commitment to protecting your privacy'; ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'right' : 'left'; ?> me-2"></i><?php echo t('back_to_home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Privacy Policy Content -->
    <section class="py-5">
        <div class="container">
            <div class="privacy-content <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                
                <!-- Introduction -->
                <div class="privacy-intro">
                    <div class="icon-box">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <p><?php echo t('privacy_intro'); ?></p>
                </div>

                <!-- Information Collection -->
                <div class="privacy-section">
                    <div class="icon-box">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3><?php echo t('info_collection_title'); ?></h3>
                    <p><?php echo t('info_collection_text'); ?></p>
                </div>

                <!-- Data Security -->
                <div class="privacy-section">
                    <div class="icon-box">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3><?php echo t('data_security_title'); ?></h3>
                    <p><?php echo t('data_security_text'); ?></p>
                </div>

                <!-- Acceptance -->
                <div class="privacy-section">
                    <div class="icon-box">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3><?php echo t('acceptance_title'); ?></h3>
                    <p><?php echo t('acceptance_text'); ?></p>
                </div>

                <!-- Contact Information -->
                <div class="privacy-section">
                    <div class="icon-box">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3><?php echo t('contact_info_title'); ?></h3>
                    <p><?php echo t('contact_info_text'); ?></p>
                </div>

                <!-- Last Updated -->
                <div class="last-updated">
                    <i class="fas fa-calendar-alt <?php echo $lang == 'ar' ? 'ms-2' : 'me-2'; ?>"></i>
                    <?php echo t('last_updated'); ?>: <?php echo date('F d, Y'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>