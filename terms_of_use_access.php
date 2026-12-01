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
            'terms_of_use' => 'Terms of Use',
            'accessibility_statement' => 'Accessibility Statement',
            'home' => 'Home',
            'about' => 'About Us',
            'programs' => 'Programs',
            'partners' => 'Partners',
            'calendar' => 'Calendar',
            'alumni' => 'Alumni',
            'counseling' => 'Advising Committee',
            'testimonials' => 'Testimonials',
            'faq' => 'FAQ',
            'donate' => 'Donate',
            'back_to_home' => 'Back to Home',
            'last_updated' => 'Last Updated',
            
            // Terms of Use
            'terms_title' => 'Terms of Use',
            'terms_subtitle' => 'Guidelines for using our website and services',
            'terms_intro' => 'Use of this website and all associated electronic services provided by the Academy is subject to the following terms and conditions. Continued use of the website constitutes full acceptance of these terms.',
            'content_use_title' => 'Content Usage',
            'content_use_text' => 'Website content is intended for educational, academic, and non-commercial personal use only. Reproduction, redistribution, or publication of any content without prior written permission from the Academy is prohibited unless otherwise stated.',
            'user_conduct_title' => 'User Conduct',
            'user_conduct_text' => 'Users agree not to use the website or its services for any purpose that violates applicable laws, regulations, or academic and ethical standards. The Academy reserves the right to take appropriate action in the event of any breach of these terms.',
            'modifications_title' => 'Modifications to Terms',
            'modifications_text' => 'The Academy reserves the right to modify or update these Terms of Use at any time. Continued use of the website following the posting of changes constitutes acceptance of those changes.',
            
            // Accessibility Statement
            'accessibility_title' => 'Accessibility Statement',
            'accessibility_subtitle' => 'Our commitment to inclusive digital access',
            'accessibility_intro' => 'The Academy affirms the right of all individuals to equitable access to education and information and is committed to providing an inclusive digital learning environment that accommodates individuals with disabilities.',
            'accessibility_standards_title' => 'Standards & Compliance',
            'accessibility_standards_text' => 'The Academy strives to enhance the accessibility of its website and digital services by adhering to recognized technical standards and by developing content that is compatible, where feasible, with assistive technologies.',
            'accessibility_support_title' => 'Support & Assistance',
            'accessibility_support_text' => 'If any user encounters difficulty accessing content or services, they are encouraged to contact the Academy for support. The Academy will make reasonable efforts to address accessibility challenges and ensure a fair and inclusive educational experience for all.',
        ],
        'ar' => [
            'terms_of_use' => 'شروط الاستخدام',
            'accessibility_statement' => 'بيان إمكانية الوصول',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'برامجنا',
            'partners' => 'شركاؤنا',
            'calendar' => 'التقويم',
            'alumni' => 'الخريجين',
            'counseling' => 'الهيئة الاستشارية',
            'testimonials' => 'آراء الطلاب',
            'faq' => 'س&ج',
            'donate' => 'تبرع',
            'back_to_home' => 'العودة إلى الرئيسية',
            'last_updated' => 'آخر تحديث',
            
            // Terms of Use
            'terms_title' => 'شروط الاستخدام',
            'terms_subtitle' => 'إرشادات استخدام موقعنا وخدماتنا',
            'terms_intro' => 'يخضع استخدام هذا الموقع وجميع الخدمات الإلكترونية المرتبطة التي تقدمها الأكاديمية للشروط والأحكام التالية. يشكل الاستمرار في استخدام الموقع قبولاً كاملاً لهذه الشروط.',
            'content_use_title' => 'استخدام المحتوى',
            'content_use_text' => 'محتوى الموقع مخصص للاستخدام التعليمي والأكاديمي والشخصي غير التجاري فقط. يُحظر إعادة إنتاج المحتوى أو إعادة توزيعه أو نشره دون إذن كتابي مسبق من الأكاديمية ما لم يُذكر خلاف ذلك.',
            'user_conduct_title' => 'سلوك المستخدم',
            'user_conduct_text' => 'يوافق المستخدمون على عدم استخدام الموقع أو خدماته لأي غرض ينتهك القوانين أو اللوائح المعمول بها أو المعايير الأكاديمية والأخلاقية. تحتفظ الأكاديمية بالحق في اتخاذ الإجراءات المناسبة في حالة حدوث أي انتهاك لهذه الشروط.',
            'modifications_title' => 'تعديلات الشروط',
            'modifications_text' => 'تحتفظ الأكاديمية بالحق في تعديل أو تحديث شروط الاستخدام هذه في أي وقت. يشكل الاستمرار في استخدام الموقع بعد نشر التغييرات قبولاً لتلك التغييرات.',
            
            // Accessibility Statement
            'accessibility_title' => 'بيان إمكانية الوصول',
            'accessibility_subtitle' => 'التزامنا بالوصول الرقمي الشامل',
            'accessibility_intro' => 'تؤكد الأكاديمية على حق جميع الأفراد في الوصول العادل إلى التعليم والمعلومات وهي ملتزمة بتوفير بيئة تعليمية رقمية شاملة تلبي احتياجات الأفراد ذوي الإعاقة.',
            'accessibility_standards_title' => 'المعايير والامتثال',
            'accessibility_standards_text' => 'تسعى الأكاديمية جاهدة لتعزيز إمكانية الوصول إلى موقعها الإلكتروني والخدمات الرقمية من خلال الالتزام بالمعايير التقنية المعترف بها وتطوير محتوى متوافق، حيثما أمكن، مع التقنيات المساعدة.',
            'accessibility_support_title' => 'الدعم والمساعدة',
            'accessibility_support_text' => 'إذا واجه أي مستخدم صعوبة في الوصول إلى المحتوى أو الخدمات، فإننا نشجعه على الاتصال بالأكاديمية للحصول على الدعم. ستبذل الأكاديمية جهوداً معقولة لمعالجة تحديات إمكانية الوصول وضمان تجربة تعليمية عادلة وشاملة للجميع.',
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
    <title><?php echo t('terms_of_use'); ?> & <?php echo t('accessibility_statement'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />
    <style>
        .policy-content {
            background: white;
            border-radius: 15px;
            padding: 50px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .policy-section {
            margin-bottom: 40px;
        }

        .policy-section:last-child {
            margin-bottom: 0;
        }

        .policy-section h3 {
            color: var(--primary-dark);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--primary-blue);
            display: inline-block;
        }

        .policy-section p {
            color: #555;
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .policy-intro {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(44, 62, 80, 0.1) 100%);
            border-left: 5px solid var(--primary-blue);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 40px;
        }

        .rtl .policy-intro {
            border-left: none;
            border-right: 5px solid var(--primary-blue);
        }

        .policy-intro p {
            font-size: 1.1rem;
            color: var(--primary-dark);
            margin-bottom: 0;
            font-weight: 500;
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

        .section-divider {
            margin: 60px 0;
            border: 0;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--primary-blue), transparent);
        }

        .major-section-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 30px;
            background: var(--gradient);
            border-radius: 15px;
            color: white;
        }

        .major-section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
        }

        .major-section-header p {
            font-size: 1.1rem;
            margin-bottom: 0;
            opacity: 0.9;
            color: white;
        }

        .last-updated {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            padding: 20px 0;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .policy-content {
                padding: 30px 20px;
            }

            .policy-section h3 {
                font-size: 1.5rem;
            }

            .policy-section p,
            .policy-intro p {
                font-size: 1rem;
            }

            .major-section-header h2 {
                font-size: 2rem;
            }

            .major-section-header p {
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
                    <h1><?php echo t('terms_of_use'); ?> & <?php echo t('accessibility_statement'); ?></h1>
                    <p><?php echo $lang == 'ar' ? 'الشروط والأحكام وإمكانية الوصول' : 'Terms, Conditions & Digital Accessibility'; ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'right' : 'left'; ?> me-2"></i><?php echo t('back_to_home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Terms & Accessibility Content -->
    <section class="py-5">
        <div class="container">
            <!-- TERMS OF USE SECTION -->
            <div class="policy-content <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <div class="major-section-header">
                    <h2><?php echo t('terms_title'); ?></h2>
                    <p><?php echo t('terms_subtitle'); ?></p>
                </div>

                <!-- Introduction -->
                <div class="policy-intro">
                    <div class="icon-box">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <p><?php echo t('terms_intro'); ?></p>
                </div>

                <!-- Content Usage -->
                <div class="policy-section">
                    <div class="icon-box">
                        <i class="fas fa-copyright"></i>
                    </div>
                    <h3><?php echo t('content_use_title'); ?></h3>
                    <p><?php echo t('content_use_text'); ?></p>
                </div>

                <!-- User Conduct -->
                <div class="policy-section">
                    <div class="icon-box">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3><?php echo t('user_conduct_title'); ?></h3>
                    <p><?php echo t('user_conduct_text'); ?></p>
                </div>

                <!-- Modifications -->
                <div class="policy-section">
                    <div class="icon-box">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3><?php echo t('modifications_title'); ?></h3>
                    <p><?php echo t('modifications_text'); ?></p>
                </div>

                <!-- Last Updated -->
                <div class="last-updated">
                    <i class="fas fa-calendar-alt <?php echo $lang == 'ar' ? 'ms-2' : 'me-2'; ?>"></i>
                    <?php echo t('last_updated'); ?>: <?php echo date('F d, Y'); ?>
                </div>
            </div>

            <!-- Section Divider -->
            <hr class="section-divider">

            <!-- ACCESSIBILITY STATEMENT SECTION -->
            <div class="policy-content <?php echo $lang == 'ar' ? 'text-end' : 'text-start'; ?>">
                <div class="major-section-header">
                    <h2><?php echo t('accessibility_title'); ?></h2>
                    <p><?php echo t('accessibility_subtitle'); ?></p>
                </div>

                <!-- Introduction -->
                <div class="policy-intro">
                    <div class="icon-box">
                        <i class="fas fa-universal-access"></i>
                    </div>
                    <p><?php echo t('accessibility_intro'); ?></p>
                </div>

                <!-- Standards & Compliance -->
                <div class="policy-section">
                    <div class="icon-box">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h3><?php echo t('accessibility_standards_title'); ?></h3>
                    <p><?php echo t('accessibility_standards_text'); ?></p>
                </div>

                <!-- Support & Assistance -->
                <div class="policy-section">
                    <div class="icon-box">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3><?php echo t('accessibility_support_title'); ?></h3>
                    <p><?php echo t('accessibility_support_text'); ?></p>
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