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
    error_log("Database connection failed: " . $e->getMessage());
    $programs = [];
}
function getCurrentAcademicYear() {
    $currentMonth = (int) date('n');
    $currentYear = (int) date('Y');

    // إذا كنا في سبتمبر أو بعده، العام الدراسي يبدأ هذا العام
    // إذا كنا قبل سبتمبر، العام الدراسي بدأ العام الماضي
    if ($currentMonth >= 9) {
        $startYear = $currentYear;
        $endYear = $currentYear + 1;
    } else {
        $startYear = $currentYear - 1;
        $endYear = $currentYear;
    }

    return "العام الدراسي {$startYear}-{$endYear}";
}
// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'programs' => 'Scholarships',
            'academic_programs' => 'Academic Programs & Scholarships',
            'our_programs' => 'Academic Programs',
            'program_name' => 'Program Name',
            'program_description' => 'Program Description',
            'duration' => 'Duration',
            'semester' => 'Semester',
            'semesters' => 'Semesters',
            'tuition_fee' => 'Tuition Fee',
            'tuition_fee_per_semester' => 'Tuition Fee Per Semester',
            'initial_registration_fee' => 'Initial Registration Fee',
            'semester_fee' => 'Semester Fee',
            'document_fee' => 'Document Fee',
            'additional_fees' => 'Additional Fees',
            'study_plan' => 'Study Plan',
            'apply_now' => 'Apply Now',
            'contact_admissions' => 'Contact Admissions',
            'academic_year' => 'Academic Year 2024-2025',
            'donate' => 'Donate',
            'faq' => 'FAQ',
            'counseling' => 'Advising Committee',
            'home' => 'Home',
            'about' => 'About Us',
            'partners' => 'Partners',
            'testimonials' => 'Testimonials',
            'alumni' => 'Alumni',
            'quick_links' => 'Quick Links',
            'contact' => 'Contact Us',
            'calendar' => 'Calendar',
            'back_to_school' => 'Back to Home',
            'view_program_details' => 'View Program Details',
            'view_scholarship_details' => 'Eligibility Requirements',
            'admission_requirements' => 'Admission Requirements',
            'program_highlights' => 'Program Highlights',
            'per_semester' => 'Per Semester',
            'total_program' => 'Total Program',
            'scholarship_tuition_support' => 'Scholarship & Tuition Support Program',
            'scholarship_intro' => 'As part of our commitment as a nonprofit educational organization, we are dedicated to expanding access to quality education and empowering learners through meaningful financial support.',
'scholarship_quran' => 'A full scholarship (100% discount) is granted to students who have completed memorizing the Holy Qur’an, in recognition of their academic and spiritual achievement. Eligible students may apply this scholarship during registration using the coupon code: M-QURAN. This offer is restricted to the first 10 registered students only.',
'scholarship_women' => 'This scholarship is dedicated to female students in support of women’s empowerment and increased participation in higher education. It can be accessed using the coupon code: WOMEN65. This offer is limited to the first 5 registered students only.',            'scholarship_mission' => 'These scholarships are part of our mission to remove financial barriers, recognize merit, and promote inclusive education. All support is offered in alignment with our nonprofit values and subject to eligibility verification.',
            'scholarship_gpa' => 'A 50% tuition scholarship for students with outstanding academic achievement (cumulative GPA of 3.5 or higher). Eligible students may apply it during registration using the coupon code: MAST50.', 'scholarship_vision' => 'Together, we invest in knowledge, equity, and the future of our communities.',
            'scholarship_discount' => 'Scholarship Discount',
            'scholarship_voucher' => 'Voucher Code',
            'scholarship_details' => 'Scholarship Details',
            'scholarship_detail_content' => 'This scholarship provides 100% tuition coverage for students who have successfully memorized the Holy Quran in its entirety.',
            'eligibility_requirements' => 'Eligibility Requirements',
            'complete_quran_memorization' => 'Complete memorization of the Holy Quran',
            'verification_by_authority' => 'Verification of memorization by qualified religious authority',
            'submit_documentation' => 'Submission of required documentation',
            'how_to_apply' => 'How to Apply',
            'use_voucher_code' => 'Use the voucher code M-QURAN during the registration process to automatically apply this scholarship.',
            'gpa_scholarship_detail' => 'This scholarship provides 50% tuition discount for students with outstanding academic achievement.',
            'gpa_requirement' => 'Cumulative GPA of 3.5 or higher',
            'academic_transcripts' => 'Academic transcripts',
            'proof_performance' => 'Proof of previous academic performance',
            'use_gpa_voucher' => 'Use the voucher code MAST50 during the registration process to automatically apply this scholarship.',
            'women_scholarship_detail' => 'This scholarship provides 65% tuition discount to support women\'s education and empowerment.',
            'female_status' => 'Female student status',
            'registration_program' => 'Registration in any academic program',
            'commitment_excellence' => 'Commitment to academic excellence 3.5 or above',
            'use_women_voucher' => 'Use the voucher code WOMEN65 during the registration process to automatically apply this scholarship.',
            // Tab translations
            'tab_scholarships' => 'Scholarships',
            'tab_programs' => 'Programs',
            'tab_courses' => 'Courses',
            'tab_social_scholarships' => 'Social Scholarships',
            'social_scholarship_intro_title' => 'Social Scholarship Application Introduction',
            'full_name' => 'Full Name',
            'email_address' => 'Email Address',
            'whatsapp_number' => 'WhatsApp Number',
            'confirm_info_accurate' => 'I confirm that the information I provide is true and accurate.',
            'continue_to_questions' => 'Continue to Questions',
            'check_my_result' => 'Check My Application Status',
            // Course translations
            'course_catalog' => 'Course Catalog',
            'course_code' => 'Course Code',
            'course_title' => 'Course Title',
            'credit_hours' => 'Credit Hours',
            'prerequisites' => 'Prerequisites',
            'course_description' => 'Course Description',
            'course_materials' => 'Course Materials',
            'supported_materials' => 'Supported Materials',
            'department' => 'Department',
            'no_prerequisites' => 'None',
            'view_course_details' => 'View Details',
            'hours' => 'Hours',
            'semester' => 'Semester',
            'course_nature' => 'Course Nature',
            'shared_course' => 'Shared Course',
            'semester_1' => 'First Semester',
            'semester_2' => 'Second Semester',
            'semester_3' => 'Third Semester',
            'semester_4' => 'Fourth Semester'
        ],
        'ar' => [
            'back_to_school' => 'العودة إلى الرئيسية',
            'calendar' => 'التقويم',
            'programs' => 'البرامج والمنح',
            'academic_programs' => 'البرامج الأكاديمية والمنح',
            'our_programs' => 'البرامج الدراسية',
            'program_name' => 'اسم البرنامج',
            'program_description' => 'وصف البرنامج',
            'duration' => 'المدة',
            'semester' => 'فصل دراسي',
            'semesters' => 'فصول دراسية',
            'tuition_fee' => 'الرسوم الدراسية',
            'tuition_fee_per_semester' => 'الرسوم الدراسية لكل فصل',
            'initial_registration_fee' => 'رسوم التسجيل الأولي',
            'semester_fee' => 'رسوم الفصل الدراسي',
            'document_fee' => 'رسوم الوثائق',
            'additional_fees' => 'رسوم إضافية',
            'study_plan' => 'خطة الدراسة',
            'apply_now' => 'تقدم الآن',
            'contact_admissions' => 'اتصل بمكتب القبول',
            'academic_year' => getCurrentAcademicYear(),
            'donate' => 'تبرع',
            'faq' => 'س&ج',
            'counseling' => 'الهيئة الاستشارية',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'partners' => 'شركاؤنا',
            'testimonials' => 'آراء الطلاب',
            'alumni' => 'الخريجين',
            'quick_links' => 'روابط سريعة',
            'contact' => 'اتصل بنا',
            'view_program_details' => 'عرض تفاصيل البرنامج',
            'view_scholarship_details' => 'شروط الالتحاق',
            'admission_requirements' => 'شروط الالتحاق',
            'program_highlights' => 'مميزات البرنامج',
            'per_semester' => 'لكل فصل',
            'total_program' => 'إجمالي البرنامج',
            'scholarship_tuition_support' => 'برنامج المنح والدعم الدراسي',
            'scholarship_intro' => 'انطلاقًا من رسالتنا كمؤسسة تعليمية غير ربحية، نلتزم بتوسيع فرص الوصول إلى التعليم ودعم التميّز الأكاديمي وتمكين الطلبة من مواصلة مسيرتهم التعليمية دون عوائق مالية.',
'scholarship_quran' => 'منحة دراسية كاملة (خصم 100%) تُقدَّم للطلبة الذين أتمّوا حفظ القرآن الكريم كاملًا، تقديرًا لإنجازهم العلمي والديني. يمكن للطلبة المؤهلين الاستفادة من هذه المنحة عند التسجيل باستخدام رمز القسيمة: M-QURAN. ويُطبق هذا العرض على أول 5 طلاب مسجلين فقط.',
'scholarship_women' => 'تُخصَّص هذه المنحة للطالبات دعمًا لتمكين المرأة وتعزيز مشاركتها في التعليم العالي. يمكن الاستفادة منها باستخدام رمز القسيمة: WOMEN65. ويُقتصر هذا العرض على أول 5 طالبات مسجلات فقط.',            'scholarship_mission' => 'تأتي هذه المنح ضمن رسالتنا لإزالة العوائق المالية، وتقدير التميّز، وتعزيز التعليم الشامل. ويُقدَّم جميع الدعم وفقًا لقيمنا كمؤسسة غير ربحية، ويخضع للتحقق من الأهلية.', 'scholarship_gpa' => 'منحة بخصم 50% من الرسوم الدراسية للطلبة المتميزين أكاديميًا (معدل تراكمي 3.5 أو أعلى). يمكن للطلبة المؤهلين الاستفادة منها عند التسجيل باستخدام رمز القسيمة: MAST50.', 'scholarship_vision' => 'معًا نعمل على بناء مستقبل قائم على المعرفة، والتمكين، وخدمة المجتمع.',
            'scholarship_discount' => 'خصم المنحة',
            'scholarship_voucher' => 'رمز القسيمة',
            'scholarship_details' => 'تفاصيل المنحة',
            'scholarship_detail_content' => 'تقدم هذه المنحة تغطية كاملة للرسوم الدراسية للطلبة الذين أتمّوا حفظ القرآن الكريم كاملًا.',
            'eligibility_requirements' => 'شروط الأهلية',
            'complete_quran_memorization' => 'إكمال حفظ القرآن الكريم كاملًا',
            'verification_by_authority' => 'التحقق من الحفظ بواسطة سلطة دينية مؤهلة',
            'submit_documentation' => 'تقديم الوثائق المطلوبة',
            'how_to_apply' => 'كيفية التقديم',
            'use_voucher_code' => 'استخدم رمز القسيمة M-QURAN أثناء عملية التسجيل لتطبيق هذه المنحة تلقائيًا.',
            'gpa_scholarship_detail' => 'تقدم هذه المنحة خصمًا بنسبة 50% للرسوم الدراسية للطلبة الذين يحملون إنجازات أكاديمية ممتازة.',
            'gpa_requirement' => 'معدل تراكمي 3.5 أو أعلى',
            'academic_transcripts' => 'السجلات الأكاديمية',
            'proof_performance' => 'إثبات الأداء الأكاديمي السابق',
            'use_gpa_voucher' => 'استخدم رمز القسيمة MAST50 أثناء عملية التسجيل لتطبيق هذه المنحة تلقائيًا.',
            'women_scholarship_detail' => 'تقدم هذه المنحة خصمًا بنسبة 65% للرسوم الدراسية لدعم تعليم المرأة وتمكينها.',
            'female_status' => 'أن تكون المتقدمة امرأة طموحة',
            'registration_program' => 'التسجيل في أي برنامج أكاديمي',
            'commitment_excellence' => 'الالتزام بالتميز الأكاديمي بما لايقل معدلها عن جيد جداً 3.5 نقظة من اصل 4',
            'use_women_voucher' => 'استخدم رمز القسيمة WOMEN65 أثناء عملية التسجيل لتطبيق هذه المنحة تلقائيًا.',
            // Tab translations
            'tab_scholarships' => 'المنح الدراسية',
            'tab_programs' => 'البرامج',
            'tab_courses' => 'المقررات',
            'tab_social_scholarships' => 'المنح الاجتماعية',
            'social_scholarship_intro_title' => ' طلب المنحة الاجتماعية',
            'full_name' => 'الاسم الكامل',
            'email_address' => 'البريد الإلكتروني',
            'whatsapp_number' => 'رقم الواتساب',
            'confirm_info_accurate' => 'أقر بأن المعلومات التي سأقدمها صحيحة ودقيقة.',
            'continue_to_questions' => 'المتابعة إلى الأسئلة',
            'check_my_result' => 'الاستعلام عن حالة طلبي',
            // Course translations
            'course_catalog' => 'دليل المقررات',
            'course_code' => 'رمز المقرر',
            'course_title' => 'عنوان المقرر',
            'credit_hours' => 'الساعات المعتمدة',
            'prerequisites' => 'المتطلبات السابقة',
            'course_description' => 'وصف المقرر',
            'course_materials' => 'مواد المقرر',
            'supported_materials' => 'المواد المساندة',
            'department' => 'القسم',
            'no_prerequisites' => 'لا يوجد',
            'view_course_details' => 'عرض التفاصيل',
            'hours' => 'ساعات',
            'semester' => 'الفصل الدراسي',
            'course_nature' => 'طبيعة المقرر',
            'shared_course' => 'مقرر مشترك',

            'semester_1' => 'الفصل الدراسي الأول',
            'semester_2' => 'الفصل الدراسي الثاني',
            'semester_3' => 'الفصل الدراسي الثالث',
            'semester_4' => 'الفصل الدراسي الرابع'
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}
// Renders the social-scholarship intro text saved from the admin panel.
// Rows saved through the admin's rich-text toolbar (bold/italic/underline)
// are already-sanitized HTML wrapped in a data-ssfmt="1" marker span; rows
// saved before that feature existed are plain text with literal \n line
// breaks and need escaping + nl2br. See admin_social_scholarships.php for
// the matching ssSanitizeIntroHtml()/ssIntroIsRichFormat() logic.
function ssPrepareIntroHtml($text) {
    if (strpos((string) $text, 'data-ssfmt') !== false) {
        return $text;
    }
    return nl2br(htmlspecialchars((string) $text));
}
// Helper function to get semester name
function getSemesterName($semesterNo, $lang) {
    $semesters = [
        'en' => [
            1 => 'First Semester',
            2 => 'Second Semester',
            3 => 'Third Semester',
            4 => 'Fourth Semester'
        ],
        'ar' => [
            1 => 'الفصل الدراسي الأول',
            2 => 'الفصل الدراسي الثاني',
            3 => 'الفصل الدراسي الثالث',
            4 => 'الفصل الدراسي الرابع'
        ]
    ];
    return $semesters[$lang][$semesterNo] ?? '';
}
// Fetch programs data from programs table
$programs = [];
if ($pdo) {
    try {
        $programs_stmt = $pdo->query("SELECT * FROM programs ORDER BY display_order ASC");
        $programs = $programs_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        $programs = [];
    }
}
// Fetch admission requirements
$admissions = [];
if ($pdo) {
    try {
        $admissions_stmt = $pdo->query("SELECT * FROM admissions ORDER BY display_order ASC");
        $admissions = $admissions_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Admissions query failed: " . $e->getMessage());
        $admissions = [];
    }
}
// Fetch courses data
$courses = [];
if ($pdo) {
    try {
        $courses_stmt = $pdo->query("SELECT * FROM courses ORDER BY display_order ASC");
        $courses = $courses_stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Courses query failed: " . $e->getMessage());
        $courses = [];
    }
}
// Fetch social scholarship settings (editable intro text)
$defaultIntroAr = "نؤمن بأن المنحة الاجتماعية وُجدت لمساندة الطلاب الذين يواجهون ظروفًا مالية أو اجتماعية تجعل مواصلة تعليمهم أكثر صعوبة. ولذلك، فإن تقديم طلب المنحة هو مسؤولية تقوم على الأمانة والصدق والنزاهة قبل أن يكون مجرد طلب للحصول على دعم مالي.\n\nنرجو من جميع المتقدمين تعبئة هذا الطلب بعناية، وتقديم معلومات صحيحة ودقيقة تعكس ظروفهم الاجتماعية والمالية الحقيقية. إن تقديم معلومات غير صحيحة، أو إخفاء معلومات جوهرية، أو المبالغة في الظروف بهدف الحصول على المنحة، يتعارض مع مبادئ النزاهة والعدالة التي تقوم عليها هذه المبادرة.\n\nإن صدقك في الإجابة لا يحافظ فقط على حقك، بل يحافظ أيضًا على حق طالب آخر قد يكون في حاجة أكبر إلى هذه المنحة. لذلك، نثق بأن جميع المتقدمين سيتعاملون مع هذا الطلب بمسؤولية، وأن تكون إجاباتهم مبنية على الصدق والأمانة.\n\nالمنحة أمانة، والاستحقاق مسؤولية، والصدق أساس العدالة.\n\nنشكركم على التزامكم بالأمانة والنزاهة، ونتمنى لكم التوفيق والنجاح في مسيرتكم التعليمية.";
$defaultIntroEn = "We believe the Social Scholarship exists to support students facing financial or social circumstances that make continuing their education more difficult. Submitting a scholarship application is therefore a responsibility built on honesty, truthfulness, and integrity before it is a request for financial support.\n\nWe kindly ask all applicants to complete this application carefully, providing accurate and truthful information that reflects their real social and financial circumstances. Providing false information, hiding essential facts, or exaggerating circumstances to obtain the scholarship conflicts with the principles of integrity and fairness on which this initiative is based.\n\nYour honesty in answering not only protects your own right, but also protects the right of another student who may be in greater need of this scholarship. We trust that all applicants will treat this application responsibly and that their answers will be based on honesty and integrity.\n\nThe scholarship is a trust, eligibility is a responsibility, and honesty is the foundation of fairness.\n\nThank you for your commitment to honesty and integrity, and we wish you success in your educational journey.";
$socialIntroAr = $defaultIntroAr;
$socialIntroEn = $defaultIntroEn;
$ssDebug = [
    'resolved_path' => null,
    'realpath' => null,
    'file_exists' => null,
    'connected' => false,
    'row_found' => false,
    'error' => null,
];
// The Social Scholarship tables live in /var/www/html/portal/database/student_portal.db —
// the same database the admin panel (portal/include/config.php -> DB_PATH) uses.
// programs.php lives under /var/www/html/site, a different top-level folder,
// so this must be an absolute path rather than one relative to this file.
$social_db_file = '/var/www/html/portal/database/student_portal.db';
$ssDebug['resolved_path'] = $social_db_file;
$ssDebug['file_exists'] = file_exists($social_db_file);
$ssDebug['realpath'] = realpath($social_db_file) ?: '(does not resolve)';
try {
    $socialPdo = new PDO('sqlite:' . $social_db_file);
    $socialPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $ssDebug['connected'] = true;
    $settings_stmt = $socialPdo->query("SELECT intro_ar, intro_en FROM social_scholarship_settings WHERE id = 1");
    $settingsRow = $settings_stmt->fetch(PDO::FETCH_ASSOC);
    if ($settingsRow) {
        $ssDebug['row_found'] = true;
        if (!empty($settingsRow['intro_ar'])) { $socialIntroAr = $settingsRow['intro_ar']; }
        if (!empty($settingsRow['intro_en'])) { $socialIntroEn = $settingsRow['intro_en']; }
    }
} catch (PDOException $e) {
    $ssDebug['error'] = $e->getMessage();
    error_log("Social scholarship settings query failed: " . $e->getMessage());
}
$socialIntroText = $lang == 'ar' ? $socialIntroAr : $socialIntroEn;
// Get active tab from URL parameter
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'scholarships';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('academic_programs'); ?> - Michigan Academy of Science & Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if ($lang == 'ar'): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/css/style.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="includes/css/programs_style.css" />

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
                <li class="nav-item"><a class="nav-link active" href="programs.php"><?php echo t('programs'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?#partners"><?php echo t('partners'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>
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
                    <h1><?php echo t('academic_programs'); ?></h1>
                    <p><?php echo t('academic_year'); ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'right' : 'left'; ?> me-2"></i><?php echo t('back_to_school'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Content with Tabs -->
    <section class="programs-section py-5">
        <div class="container">
            <!-- Tab Navigation -->
            <div class="programs-tabs">
                <ul class="nav nav-tabs" id="programsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo $activeTab == 'scholarships' ? 'active' : ''; ?>"
                                id="scholarships-tab" data-bs-toggle="tab" data-bs-target="#scholarships"
                                type="button" role="tab" aria-controls="scholarships"
                                aria-selected="<?php echo $activeTab == 'scholarships' ? 'true' : 'false'; ?>">
                            <i class="fas fa-award"></i>
                            <span><?php echo t('tab_scholarships'); ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo $activeTab == 'programs' ? 'active' : ''; ?>"
                                id="programs-tab" data-bs-toggle="tab" data-bs-target="#programs"
                                type="button" role="tab" aria-controls="programs"
                                aria-selected="<?php echo $activeTab == 'programs' ? 'true' : 'false'; ?>">
                            <i class="fas fa-graduation-cap"></i>
                            <span><?php echo t('tab_programs'); ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo $activeTab == 'courses' ? 'active' : ''; ?>"
                                id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses"
                                type="button" role="tab" aria-controls="courses"
                                aria-selected="<?php echo $activeTab == 'courses' ? 'true' : 'false'; ?>">
                            <i class="fas fa-book"></i>
                            <span><?php echo t('tab_courses'); ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo $activeTab == 'social-scholarships' ? 'active' : ''; ?>"
                                id="social-scholarships-tab" data-bs-toggle="tab" data-bs-target="#social-scholarships"
                                type="button" role="tab" aria-controls="social-scholarships"
                                aria-selected="<?php echo $activeTab == 'social-scholarships' ? 'true' : 'false'; ?>">
                            <i class="fas fa-hands-helping"></i>
                            <span><?php echo t('tab_social_scholarships'); ?></span>
                        </button>
                    </li>
					<li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo $activeTab == 'forms' ? 'active' : ''; ?>"
                                id="forms-tab" data-bs-toggle="tab" data-bs-target="#forms"
                                type="button" role="tab" aria-controls="forms"
                                aria-selected="<?php echo $activeTab == 'forms' ? 'true' : 'false'; ?>">
                            <i class="fas fa-file-download"></i>
                            <span><?php echo $lang == 'ar' ? 'النماذج' : 'Forms'; ?></span>
                        </button>
                    </li>
					
                </ul>
            </div>
            <!-- Tab Content -->
            <div class="tab-content" id="programsTabContent">

                <!-- Scholarships Tab -->
                <div class="tab-pane fade <?php echo $activeTab == 'scholarships' ? 'show active' : ''; ?>"
                     id="scholarships" role="tabpanel" aria-labelledby="scholarships-tab">

                    <h2 class="section-title"><?php echo t('scholarship_tuition_support'); ?></h2>

                    <!-- Quran Scholarship -->
                    <div class="program-card-compact" data-aos="fade-up">
                        <div class="program-card-row">
                            <div class="program-image-container">
                                <div class="program-image-placeholder">
                                    <i class="fas fa-quran"></i>
                                </div>
                            </div>

                            <div class="program-content-compact">
                                <div class="program-header-compact">
                                    <h3 class="program-title-compact">
                                        <?php echo $lang == 'ar' ? 'منحة حفظة القرآن الكريم' : 'Holy Quran Memorization Scholarship'; ?>
                                    </h3>
                                    <p class="program-description-compact">
                                        <?php echo t('scholarship_quran'); ?>
                                    </p>
                                </div>
                                <div class="program-details-grid">
                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_discount'); ?></div>
                                        <div class="detail-value">100%</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'خصم' : 'Discount'; ?></div>
                                    </div>

                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_voucher'); ?></div>
                                        <div class="detail-value">M-QURAN</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'الرمز' : 'Code'; ?></div>
                                    </div>

                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_details'); ?></div>
                                        <div class="detail-value"><?php echo $lang == 'ar' ? 'مجاني بالكامل' : 'Full Tuition'; ?></div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'مجاني' : 'Free'; ?></div>
                                    </div>
                                </div>
                                <div class="program-actions">
                                    <button class="btn-apply" onclick="applyScholarship('M-QURAN')">
                                        <i class="fas fa-paper-plane"></i>
                                        <span><?php echo t('apply_now'); ?></span>
                                    </button>
                                    <button class="btn-details" data-bs-toggle="modal" data-bs-target="#scholarship-quran">
                                        <i class="fas fa-info-circle"></i>
                                        <span><?php echo t('view_scholarship_details'); ?></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Women Scholarship -->
                    <div class="program-card-compact" data-aos="fade-up">
                        <div class="program-card-row">
                            <div class="program-image-container">
                                <div class="program-image-placeholder">
                                    <i class="fas fa-female"></i>
                                </div>
                            </div>

                            <div class="program-content-compact">
                                <div class="program-header-compact">
                                    <h3 class="program-title-compact">
                                        <?php echo $lang == 'ar' ? 'منحة تمكين المرأة' : 'Women Empowerment Scholarship'; ?>
                                    </h3>
                                    <p class="program-description-compact">
                                        <?php echo t('scholarship_women'); ?>
                                    </p>
                                </div>
                                <div class="program-details-grid">
                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_discount'); ?></div>
                                        <div class="detail-value">65%</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'خصم' : 'Discount'; ?></div>
                                    </div>

                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_voucher'); ?></div>
                                        <div class="detail-value">WOMEN65</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'الرمز' : 'Code'; ?></div>
                                    </div>

                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_details'); ?></div>
                                        <div class="detail-value"><?php echo $lang == 'ar' ? 'طالبات' : 'Women Students'; ?></div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'مؤهلات' : 'Eligible'; ?></div>
                                    </div>
                                </div>
                                <div class="program-actions">
                                    <button class="btn-apply" onclick="applyScholarship('WOMEN65')">
                                        <i class="fas fa-paper-plane"></i>
                                        <span><?php echo t('apply_now'); ?></span>
                                    </button>
                                    <button class="btn-details" data-bs-toggle="modal" data-bs-target="#scholarship-women">
                                        <i class="fas fa-info-circle"></i>
                                        <span><?php echo t('view_scholarship_details'); ?></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- GPA Scholarship -->
                    <div class="program-card-compact" data-aos="fade-up">
                        <div class="program-card-row">
                            <div class="program-image-container">
                                <div class="program-image-placeholder">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                            </div>

                            <div class="program-content-compact">
                                <div class="program-header-compact">
                                    <h3 class="program-title-compact">
                                        <?php echo $lang == 'ar' ? 'منحة التميز الأكاديمي' : 'Academic Excellence Scholarship'; ?>
                                    </h3>
                                    <p class="program-description-compact">
                                        <?php echo t('scholarship_gpa'); ?>
                                    </p>
                                </div>
                                <div class="program-details-grid">
                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_discount'); ?></div>
                                        <div class="detail-value">50%</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'خصم' : 'Discount'; ?></div>
                                    </div>

                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_voucher'); ?></div>
                                        <div class="detail-value">MAST50</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'الرمز' : 'Code'; ?></div>
                                    </div>

                                    <div class="detail-item-compact">
                                        <div class="detail-label"><?php echo t('scholarship_details'); ?></div>
                                        <div class="detail-value">GPA 3.5+</div>
                                        <div class="detail-value-small"><?php echo $lang == 'ar' ? 'معدل تراكمي' : 'Required'; ?></div>
                                    </div>
                                </div>
                                <div class="program-actions">
                                    <button class="btn-apply" onclick="applyScholarship('MAST50')">
                                        <i class="fas fa-paper-plane"></i>
                                        <span><?php echo t('apply_now'); ?></span>
                                    </button>
                                    <button class="btn-details" data-bs-toggle="modal" data-bs-target="#scholarship-gpa">
                                        <i class="fas fa-info-circle"></i>
                                        <span><?php echo t('view_scholarship_details'); ?></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Mission & Vision -->
                    <div class="text-center mt-5 mb-4">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="scholarship-mission-card">
                                    <h4><?php echo $lang == 'ar' ? 'رسالتنا' : 'Our Mission'; ?></h4>
                                    <p><?php echo t('scholarship_mission'); ?></p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="scholarship-vision-card">
                                    <h4><?php echo $lang == 'ar' ? 'رؤيتنا' : 'Our Vision'; ?></h4>
                                    <p><?php echo t('scholarship_vision'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Programs Tab -->
                <div class="tab-pane fade <?php echo $activeTab == 'programs' ? 'show active' : ''; ?>"
                     id="programs" role="tabpanel" aria-labelledby="programs-tab">

                    <h2 class="section-title"><?php echo t('our_programs'); ?></h2>

                    <?php if (!empty($programs)): ?>
                        <?php foreach ($programs as $index => $program):
                            $programId = 'program-' . $program['id'];
                        ?>
                        <div class="program-card-compact" data-aos="fade-up">
                            <div class="program-card-row">
                                <div class="program-image-container">
                                    <div class="program-image-placeholder">
                                        <?php if (!empty($program['image_path']) && file_exists('uploads/programs/' . $program['image_path'])): ?>
                                            <img src="uploads/programs/<?php echo htmlspecialchars($program['image_path']); ?>"
                                                 alt="<?php echo htmlspecialchars($program['name_' . $lang]); ?>">
                                        <?php else: ?>
                                            <i class="fas fa-graduation-cap"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="program-content-compact">
                                    <div class="program-header-compact">
                                        <h3 class="program-title-compact">
                                            <?php echo htmlspecialchars($program['name_' . $lang]); ?>
                                        </h3>
                                        <p class="program-description-compact">
                                            <?php echo htmlspecialchars($program['description_' . $lang]); ?>
                                        </p>
                                    </div>
                                    <div class="program-details-grid">
                                        <div class="detail-item-compact">
                                            <div class="detail-label"><?php echo t('duration'); ?></div>
                                            <div class="detail-value"><?php echo $program['no_of_semesters']; ?></div>
                                            <div class="detail-value-small"><?php echo ($program['no_of_semesters'] == 1) ? t('semester') : t('semesters'); ?></div>
                                        </div>

                                        <div class="detail-item-compact">
                                            <div class="detail-label"><?php echo t('per_semester'); ?></div>
                                            <div class="detail-value">$<?php echo number_format($program['tuition_per_semester'], 0); ?></div>
                                            <div class="detail-value-small">USD</div>
                                        </div>

                                        <div class="detail-item-compact">
                                            <div class="detail-label"><?php echo t('total_program'); ?></div>
                                            <div class="detail-value">$<?php echo number_format($program['tuition_per_semester'] * $program['no_of_semesters'], 0); ?></div>
                                            <div class="detail-value-small">USD</div>
                                        </div>
                                    </div>
                                    <div class="program-actions">
                                        <button class="btn-apply" onclick="applyNow('<?php echo htmlspecialchars($program['name_' . $lang]); ?>')">
                                            <i class="fas fa-paper-plane"></i>
                                            <span><?php echo t('apply_now'); ?></span>
                                        </button>
                                        <button class="btn-details" data-bs-toggle="modal" data-bs-target="#<?php echo $programId; ?>">
                                            <i class="fas fa-info-circle"></i>
                                            <span><?php echo t('view_program_details'); ?></span>
                                        </button>
                                        <button class="btn-details" data-bs-toggle="modal" data-bs-target="#admission-requirements-modal">
                                            <i class="fas fa-clipboard-list"></i>
                                            <span><?php echo t('admission_requirements'); ?></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Program Details Modal -->
                        <div class="modal fade" id="<?php echo $programId; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($program['name_' . $lang]); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h6 class="mb-3"><?php echo t('program_description'); ?></h6>
                                        <p><?php echo nl2br(htmlspecialchars($program['description_' . $lang])); ?></p>

                                        <hr>

                                        <h6 class="mb-3"><?php echo t('additional_fees'); ?></h6>
                                        <table class="fee-table">
                                            <tr>
                                                <td><?php echo t('tuition_fee_per_semester'); ?></td>
                                                <td>$<?php echo number_format($program['tuition_per_semester'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo t('initial_registration_fee'); ?></td>
                                                <td>$<?php echo number_format($program['initial_registration_fee'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo t('semester_fee'); ?></td>
                                                <td>$<?php echo number_format($program['semester_fee'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo t('document_fee'); ?></td>
                                                <td>$<?php echo number_format($program['document_fee'], 2); ?></td>
                                            </tr>
                                        </table>

                                        <hr>

                                        <h6 class="mb-3"><?php echo t('study_plan'); ?></h6>
                                        <p><?php echo nl2br(htmlspecialchars($program['study_plan_' . $lang])); ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang == 'ar' ? 'إغلاق' : 'Close'; ?></button>
                                        <button type="button" class="btn btn-primary" onclick="applyNow('<?php echo htmlspecialchars($program['name_' . $lang]); ?>')">
                                            <i class="fas fa-paper-plane me-2"></i><?php echo t('apply_now'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-graduation-cap"></i>
                            <h3><?php echo $lang == 'ar' ? 'لا توجد برامج متاحة حالياً' : 'No programs available at the moment'; ?></h3>
                            <p><?php echo $lang == 'ar' ? 'سيتم إضافة البرامج قريباً' : 'Programs will be added soon'; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Courses Tab -->
                <div class="tab-pane fade <?php echo $activeTab == 'courses' ? 'show active' : ''; ?>"
                     id="courses" role="tabpanel" aria-labelledby="courses-tab">

                    <h2 class="section-title"><?php echo t('course_catalog'); ?></h2>

                    <?php if (!empty($courses)): ?>
                        <div class="row">
                            <?php foreach ($courses as $course):
                                $courseId = 'course-' . $course['id'];
                            ?>
                            <div class="col-lg-6 mb-4">
                                <div class="course-card">
                                    <div class="course-card-header">
                                        <span class="course-code-badge">
                                            <?php echo htmlspecialchars($course['course_code']); ?>
                                        </span>
                                        <span class="course-credits">
                                            <?php echo $course['credit_hours']; ?> <?php echo t('hours'); ?>
                                        </span>
                                    </div>
                                    <div class="course-card-body">
                                        <h4 class="course-title">
                                            <?php echo htmlspecialchars($lang == 'ar' ? $course['course_title_ar'] : $course['course_title_en']); ?>
                                        </h4>

                                        <?php if (!empty($course['department_name']) || !empty($course['department_name_ar'])): ?>
                                        <p class="course-department">
                                            <i class="fas fa-building"></i>
                                            <?php echo htmlspecialchars($lang == 'ar' ? ($course['department_name_ar'] ?? $course['department_name']) : $course['department_name']); ?>
                                        </p>
                                        <?php endif; ?>

                                        <p class="course-description">
                                            <?php
                                            $desc = $lang == 'ar' ? $course['description_ar'] : $course['description_en'];
                                            echo htmlspecialchars(mb_strlen($desc) > 200 ? mb_substr($desc, 0, 200) . '...' : $desc);
                                            ?>
                                        </p>

                                        <div class="course-meta">
                                            <div class="course-meta-item">
                                                <i class="fas fa-clock"></i>
                                                <span><?php echo t('credit_hours'); ?>: <?php echo $course['credit_hours']; ?></span>
                                            </div>
                                            <div class="course-meta-item">
                                                <i class="fas fa-list-check"></i>
                                                <span><?php echo t('prerequisites'); ?>:
                                                    <?php
                                                    $prereq = $lang == 'ar' ? $course['prerequisite_note_ar'] : $course['prerequisite_note_en'];
                                                    echo htmlspecialchars($prereq ?: t('no_prerequisites'));
                                                    ?>
                                                </span>
                                            </div>
                                            <?php if (!empty($course['semester_no'])): ?>
                                            <div class="course-meta-item">
                                                <i class="fas fa-calendar-alt"></i>
                                                <span><?php echo getSemesterName($course['semester_no'], $lang); ?></span>
                                            </div>
                                            <?php endif; ?>
                                            <?php if (!empty($course['shared_course_note'])): ?>
                                            <div class="course-meta-item">
                                                <i class="fas fa-share-alt"></i>
                                                <span><?php echo htmlspecialchars($course['shared_course_note']); ?></span>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="course-actions">
                                            <button class="btn-course-details" data-bs-toggle="modal" data-bs-target="#<?php echo $courseId; ?>">
                                                <i class="fas fa-info-circle me-2"></i><?php echo t('view_course_details'); ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Course Details Modal -->
                            <div class="modal fade" id="<?php echo $courseId; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <?php echo htmlspecialchars($course['course_code']); ?> -
                                                <?php echo htmlspecialchars($lang == 'ar' ? $course['course_title_ar'] : $course['course_title_en']); ?>
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-4">
                                                <div class="col-md-3">
                                                    <strong><?php echo t('course_code'); ?>:</strong><br>
                                                    <?php echo htmlspecialchars($course['course_code']); ?>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong><?php echo t('credit_hours'); ?>:</strong><br>
                                                    <?php echo $course['credit_hours']; ?> <?php echo t('hours'); ?>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong><?php echo t('prerequisites'); ?>:</strong><br>
                                                    <?php
                                                    $prereq = $lang == 'ar' ? $course['prerequisite_note_ar'] : $course['prerequisite_note_en'];
                                                    echo htmlspecialchars($prereq ?: t('no_prerequisites'));
                                                    ?>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong><?php echo t('semester'); ?>:</strong><br>
                                                    <?php echo !empty($course['semester_no']) ? getSemesterName($course['semester_no'], $lang) : '-'; ?>
                                                </div>
                                            </div>

                                            <div class="row mb-4">
                                                <?php if (!empty($course['department_name']) || !empty($course['department_name_ar'])): ?>
                                                <div class="col-md-6">
                                                    <strong><?php echo t('department'); ?>:</strong><br>
                                                    <?php echo htmlspecialchars($lang == 'ar' ? ($course['department_name_ar'] ?? $course['department_name']) : $course['department_name']); ?>
                                                </div>
                                                <?php endif; ?>
                                                <?php if (!empty($course['shared_course_note'])): ?>
                                                <div class="col-md-6">
                                                    <strong><?php echo t('course_nature'); ?>:</strong><br>
                                                    <?php echo htmlspecialchars($course['shared_course_note']); ?>
                                                </div>
                                                <?php endif; ?>
                                            </div>

                                            <hr>

                                            <h6 class="mb-3"><?php echo t('course_description'); ?></h6>
                                            <p><?php echo nl2br(htmlspecialchars($lang == 'ar' ? $course['description_ar'] : $course['description_en'])); ?></p>

                                            <?php if (!empty($course['course_material']) || !empty($course['course_material_ar'])): ?>
                                            <hr>
                                            <h6 class="mb-3"><?php echo t('course_materials'); ?></h6>
                                            <p><?php echo nl2br(htmlspecialchars($lang == 'ar' ? ($course['course_material_ar'] ?? $course['course_material']) : $course['course_material'])); ?></p>
                                            <?php endif; ?>

                                            <?php if (!empty($course['supported_material'])): ?>
                                            <hr>
                                            <h6 class="mb-3"><?php echo t('supported_materials'); ?></h6>
                                            <p><?php echo nl2br(htmlspecialchars($course['supported_material'])); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <?php echo $lang == 'ar' ? 'إغلاق' : 'Close'; ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-book"></i>
                            <h3><?php echo $lang == 'ar' ? 'لا توجد مقررات متاحة حالياً' : 'No courses available at the moment'; ?></h3>
                            <p><?php echo $lang == 'ar' ? 'سيتم إضافة المقررات قريباً' : 'Courses will be added soon'; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Social Scholarships Tab -->
                <div class="tab-pane fade <?php echo $activeTab == 'social-scholarships' ? 'show active' : ''; ?>"
                     id="social-scholarships" role="tabpanel" aria-labelledby="social-scholarships-tab">
                    <h2 class="section-title"><?php echo t('social_scholarship_intro_title'); ?></h2>
                    <?php if (isset($_GET['ss_debug'])): ?>
                    <div class="alert alert-secondary" style="text-align:left; direction:ltr; font-family:monospace; font-size:0.8rem;">
                        <strong>SS DEBUG</strong><br>
                        resolved_path: <?php echo htmlspecialchars($ssDebug['resolved_path']); ?><br>
                        realpath: <?php echo htmlspecialchars($ssDebug['realpath']); ?><br>
                        file_exists: <?php echo $ssDebug['file_exists'] ? 'YES' : 'NO'; ?><br>
                        connected: <?php echo $ssDebug['connected'] ? 'YES' : 'NO'; ?><br>
                        row_found: <?php echo $ssDebug['row_found'] ? 'YES' : 'NO'; ?><br>
                        error: <?php echo htmlspecialchars($ssDebug['error'] ?? '(none)'); ?>
                    </div>
                    <?php endif; ?>
                    <!-- Intro (admin-editable via dashboard) -->
                    <div class="ss-intro-box">
                        <?php echo ssPrepareIntroHtml($socialIntroText); ?>
                    </div>
                    <div class="text-center mb-4">
                        <a href="check_social_scholarship.php?lang=<?php echo $lang; ?>" class="ss-check-link">
                            <i class="fas fa-search"></i> <?php echo t('check_my_result'); ?>
                        </a>
                    </div>
                    <form id="socialScholarshipForm" class="social-scholarship-form">
                        <!-- Step 1: Contact details + confirmation -->
                        <div id="ssStepContact" class="ss-question-card">
                            <div class="ss-question-title"><?php echo $lang == 'ar' ? 'بياناتك الشخصية' : 'Your Contact Details'; ?></div>
                            <div class="ss-contact-fields">
                                <div class="ss-field">
                                    <label for="ssFullName"><?php echo t('full_name'); ?></label>
                                    <input type="text" id="ssFullName" class="form-control" required>
                                </div>
                                <div class="ss-field">
                                    <label for="ssEmail"><?php echo t('email_address'); ?></label>
                                    <input type="email" id="ssEmail" class="form-control" required>
                                </div>
                                <div class="ss-field">
                                    <label for="ssWhatsapp"><?php echo t('whatsapp_number'); ?></label>
                                    <input type="tel" id="ssWhatsapp" class="form-control" placeholder="+1 555 000 0000" required>
                                </div>
                            </div>
                            <div class="ss-field ss-field-full">
                                <label><?php echo $lang == 'ar' ? 'الدرجة العلمية المتقدم لها' : 'Degree Applying For'; ?></label>
                                <div class="ss-options">
                                    <label class="ss-option"><input type="radio" name="ssDegree" value="diploma" required> <span><?php echo $lang == 'ar' ? 'دبلوم' : 'Diploma'; ?></span></label>
                                    <label class="ss-option"><input type="radio" name="ssDegree" value="masters" required> <span><?php echo $lang == 'ar' ? 'ماجستير' : 'Master\'s'; ?></span></label>
                                </div>
                            </div>
                            <div class="ss-confirm-row">
                                <label class="ss-confirm-check">
                                    <input type="checkbox" id="ssConfirmAccurate" required>
                                    <span><?php echo t('confirm_info_accurate'); ?></span>
                                </label>
                            </div>
                            <div id="ssContactError" class="ss-error-msg"></div>
                            <div class="program-actions justify-content-center mt-3">
                                <button type="button" class="btn-apply" id="ssContinueBtn" onclick="continueToQuestions()">
                                    <i class="fas fa-arrow-<?php echo $lang == 'ar' ? 'left' : 'right'; ?>"></i>
                                    <span><?php echo t('continue_to_questions'); ?></span>
                                </button>
                            </div>
                        </div>
                        <!-- Step 2: Questions (hidden until confirmed) -->
                        <div id="ssStepQuestions" style="display:none;">
                        <p class="text-center mb-4">
                            <?php echo $lang == 'ar'
                                ? 'الرجاء الإجابة على الأسئلة التالية بدقة.'
                                : 'Please answer the following questions accurately.'; ?>
                        </p>
                        <!-- Q1 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">1. <?php echo $lang == 'ar' ? 'ما حالتك الاجتماعية؟' : 'What is your marital status?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q1" value="0" data-q="1"> <span><?php echo $lang == 'ar' ? 'أعزب/عزباء' : 'Single'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q1" value="3" data-q="1"> <span><?php echo $lang == 'ar' ? 'متزوج/متزوجة' : 'Married'; ?></span> <span class="ss-pts">3</span></label>
                                <label class="ss-option"><input type="radio" name="q1" value="5" data-q="1"> <span><?php echo $lang == 'ar' ? 'مطلق/مطلقة' : 'Divorced'; ?></span> <span class="ss-pts">5</span></label>
                                <label class="ss-option"><input type="radio" name="q1" value="7" data-q="1"> <span><?php echo $lang == 'ar' ? 'أرمل/أرملة' : 'Widowed'; ?></span> <span class="ss-pts">7</span></label>
                            </div>
                        </div>
                        <!-- Q2 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">2. <?php echo $lang == 'ar' ? 'كم عدد الأبناء؟' : 'How many children do you have?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q2" value="0" data-q="2"> <span><?php echo $lang == 'ar' ? 'لا يوجد' : 'None'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q2" value="3" data-q="2"> <span>1–2</span> <span class="ss-pts">3</span></label>
                                <label class="ss-option"><input type="radio" name="q2" value="6" data-q="2"> <span>3–4</span> <span class="ss-pts">6</span></label>
                                <label class="ss-option"><input type="radio" name="q2" value="8" data-q="2"> <span><?php echo $lang == 'ar' ? '5 فأكثر' : '5 or more'; ?></span> <span class="ss-pts">8</span></label>
                            </div>
                        </div>
                        <!-- Q3 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">3. <?php echo $lang == 'ar' ? 'كم عدد الأشخاص الذين تعولهم ماليًا؟' : 'How many people do you financially support?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q3" value="0" data-q="3"> <span><?php echo $lang == 'ar' ? 'لا أحد' : 'None'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q3" value="3" data-q="3"> <span><?php echo $lang == 'ar' ? 'شخص واحد' : '1 person'; ?></span> <span class="ss-pts">3</span></label>
                                <label class="ss-option"><input type="radio" name="q3" value="6" data-q="3"> <span><?php echo $lang == 'ar' ? '2–3 أشخاص' : '2–3 people'; ?></span> <span class="ss-pts">6</span></label>
                                <label class="ss-option"><input type="radio" name="q3" value="10" data-q="3"> <span><?php echo $lang == 'ar' ? '4 أشخاص فأكثر' : '4 or more'; ?></span> <span class="ss-pts">10</span></label>
                            </div>
                        </div>
                        <!-- Q4 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">4. <?php echo $lang == 'ar' ? 'هل أنت العائل الرئيسي للأسرة؟' : 'Are you the primary breadwinner of the family?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q4" value="0" data-q="4"> <span><?php echo $lang == 'ar' ? 'لا' : 'No'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q4" value="3" data-q="4"> <span><?php echo $lang == 'ar' ? 'أشارك في الإعالة' : 'I share the responsibility'; ?></span> <span class="ss-pts">3</span></label>
                                <label class="ss-option"><input type="radio" name="q4" value="5" data-q="4"> <span><?php echo $lang == 'ar' ? 'نعم' : 'Yes'; ?></span> <span class="ss-pts">5</span></label>
                            </div>
                        </div>
                        <!-- Q5 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">5. <?php echo $lang == 'ar' ? 'هل لديك مصدر دخل حالي؟' : 'Do you currently have a source of income?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q5" value="20" data-q="5"> <span><?php echo $lang == 'ar' ? 'لا يوجد دخل' : 'No income'; ?></span> <span class="ss-pts">20</span></label>
                                <label class="ss-option"><input type="radio" name="q5" value="15" data-q="5"> <span><?php echo $lang == 'ar' ? 'مساعدات فقط' : 'Assistance only'; ?></span> <span class="ss-pts">15</span></label>
                                <label class="ss-option"><input type="radio" name="q5" value="12" data-q="5"> <span><?php echo $lang == 'ar' ? 'دخل غير ثابت/محدود' : 'Unstable/limited income'; ?></span> <span class="ss-pts">12</span></label>
                                <label class="ss-option"><input type="radio" name="q5" value="0" data-q="5"> <span><?php echo $lang == 'ar' ? 'دخل ثابت' : 'Stable income'; ?></span> <span class="ss-pts">0</span></label>
                            </div>
                        </div>
                        <!-- Q6 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">6. <?php echo $lang == 'ar' ? 'هل تعتمد ماليًا على شخص آخر؟' : 'Do you financially depend on someone else?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q6" value="0" data-q="6"> <span><?php echo $lang == 'ar' ? 'لا' : 'No'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q6" value="5" data-q="6"> <span><?php echo $lang == 'ar' ? 'جزئيًا' : 'Partially'; ?></span> <span class="ss-pts">5</span></label>
                                <label class="ss-option"><input type="radio" name="q6" value="10" data-q="6"> <span><?php echo $lang == 'ar' ? 'بالكامل' : 'Fully'; ?></span> <span class="ss-pts">10</span></label>
                            </div>
                        </div>
                        <!-- Q7 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">7. <?php echo $lang == 'ar' ? 'ما وضع السكن؟' : 'What is your housing situation?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q7" value="0" data-q="7"> <span><?php echo $lang == 'ar' ? 'ملك' : 'Owned'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q7" value="5" data-q="7"> <span><?php echo $lang == 'ar' ? 'مع الأسرة' : 'With family'; ?></span> <span class="ss-pts">5</span></label>
                                <label class="ss-option"><input type="radio" name="q7" value="5" data-q="7"> <span><?php echo $lang == 'ar' ? 'سكن جامعي' : 'University housing'; ?></span> <span class="ss-pts">5</span></label>
                                <label class="ss-option"><input type="radio" name="q7" value="7" data-q="7"> <span><?php echo $lang == 'ar' ? 'سكن مشترك' : 'Shared housing'; ?></span> <span class="ss-pts">7</span></label>
                                <label class="ss-option"><input type="radio" name="q7" value="10" data-q="7"> <span><?php echo $lang == 'ar' ? 'إيجار' : 'Rented'; ?></span> <span class="ss-pts">10</span></label>
                            </div>
                        </div>
                        <!-- Q8 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">8. <?php echo $lang == 'ar' ? 'هل تتحمل مصاريف علاج أو رعاية لأحد أفراد الأسرة؟' : 'Do you bear medical or care expenses for a family member?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q8" value="0" data-q="8"> <span><?php echo $lang == 'ar' ? 'لا' : 'No'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q8" value="10" data-q="8"> <span><?php echo $lang == 'ar' ? 'نعم' : 'Yes'; ?></span> <span class="ss-pts">10</span></label>
                            </div>
                        </div>
                        <!-- Q9 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">9. <?php echo $lang == 'ar' ? 'هل لديك أبناء أو أفراد أسرة في مراحل تعليمية أخرى؟' : 'Do you have children or family members in other stages of education?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q9" value="0" data-q="9"> <span><?php echo $lang == 'ar' ? 'لا' : 'No'; ?></span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q9" value="5" data-q="9"> <span><?php echo $lang == 'ar' ? 'نعم' : 'Yes'; ?></span> <span class="ss-pts">5</span></label>
                            </div>
                        </div>
                        <!-- Q10 -->
                        <div class="ss-question-card">
                            <div class="ss-question-title">10. <?php echo $lang == 'ar' ? 'كم عدد أفراد الأسرة الذين يعيشون معك؟' : 'How many family members live with you?'; ?></div>
                            <div class="ss-options">
                                <label class="ss-option"><input type="radio" name="q10" value="0" data-q="10"> <span>1–2</span> <span class="ss-pts">0</span></label>
                                <label class="ss-option"><input type="radio" name="q10" value="2" data-q="10"> <span>3–4</span> <span class="ss-pts">2</span></label>
                                <label class="ss-option"><input type="radio" name="q10" value="5" data-q="10"> <span>5–6</span> <span class="ss-pts">5</span></label>
                                <label class="ss-option"><input type="radio" name="q10" value="10" data-q="10"> <span><?php echo $lang == 'ar' ? '7 فأكثر' : '7 or more'; ?></span> <span class="ss-pts">10</span></label>
                            </div>
                        </div>
                        <!-- Progress indicator only (no score value shown to applicant) -->
                        <div class="ss-progress-only">
                            <div class="ss-progress">
                                <div class="ss-progress-bar" id="ssProgressBar" style="width:0%"></div>
                            </div>
                            <div class="ss-score-message" id="ssScoreMessage">
                                <?php echo $lang == 'ar' ? '0 من 10 أسئلة تمت الإجابة عنها' : '0 of 10 questions answered'; ?>
                            </div>
                        </div>
                        <div id="ssSubmitError" class="ss-error-msg text-center"></div>
                        <div class="program-actions justify-content-center mt-4">
                            <button type="button" class="btn-apply" id="ssSubmitBtn" onclick="submitSocialScholarship()">
                                <i class="fas fa-paper-plane"></i>
                                <span><?php echo $lang == 'ar' ? 'إرسال الطلب' : 'Submit Application'; ?></span>
                            </button>
                        </div>
                        </div><!-- /ssStepQuestions -->
                        <!-- Step 3: Thank-you (result hidden from applicant) -->
                        <div id="ssStepDone" class="ss-question-card text-center" style="display:none;">
                            <i class="fas fa-check-circle text-success" style="font-size:2.5rem;"></i>
                            <h4 class="mt-3"><?php echo $lang == 'ar' ? 'تم استلام طلبك بنجاح' : 'Your application has been received'; ?></h4>
                            <p>
                                <?php echo $lang == 'ar'
                                    ? 'شكرًا لك على تقديم طلبك. سيتم مراجعة طلبك من قبل اللجنة المختصة، ويمكنك متابعة حالة طلبك في أي وقت.'
                                    : 'Thank you for submitting your application. Your request will be reviewed by the committee, and you can check its status at any time.'; ?>
                            </p>
                            <a href="check_social_scholarship.php?lang=<?php echo $lang; ?>" class="btn-apply d-inline-flex mt-2">
                                <i class="fas fa-search"></i>
                                <span><?php echo t('check_my_result'); ?></span>
                            </a>
                        </div>
                    </form>
                </div>
					<?php include __DIR__ . '/forms_tab.php'; ?>
            </div>
        </div>
    </section>
    <!-- Scholarship Modals -->
    <div class="modal fade" id="scholarship-quran" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $lang == 'ar' ? 'منحة حفظة القرآن الكريم' : 'Holy Quran Memorization Scholarship'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="mb-3"><?php echo $lang == 'ar' ? 'تفاصيل المنحة' : 'Scholarship Details'; ?></h6>
                    <p><?php echo t('scholarship_detail_content'); ?></p>

                    <hr>

                    <h6 class="mb-3"><?php echo t('eligibility_requirements'); ?></h6>
                    <ul>
                        <li><?php echo t('complete_quran_memorization'); ?></li>
                        <li><?php echo t('verification_by_authority'); ?></li>
                        <li><?php echo t('submit_documentation'); ?></li>
                    </ul>

                    <hr>

                    <h6 class="mb-3"><?php echo t('how_to_apply'); ?></h6>
                    <p><?php echo t('use_voucher_code'); ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang == 'ar' ? 'إغلاق' : 'Close'; ?></button>
                    <button type="button" class="btn btn-primary" onclick="applyScholarship('M-QURAN')">
                        <i class="fas fa-paper-plane me-2"></i><?php echo t('apply_now'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="scholarship-women" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $lang == 'ar' ? 'منحة تمكين المرأة' : 'Women Empowerment Scholarship'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="mb-3"><?php echo $lang == 'ar' ? 'تفاصيل المنحة' : 'Scholarship Details'; ?></h6>
                    <p><?php echo t('women_scholarship_detail'); ?></p>

                    <hr>

                    <h6 class="mb-3"><?php echo t('eligibility_requirements'); ?></h6>
                    <ul>
                        <li><?php echo t('female_status'); ?></li>
                        <li><?php echo t('registration_program'); ?></li>
                        <li><?php echo t('commitment_excellence'); ?></li>
                    </ul>

                    <hr>

                    <h6 class="mb-3"><?php echo t('how_to_apply'); ?></h6>
                    <p><?php echo t('use_women_voucher'); ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang == 'ar' ? 'إغلاق' : 'Close'; ?></button>
                    <button type="button" class="btn btn-primary" onclick="applyScholarship('WOMEN65')">
                        <i class="fas fa-paper-plane me-2"></i><?php echo t('apply_now'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="scholarship-gpa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $lang == 'ar' ? 'منحة التميز الأكاديمي' : 'Academic Excellence Scholarship'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="mb-3"><?php echo $lang == 'ar' ? 'تفاصيل المنحة' : 'Scholarship Details'; ?></h6>
                    <p><?php echo t('gpa_scholarship_detail'); ?></p>

                    <hr>

                    <h6 class="mb-3"><?php echo t('eligibility_requirements'); ?></h6>
                    <ul>
                        <li><?php echo t('gpa_requirement'); ?></li>
                        <li><?php echo t('academic_transcripts'); ?></li>
                        <li><?php echo t('proof_performance'); ?></li>
                    </ul>

                    <hr>

                    <h6 class="mb-3"><?php echo t('how_to_apply'); ?></h6>
                    <p><?php echo t('use_gpa_voucher'); ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang == 'ar' ? 'إغلاق' : 'Close'; ?></button>
                    <button type="button" class="btn btn-primary" onclick="applyScholarship('MAST50')">
                        <i class="fas fa-paper-plane me-2"></i><?php echo t('apply_now'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Admission Requirements Modal -->
    <div class="modal fade" id="admission-requirements-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo t('admission_requirements'); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($admissions)): ?>
                        <?php foreach ($admissions as $index => $admission): ?>
                            <div class="admission-requirement-item <?php echo $index > 0 ? 'mt-4' : ''; ?>">
                                <h6 class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <?php echo htmlspecialchars($admission['title_' . $lang]); ?>
                                </h6>
                                <div class="requirement-content ps-4">
                                    <?php echo nl2br(htmlspecialchars($admission['requirements_' . $lang])); ?>
                                </div>
                            </div>
                            <?php if ($index < count($admissions) - 1): ?>
                                <hr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">
                            <?php echo $lang == 'ar' ? 'لا توجد متطلبات قبول متاحة حالياً' : 'No admission requirements available at the moment'; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang == 'ar' ? 'إغلاق' : 'Close'; ?></button>
                    <button type="button" class="btn btn-primary" onclick="applyNow('')">
                        <i class="fas fa-paper-plane me-2"></i><?php echo t('apply_now'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php include('footer.php') ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .social-scholarship-form { max-width: 900px; margin: 0 auto; }
        .ss-intro-box {
            max-width: 900px;
            margin: 0 auto 20px;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            padding: 20px 24px;
            line-height: 1.9;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            font-size: 0.96rem;
        }
        .ss-check-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            text-decoration: none;
            color: var(--bs-primary, #0d6efd);
            font-weight: 600;
        }
        .ss-check-link:hover { text-decoration: underline; }
        .ss-contact-fields {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 6px;
        }
        .ss-field label {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 4px;
            display: block;
        }
        .ss-field-full {
            margin-top: 14px;
        }
        .ss-confirm-row { margin-top: 14px; }
        .ss-confirm-check {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            margin: 0;
        }
        .ss-confirm-check input { margin-top: 4px; }
        .ss-error-msg {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 8px;
            min-height: 1.1em;
        }
        .ss-progress-only {
            max-width: 500px;
            margin: 20px auto 0;
        }
        .ss-question-card {
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .ss-question-title {
            font-weight: 600;
            margin-bottom: 12px;
            font-size: 1.02rem;
        }
        .ss-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .ss-option {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(0,0,0,0.12);
            border-radius: 8px;
            padding: 8px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.92rem;
            margin: 0;
        }
        .ss-option:hover {
            border-color: var(--bs-primary, #0d6efd);
            background: rgba(13,110,253,0.05);
        }
        .ss-option input[type="radio"] {
            margin: 0;
        }
        .ss-option:has(input:checked) {
            border-color: var(--bs-primary, #0d6efd);
            background: rgba(13,110,253,0.1);
            font-weight: 600;
        }
        .ss-pts {
            font-size: 0.75rem;
            color: #6c757d;
            background: rgba(0,0,0,0.05);
            border-radius: 6px;
            padding: 1px 6px;
        }
        .ss-score-summary {
            display: flex;
            justify-content: center;
            margin-top: 24px;
        }
        .ss-score-box {
            background: #fff;
            border-radius: 14px;
            padding: 24px 32px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            min-width: 300px;
        }
        .ss-score-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 6px;
        }
        .ss-score-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--bs-primary, #0d6efd);
            margin-bottom: 12px;
        }
        .ss-progress {
            background: rgba(0,0,0,0.08);
            border-radius: 20px;
            height: 10px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .ss-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            transition: width 0.3s ease;
        }
        .ss-score-message {
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>
    <script>
        function applyNow(programName) {
            const lang = '<?php echo $lang; ?>';
            window.location.href = '../portal/?lang=' + lang;
        }
        function applyScholarship(voucherCode) {
            const lang = '<?php echo $lang; ?>';
            window.location.href = '../portal/?lang=' + lang + '&voucher=' + voucherCode;
        }
        // Update URL when tab changes
        document.querySelectorAll('#programsTabs button[data-bs-toggle="tab"]').forEach(function(tab) {
            tab.addEventListener('shown.bs.tab', function(event) {
                const tabId = event.target.getAttribute('data-bs-target').replace('#', '');
                const url = new URL(window.location);
                url.searchParams.set('tab', tabId);
                window.history.pushState({}, '', url);
            });
        });
        // Social Scholarship application flow
        const ssTotalQuestions = 10;
        const ssLang = '<?php echo $lang; ?>';
        function continueToQuestions() {
            const errEl = document.getElementById('ssContactError');
            errEl.textContent = '';
            const name = document.getElementById('ssFullName').value.trim();
            const email = document.getElementById('ssEmail').value.trim();
            const whatsapp = document.getElementById('ssWhatsapp').value.trim();
            const degreeEl = document.querySelector('input[name="ssDegree"]:checked');
            const confirmed = document.getElementById('ssConfirmAccurate').checked;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!name || !email || !whatsapp) {
                errEl.textContent = ssLang === 'ar'
                    ? 'الرجاء تعبئة جميع الحقول (الاسم، البريد الإلكتروني، رقم الواتساب).'
                    : 'Please fill in all fields (name, email, WhatsApp number).';
                return;
            }
            if (!emailPattern.test(email)) {
                errEl.textContent = ssLang === 'ar'
                    ? 'الرجاء إدخال بريد إلكتروني صحيح.'
                    : 'Please enter a valid email address.';
                return;
            }
            if (!degreeEl) {
                errEl.textContent = ssLang === 'ar'
                    ? 'الرجاء اختيار الدرجة العلمية المتقدم لها.'
                    : 'Please select the degree you are applying for.';
                return;
            }
            if (!confirmed) {
                errEl.textContent = ssLang === 'ar'
                    ? 'الرجاء الإقرار بأن المعلومات المقدمة صحيحة قبل المتابعة.'
                    : 'Please confirm that the information provided is accurate before continuing.';
                return;
            }
            document.getElementById('ssStepContact').style.display = 'none';
            document.getElementById('ssStepQuestions').style.display = 'block';
            window.scrollTo({ top: document.getElementById('ssStepQuestions').offsetTop - 100, behavior: 'smooth' });
        }
        function calculateSocialScore() {
            // Progress only — the score itself is never shown to the applicant.
            let answered = 0;
            for (let i = 1; i <= ssTotalQuestions; i++) {
                if (document.querySelector('input[name="q' + i + '"]:checked')) {
                    answered++;
                }
            }
            document.getElementById('ssProgressBar').style.width = Math.round((answered / ssTotalQuestions) * 100) + '%';
            document.getElementById('ssScoreMessage').textContent = ssLang === 'ar'
                ? `${answered} من ${ssTotalQuestions} أسئلة تمت الإجابة عنها`
                : `${answered} of ${ssTotalQuestions} questions answered`;
            return answered;
        }
        document.querySelectorAll('.social-scholarship-form input[type="radio"]').forEach(function(input) {
            input.addEventListener('change', calculateSocialScore);
        });
        function submitSocialScholarship() {
            const submitErr = document.getElementById('ssSubmitError');
            submitErr.textContent = '';
            const answered = calculateSocialScore();
            if (answered < ssTotalQuestions) {
                submitErr.textContent = ssLang === 'ar'
                    ? 'الرجاء الإجابة على جميع الأسئلة قبل الإرسال.'
                    : 'Please answer all questions before submitting.';
                return;
            }
            const answers = {};
            for (let i = 1; i <= ssTotalQuestions; i++) {
                answers['q' + i] = parseInt(document.querySelector('input[name="q' + i + '"]:checked').value, 10);
            }
            const degreeEl = document.querySelector('input[name="ssDegree"]:checked');
            const payload = {
                full_name: document.getElementById('ssFullName').value.trim(),
                email: document.getElementById('ssEmail').value.trim(),
                whatsapp: document.getElementById('ssWhatsapp').value.trim(),
                degree: degreeEl ? degreeEl.value : '',
                answers: answers
            };
            const btn = document.getElementById('ssSubmitBtn');
            btn.disabled = true;
            fetch('social_scholarship_submit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.success) {
                    document.getElementById('ssStepQuestions').style.display = 'none';
                    document.getElementById('ssStepDone').style.display = 'block';
                    window.scrollTo({ top: document.getElementById('ssStepDone').offsetTop - 100, behavior: 'smooth' });
                } else {
                    submitErr.textContent = data.message || (ssLang === 'ar' ? 'حدث خطأ أثناء إرسال الطلب.' : 'An error occurred while submitting your application.');
                    btn.disabled = false;
                }
            })
            .catch(function() {
                submitErr.textContent = ssLang === 'ar' ? 'تعذر الاتصال بالخادم. حاول مرة أخرى.' : 'Could not reach the server. Please try again.';
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>