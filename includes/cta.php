<?php
// Call-to-Action Section - Reusable component
// Determine which page we're on and load appropriate CTA content
$currentPageFile = basename($_SERVER['PHP_SELF']);
$pageName = 'home'; // default

if ($currentPageFile === 'about.php') {
    $pageName = 'about';
} elseif ($currentPageFile === 'contact.php') {
    $pageName = 'contact';
}

// Load CTA content from database for current page
$ctaContent = getSectionContent($pageName, 'call_to_action');

// Fallback to home CTA if current page doesn't have one
if (empty($ctaContent) && $pageName !== 'home') {
    $ctaContent = getSectionContent('home', 'call_to_action');
}
?>
<!-- Call to Action -->
<section id="call-to-action">
  <div
    class="relative overflow-hidden bg-cover bg-center py-5 md:py-10 pb-20 md:pb-32"
    style="background-image: url('<?php echo htmlspecialchars($ctaContent['cta_image'] ?? 'images/cta image.jpg'); ?>')"
    aria-hidden="true"
  >
    <!-- 50% black overlay -->
    <div
      class="absolute inset-0 bg-gradient-to-r from-carelineBlue to-carelineGradientGreen opacity-90"
    ></div>

    <div class="relative z-10 flex flex-col h-full w-full">
      <div class="max-w-7xl mx-auto px-5 md:px-10 w-full">
        <div class="animated flex flex-col w-full md:w-1/2 space-y-5 my-auto mt-20 md:mt-32">
          <h1 class="text-5xl font-bold text-white text-center md:text-left">
            <?php echo htmlspecialchars($ctaContent['title'] ?? 'Your next delivery done right'); ?>
          </h1>
          <p class="text-white text-center md:text-left">
            <?php echo htmlspecialchars($ctaContent['description'] ?? 'Whether it\'s across town or across Malawi, we\'re here to deliver your packages with care, speed, and security because every delivery deserves attention, and every customer deserves peace of mind.'); ?>
          </p>
          <div class="flex gap-10 justify-center md:justify-start">
            <a
            class="bg-carelineGreen rounded-full py-4 text-center text-white w-42 font-semibold hover:bg-carelineBrightGreen transition-colors duration-300"
            href="contact"
            ><?php echo htmlspecialchars($ctaContent['button_text'] ?? 'Contact Us'); ?></a
          >
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

