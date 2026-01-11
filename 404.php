<?php
http_response_code(404);
$pageTitle = '404 - Page Not Found';

// Include path configuration if available
if (file_exists(__DIR__ . '/config/paths.php')) {
    require_once __DIR__ . '/config/paths.php';
}

// Determine base path - check if we're in admin directory
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$isAdmin = (strpos($requestUri, '/admin/') !== false || strpos($requestUri, 'admin/') !== false);
$basePath = $isAdmin ? '../' : '';

// Set base path for includes (URLs only)
if (!defined('BASE_PATH_404')) {
    define('BASE_PATH_404', $basePath);
}

// Use the defined base path or fallback
$basePath = defined('BASE_PATH_404') ? BASE_PATH_404 : (defined('BASE_PATH') ? BASE_PATH : '');

// Use absolute paths for includes to ensure they always work
$includesPath = __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR;
include $includesPath . 'content-loader.php';
include $includesPath . 'header.php';
include $includesPath . 'nav.php';
?>

<section id="404-page" class="min-h-screen flex items-center justify-center py-20 px-5">
  <div class="max-w-4xl mx-auto text-center">
    <div class="animated">
      <!-- 404 Number -->
      <div class="mb-8">
        <h1 class="text-9xl md:text-[12rem] font-bold text-carelineBlue opacity-20">
          404
        </h1>
      </div>
      
      <!-- Error Message -->
      <div class="mb-8">
        <h2 class="text-4xl md:text-5xl font-bold text-carelineBlue mb-4">
          Page Not Found
        </h2>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          Oops! The page you're looking for seems to have been misplaced or doesn't exist. 
          Don't worry, we'll help you get back on track.
        </p>
      </div>
      
      <!-- Action Buttons -->
      <div class="flex flex-col md:flex-row gap-5 justify-center items-center mb-12">
        <a
          href="<?php echo $basePath; ?>"
          class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-semibold py-4 px-8 rounded-full transition-colors duration-300"
        >
          Go to Homepage
        </a>
        <a
          href="<?php echo $basePath; ?>contact"
          class="border-2 border-carelineBlue hover:bg-carelineBlue text-carelineBlue hover:text-white font-semibold py-4 px-8 rounded-full transition-colors duration-300"
        >
          Contact Us
        </a>
      </div>
      
      <!-- Helpful Links -->
      <div class="bg-carelinePaleWhite rounded-3xl p-8">
        <h3 class="text-carelineBlue font-semibold text-xl mb-6">
          You might be looking for:
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <a
            href="<?php echo $basePath; ?>"
            class="bg-white hover:bg-carelineGreen hover:text-white p-4 rounded-xl transition-colors duration-300 text-carelineBlue font-medium"
          >
            Home
          </a>
          <a
            href="<?php echo $basePath; ?>about"
            class="bg-white hover:bg-carelineGreen hover:text-white p-4 rounded-xl transition-colors duration-300 text-carelineBlue font-medium"
          >
            About Us
          </a>
          <a
            href="<?php echo $basePath; ?>contact"
            class="bg-white hover:bg-carelineGreen hover:text-white p-4 rounded-xl transition-colors duration-300 text-carelineBlue font-medium"
          >
            Contact Us
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$includesPath = __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR;
include $includesPath . 'footer.php';
include $includesPath . 'scripts.php';
?>

