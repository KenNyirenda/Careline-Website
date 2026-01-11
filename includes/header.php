<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="format-detection" content="telephone=no" />
  
  <!-- Performance: DNS Prefetch and Preconnect -->
  <link rel="dns-prefetch" href="https://fonts.googleapis.com" />
  <link rel="dns-prefetch" href="https://fonts.gstatic.com" />
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
  
  <!-- Critical CSS loaded first -->
  <?php 
  // Ensure BASE_PATH is defined
  if (!defined('BASE_PATH')) {
      if (file_exists(__DIR__ . '/../config/paths.php')) {
          require_once __DIR__ . '/../config/paths.php';
      } else {
          define('BASE_PATH', '');
      }
  }
  $basePath = defined('BASE_PATH_404') ? BASE_PATH_404 : (defined('BASE_PATH') ? BASE_PATH : '');
  ?>
  <link href="<?php echo $basePath; ?>css/main.css" rel="stylesheet" />
  <link href="<?php echo $basePath; ?>input.css" rel="stylesheet" />
  
  <!-- Font Loading: Optimized with font-display swap -->
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  />
  
  <!-- Tailwind CSS loaded after fonts for better performance -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4" defer></script>
  <style>
    .animated {
      opacity: 0;
      transform: translateY(40px);
      transition: opacity 0.5s ease-out, transform 0.5s ease-out;
    }

    .animated.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Hamburger menu color - carelineBlue */
    .hamburger-top,
    .hamburger-middle,
    .hamburger-bottom {
      background-color: hsl(259, 73%, 28%) !important; /* carelineBlue */
    }

    /* Ensure hamburger menu is vertically centered */
    #menu-btn.hamburger {
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    #testimonial-carousel-wrapper {
      overflow: hidden;
      width: 100%;
    }

    #testimonial-carousel {
      display: flex;
      will-change: transform;
    }

    .testimonial-card {
      width: 100%;
      max-width: 400px;
    }

    @media (max-width: 768px) {
      .testimonial-card {
        max-width: 100%;
      }
    }
  </style>
  <title><?php echo isset($pageTitle) ? $pageTitle : 'Home'; ?> | Careline</title>
</head>

<body>

