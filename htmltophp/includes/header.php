<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'شركة رقمية متخصصة في تقديم حلول البرمجة والتصميم والتسويق الإلكتروني') ?>">
  <meta name="keywords" content="برمجة, تصميم, تسويق, حلول رقمية, تطوير">
  <meta name="author" content="شركتنا">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? 'شركتنا - حلول رقمية مبتكرة') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($pageDescription ?? 'نقدم أفضل حلول البرمجة والتصميم والتسويق الإلكتروني') ?>">
  <meta property="og:type" content="website">
  <title><?= htmlspecialchars($pageTitle ?? 'شركتنا - حلول رقمية مبتكرة') ?></title>
  <link rel="canonical" href="<?= htmlspecialchars($pageCanonical ?? 'https://www.example.com') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" aria-label="القائمة الرئيسية">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
          <i class="bi bi-hexagon-fill me-1"></i>شركتنا
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>" <?= $currentPage === 'index' ? 'aria-current="page"' : '' ?> href="index.php">الرئيسية</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" <?= $currentPage === 'about' ? 'aria-current="page"' : '' ?> href="about.php">من نحن</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'services' ? 'active' : '' ?>" <?= $currentPage === 'services' ? 'aria-current="page"' : '' ?> href="services.php">خدماتنا</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'blog' ? 'active' : '' ?>" <?= $currentPage === 'blog' ? 'aria-current="page"' : '' ?> href="blog.php">المقالات</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" <?= $currentPage === 'contact' ? 'aria-current="page"' : '' ?> href="contact.php">تواصل معنا</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
