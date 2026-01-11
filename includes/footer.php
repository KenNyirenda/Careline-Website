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
<footer>
  <div class="bg-carelineBlue p-10 py-20 w-full">
    <div class="max-w-7xl mx-auto px-5 md:px-10">
      <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 w-full">
        <div class="animated flex flex-col mx-auto md:mx-0">
          <img
            class="w-52"
            src="<?php echo $basePath; ?>images/icons/Careline logo horizontal green.svg"
            alt="careline Logo"
            loading="lazy"
          />
          <h2
            class="text-white font-semibold text-3xl mt-5 text-center max-w-2xl md:text-left"
          >
            A go to solution
          </h2>
        </div>
        <div class="bg-carelineGreen w-full h-[2px] mt-10 md:hidden"></div>
        <div class="animated flex flex-col space-y-2">
          <h2
            class="text-carelineGreen font-semibold text-xl text-center md:text-left mb-5 mt-10 md:mt-0"
          >
            Useful Links
          </h2>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="<?php echo $base; ?>"> Home </a>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="<?php echo $base; ?>about">
            About us
          </a>
          <a
            class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300"
            href="<?php echo $base; ?>about#Expertise"
          >
            Our Expertise
          </a>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="<?php echo $base; ?>#Testimonials">
            Testimonials
          </a>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="<?php echo $base; ?>contact">
            Contact Us
          </a>
        </div>
        <div class="animated flex flex-col space-y-2">
          <h2
            class="text-carelineGreen font-semibold text-xl text-center md:text-left mb-5 mt-10 md:mt-0"
          >
            Contact Us
          </h2>
          <?php
          // Load contact info from database
          if (!function_exists('getContent')) {
              include 'content-loader.php';
          }
          $contactInfo = getSectionContent('contact', 'contact_info');
          ?>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="">
            <?php echo htmlspecialchars($contactInfo['address'] ?? 'Blantyre, Malawi'); ?>
          </a>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="">
            <?php echo htmlspecialchars(($contactInfo['phone1'] ?? '+265 880 650 720') . ' | ' . ($contactInfo['phone2'] ?? '992 353 009')); ?>
          </a>
          <a class="text-white text-center md:text-left hover:text-carelineGreen transition-colors duration-300" href="mailto:<?php echo htmlspecialchars($contactInfo['email'] ?? 'Carelinecourierlogistics2gmail.com'); ?>">
            <?php echo htmlspecialchars($contactInfo['email'] ?? 'Carelinecourierlogistics2gmail.com'); ?>
          </a>
          <div class="flex mt-20 gap-5 justify-center md:justify-start">
            <a
              href="<?php echo htmlspecialchars($contactInfo['facebook_url'] ?? ''); ?>"
              class="bg-white h-10 w-10 rounded-full flex items-center justify-center transition-transform duration-300 transform hover:scale-110"
              target="_blank"
            >
              <img src="<?php echo $basePath; ?>images/icons/facebook.png" class="w-1/2" alt="Facebook" loading="lazy" />
            </a>
            <a
              href="<?php echo htmlspecialchars($contactInfo['instagram_url'] ?? ''); ?>"
              class="bg-white h-10 w-10 rounded-full flex items-center justify-center transition-transform duration-300 transform hover:scale-110"
              target="_blank"
            >
              <img src="<?php echo $basePath; ?>images/icons/instagram.png" class="w-1/2" alt="Instagram" loading="lazy" />
            </a>
            <a
              href="<?php echo htmlspecialchars($contactInfo['whatsapp_url'] ?? ''); ?>"
              class="bg-white h-10 w-10 rounded-full flex items-center justify-center transition-transform duration-300 transform hover:scale-110"
              target="_blank"
            >
              <img src="<?php echo $basePath; ?>images/icons/whatsapp.png" class="w-1/2" alt="WhatsApp" loading="lazy" />
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="bg-carelineGreen p-5 w-full text-carelineBlue text-center md:text-left">
    <div class="max-w-7xl mx-auto px-5 md:px-10">
      <div class="flex flex-col md:flex-row">
        <div class="md:w-1/2">
          <p>
            &copy; <span id="current-year"></span> Careline Courier and Logistics. All Rights Reserved.
          </p>
        </div>
        <div class="md:w-1/2 mt-5 md:mt-0">
          <p class="text-center md:text-right">
            <a class="text-carelineBlue hover:text-white hover:underline transition-all duration-300" href="">Website Powered by Renova.</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</footer>

