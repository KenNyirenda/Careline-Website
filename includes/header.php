<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  />
  <link href="css/main.css" rel="stylesheet" />
  <link href="input.css" rel="stylesheet" />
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

