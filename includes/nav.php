<?php
// Get current page name for active link highlighting
// Handle clean URLs - get from REQUEST_URI instead of SCRIPT_NAME
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$currentPage = basename($scriptName, '.php');

// Handle clean URLs - check REQUEST_URI for page name
if (preg_match('#/(about|contact|home|index\.php)?$#', $requestUri, $matches)) {
    $pageFromUri = $matches[1] ?? '';
    if ($pageFromUri === 'about') {
        $currentPage = 'about';
    } elseif ($pageFromUri === 'contact') {
        $currentPage = 'contact';
    } elseif ($pageFromUri === 'home' || $pageFromUri === '' || $scriptName === 'index.php') {
        $currentPage = 'index';
    }
}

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

<!-- Navigation -->
<section id="nav" class="">
  <div id="navbar" class="bg-white py-5 fixed top-0 left-0 right-0 z-50 transition-shadow duration-300">
    <div class="max-w-7xl mx-auto px-5 md:px-10 w-full">
      <nav class="relative flex text-carelineBlue items-center h-full">
        <div class="flex-1 flex items-center justify-start">
          <a href="<?php echo $basePath ? $basePath : '/'; ?>" class="flex items-center">
            <img
              class="w-40"
              src="<?php echo $basePath; ?>images/icons/Careline logo horizontal blue.svg"
              alt="Careline Logo"
              fetchpriority="high"
            />
          </a>
        </div>
        <div class="hidden md:flex flex-3 justify-center mx-20">
          <div class="flex gap-10">
            <a href="<?php echo $basePath ? $basePath : '/'; ?>" class="hover:text-carelineGreen transition-colors duration-300 <?php echo ($currentPage == 'index' || $currentPage == 'home') ? 'text-carelineGreen' : ''; ?>">Home</a>
            <a href="<?php echo $basePath; ?>about" class="hover:text-carelineGreen transition-colors duration-300 <?php echo ($currentPage == 'about') ? 'text-carelineGreen' : ''; ?>">About Us</a>
            <a href="<?php echo $basePath; ?>about#Expertise" class="hover:text-carelineGreen transition-colors duration-300">Our Expertise</a>
            <a href="<?php echo $basePath ? $basePath : '/'; ?>#Testimonials" class="hover:text-carelineGreen transition-colors duration-300">Testimonials</a>
            <a href="<?php echo $basePath; ?>contact" class="hover:text-carelineGreen transition-colors duration-300 <?php echo ($currentPage == 'contact') ? 'text-carelineGreen' : ''; ?>">Contact Us</a>
          </div>
        </div>
        <div class="flex-1 md:flex justify-end hidden">
          <button
            class="bg-carelineBlue hover:bg-carelineGreen rounded-full py-3 px-10 font-semibold transition-colors duration-300 text-white"
          >
            <a href="<?php echo $basePath; ?>contact#Form">Track Parcel</a>
          </button>
        </div>
        <div class="flex items-center justify-end md:hidden">
          <button id="menu-btn" class="hamburger focus:outline-none">
            <span class="hamburger-top"></span>
            <span class="hamburger-middle"></span>
            <span class="hamburger-bottom"></span>
          </button>
        </div>
        <div class="md:hidden">
          <div
            id="menu"
            class="absolute flex-col items-center hidden self-end py-8 bg-white sm:w-auto sm:self-center left-6 right-6 top-full mt-5 drop-shadow-md text-carelineBlue"
          >
            <a href="<?php echo $basePath ? $basePath : '/'; ?>" class="mb-5 text-carelineBlue">Home</a>
            <a href="<?php echo $basePath; ?>about" class="mb-5 text-carelineBlue">About Us</a>
            <a href="<?php echo $basePath; ?>about#Expertise" class="mb-5 text-carelineBlue">Our Expertise</a>
            <a href="<?php echo $basePath ? $basePath : '/'; ?>#Testimonials" class="mb-5 text-carelineBlue">Testimonials</a>
            <a href="<?php echo $basePath; ?>contact" class="mb-5 text-carelineBlue">Contact Us</a>
            <a
              href="<?php echo $basePath; ?>contact#Form"
              class="mb-5 bg-carelineBlue rounded-full p-5 py-3 text-carelineGreen"
              >Track Parcel</a
            >
          </div>
        </div>
      </nav>
    </div>
  </div>
  <!-- spacer equal to header height to avoid overlap -->
  <div class="h-16"></div>
</section>

