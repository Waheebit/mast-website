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
    $faqs = [];
}

// Simple translation function
function t($key) {
    global $lang;
    $translations = [
        'en' => [
            'faq' => 'FAQ',
            'welcome_faq' => 'Find Answers to Common Questions',
            'search_faq' => 'Search FAQs',
            'search_placeholder' => 'Type your question here...',
            'all_categories' => 'All Categories',
            'no_results' => 'No FAQs found',
            'no_results_desc' => 'Try adjusting your search or filter criteria',
            'category' => 'Category',
            'question' => 'Question',
            'answer' => 'Answer',
            'quick_links' => 'Quick Links',
            'home' => 'Home',
            'about' => 'About',
            'programs' => 'Scholarships',
            'partners' => 'Partners',
            'calendar' => 'Calendar',
            'counseling' => 'Advising Committee',
            'alumni' => 'Alumni',
            'testimonials' => 'Testimonials',
            'contact' => 'Contact Us',
            'back_to_school' => 'Back to School',
            'still_have_questions' => 'Still Have Questions?',
            'contact_us_desc' => 'If you couldn\'t find the answer you\'re looking for, feel free to contact us.',
            'contact_support' => 'Contact Support',
		    'donate' => 'Donate',
            'popular_questions' => 'Popular Questions',
        ],
        'ar' => [
            'faq' => 'س&ج',
            'welcome_faq' => 'اعثر على إجابات للأسئلة الشائعة',
            'search_faq' => 'البحث في الأسئلة الشائعة',
            'search_placeholder' => 'اكتب سؤالك هنا...',
            'all_categories' => 'جميع الفئات',
            'no_results' => 'لم يتم العثور على أسئلة',
            'no_results_desc' => 'حاول تعديل معايير البحث أو الفلترة',
            'category' => 'الفئة',
            'question' => 'السؤال',
            'answer' => 'الجواب',
            'quick_links' => 'روابط سريعة',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'programs' => 'البرامج والمنح',
            'partners' => 'شركاؤنا',
            'calendar' => 'التقويم',
            'counseling' => 'الهيئةالاستشارية',
            'alumni' => 'الخريجين',
            'testimonials' => 'آراء الطلاب',
			'donate' => 'تبرع',
            'contact' => 'اتصل بنا',
            'back_to_school' => 'عودة إلى الصفحة الرئيسية',
            'still_have_questions' => 'لا زال لديك أسئلة؟',
            'contact_us_desc' => 'إذا لم تجد الإجابة التي تبحث عنها، لا تتردد في الاتصال بنا.',
            'contact_support' => 'اتصل بالدعم',
            'popular_questions' => 'الأسئلة الشائعة',
        ]
    ];
    return $translations[$lang][$key] ?? $key;
}

// Fetch FAQs data
$faqs = [];
$categories = [];

if ($pdo) {
    try {
        // Get all FAQs
        $faq_stmt = $pdo->query("SELECT * FROM faqs ORDER BY display_order, id");
        $faqs = $faq_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get unique categories
        $category_field = $lang == 'ar' ? 'category_ar' : 'category_en';
        foreach ($faqs as $faq) {
            $category = $faq[$category_field];
            if (!empty($category) && !in_array($category, $categories)) {
                $categories[] = $category;
            }
        }
        
        error_log("Fetched " . count($faqs) . " FAQs with " . count($categories) . " categories");
    } catch (Exception $e) {
        error_log("FAQ query failed: " . $e->getMessage());
        $faqs = [];
        $categories = [];
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('faq'); ?> - Michigan Academy of Science & Technology</title>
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
                <li class="nav-item"><a class="nav-link" href="index.php#home"><?php echo t('home'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about"><?php echo t('about'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="programs.php"><?php echo t('programs'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#partners"><?php echo t('partners'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>
			    <li class="nav-item"><a class="nav-link" href="index.php#testimonials"><?php echo t('testimonials'); ?></a></li>
			    <li class="nav-item"><a class="nav-link active" href="#"><?php echo t('faq'); ?></a></li>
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
                    <h1><?php echo t('faq'); ?></h1>
                    <p><?php echo t('welcome_faq'); ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i><?php echo t('back_to_school'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Search Section -->
    <section class="container mb-5">
        <div class="search-section">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="<?php echo t('search_placeholder'); ?>">
                <i class="fas fa-search search-icon"></i>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <?php if (!empty($categories)): ?>
    <section class="container">
        <div class="filter-section">
            <div class="filter-buttons">
                <button class="filter-btn active" onclick="filterCategory('all')"><?php echo t('all_categories'); ?></button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-btn" onclick="filterCategory('<?php echo htmlspecialchars($category); ?>')"><?php echo htmlspecialchars($category); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ Section -->
    <section class="container mb-5">
        <div class="faq-container">
            <?php if (!empty($faqs)): ?>
                <?php
                // Group FAQs by category
                $grouped_faqs = [];
                foreach ($faqs as $faq) {
                    $category = $lang == 'ar' ? $faq['category_ar'] : $faq['category_en'];
                    if (empty($category)) {
                        $category = $lang == 'ar' ? 'عام' : 'General';
                    }
                    $grouped_faqs[$category][] = $faq;
                }
                ?>
                
                <div id="faqContent">
                    <?php foreach ($grouped_faqs as $category => $category_faqs): ?>
                        <div class="faq-category-section" data-category="<?php echo htmlspecialchars($category); ?>">
                            <h2 class="category-title"><?php echo htmlspecialchars($category); ?></h2>
                            
                            <div class="accordion" id="accordion<?php echo md5($category); ?>">
                                <?php foreach ($category_faqs as $index => $faq): ?>
                                    <?php
                                    $question = $lang == 'ar' ? $faq['question_ar'] : $faq['question_en'];
                                    $answer = $lang == 'ar' ? $faq['answer_ar'] : $faq['answer_en'];
                                    $unique_id = 'faq-' . $faq['id'];
                                    ?>
                                    <div class="accordion-item faq-item" 
                                         data-question="<?php echo htmlspecialchars(strtolower($question)); ?>" 
                                         data-answer="<?php echo htmlspecialchars(strtolower($answer)); ?>"
                                         data-category="<?php echo htmlspecialchars($category); ?>">
                                        <h2 class="accordion-header" id="heading<?php echo $unique_id; ?>">
                                            <button class="accordion-button collapsed" type="button" 
                                                    data-bs-toggle="collapse" 
                                                    data-bs-target="#collapse<?php echo $unique_id; ?>" 
                                                    aria-expanded="false" 
                                                    aria-controls="collapse<?php echo $unique_id; ?>">
                                                <span class="question-text"><?php echo htmlspecialchars($question); ?></span>
                                            </button>
                                        </h2>
                                        <div id="collapse<?php echo $unique_id; ?>" 
                                             class="accordion-collapse collapse" 
                                             aria-labelledby="heading<?php echo $unique_id; ?>" 
                                             data-bs-parent="#accordion<?php echo md5($category); ?>">
                                            <div class="accordion-body answer-text">
                                                <?php echo nl2br(htmlspecialchars($answer)); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- No Results Message (hidden by default) -->
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-question-circle"></i>
                    <h3><?php echo t('no_results'); ?></h3>
                    <p><?php echo t('no_results_desc'); ?></p>
                </div>
                
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-question-circle"></i>
                    <h3><?php echo t('no_results'); ?></h3>
                    <p><?php echo t('no_results_desc'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="container">
        <div class="contact-cta text-center">
            <h2><?php echo t('still_have_questions'); ?></h2>
            <p><?php echo t('contact_us_desc'); ?></p>
            <a href="index.php#contact" class="btn btn-light-custom">
                <i class="fas fa-envelope"></i>
                <?php echo t('contact_support'); ?>
            </a>
        </div>
    </section>

    <!-- Footer -->
 <?php include('footer.php');?>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const faqItems = document.querySelectorAll('.faq-item');
        const noResults = document.getElementById('noResults');
        const faqContent = document.getElementById('faqContent');
        const categorySection = document.querySelectorAll('.faq-category-section');
        
        let currentFilter = 'all';
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            filterFAQs(searchTerm, currentFilter);
        });
        
        // Category filter functionality
        function filterCategory(category) {
            currentFilter = category;
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            filterFAQs(searchTerm, category);
        }
        
        // Combined filter function
        function filterFAQs(searchTerm, category) {
            let visibleCount = 0;
            
            // First hide all category sections
            categorySection.forEach(section => {
                section.style.display = 'none';
            });
            
            faqItems.forEach(item => {
                const question = item.getAttribute('data-question');
                const answer = item.getAttribute('data-answer');
                const itemCategory = item.getAttribute('data-category');
                
                const matchesSearch = searchTerm === '' || 
                                    question.includes(searchTerm) || 
                                    answer.includes(searchTerm);
                const matchesCategory = category === 'all' || itemCategory === category;
                
                if (matchesSearch && matchesCategory) {
                    item.style.display = 'block';
                    // Show the parent category section
                    item.closest('.faq-category-section').style.display = 'block';
                    visibleCount++;
                    
                    // Highlight search terms
                    if (searchTerm !== '') {
                        highlightText(item, searchTerm);
                    } else {
                        removeHighlight(item);
                    }
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
                faqContent.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                faqContent.style.display = 'block';
            }
        }
        
        // Highlight search terms
        function highlightText(item, searchTerm) {
            const questionElement = item.querySelector('.question-text');
            const answerElement = item.querySelector('.answer-text');
            
            if (questionElement) {
                const questionText = questionElement.textContent;
                const regex = new RegExp(`(${escapeRegex(searchTerm)})`, 'gi');
                questionElement.innerHTML = questionText.replace(regex, '<span class="highlight">$1</span>');
            }
            
            if (answerElement) {
                const answerText = answerElement.textContent;
                const regex = new RegExp(`(${escapeRegex(searchTerm)})`, 'gi');
                answerElement.innerHTML = answerText.replace(regex, '<span class="highlight">$1</span>');
            }
        }
        
        // Remove highlights
        function removeHighlight(item) {
            const questionElement = item.querySelector('.question-text');
            const answerElement = item.querySelector('.answer-text');
            
            if (questionElement) {
                questionElement.textContent = questionElement.textContent;
            }
            
            if (answerElement) {
                answerElement.textContent = answerElement.textContent;
            }
        }
        
        // Escape special regex characters
        function escapeRegex(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }
        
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