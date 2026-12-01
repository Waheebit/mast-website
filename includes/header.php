<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Michigan Academy of Science and Technology</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
</head>
<body class="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
    <!-- Language Switcher -->
    <div class="language-switcher">
        <div class="btn-group">
            <a href="?lang=en" class="btn btn-sm <?php echo $lang == 'en' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                <i class="fas fa-globe"></i> English
            </a>
            <a href="?lang=ar" class="btn btn-sm <?php echo $lang == 'ar' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                <i class="fas fa-globe"></i> العربية
            </a>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="<?php echo BASE_URL; ?>mast-logo.png" alt="MAST Logo" height="50">
                <span class="brand-text">Michigan Academy of Science & Technology</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home"><?php echo t('home'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#about"><?php echo t('about'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#programs"><?php echo t('programs'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#partners"><?php echo t('partners'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#news"><?php echo t('news'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials"><?php echo t('testimonials'); ?></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <?php echo t('login'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#student-portal"><?php echo t('login'); ?></a></li>
                            <li><a class="dropdown-item" href="#staff-portal"><?php echo t('staff_login'); ?></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>