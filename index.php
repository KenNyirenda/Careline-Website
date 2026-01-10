<?php
$pageTitle = 'Home';
$includeCarousel = true;
include 'includes/content-loader.php';
include 'includes/header.php';
include 'includes/nav.php';

// Load content from database
$heroContent = getSectionContent('home', 'hero');
$aboutContent = getSectionContent('home', 'about');
$whyChooseUsSection = getSectionWithCards('home', 'why_choose_us');
$ctaContent = getSectionContent('home', 'call_to_action');
$testimonialsSection = getSectionWithCards('home', 'testimonials');
?>

<!-- Hero -->
<section id="hero">
  <!--Desktop-->
  <div
    class="hidden md:flex relative overflow-hidden bg-cover bg-center p-10 pb-40"
    style="background-image: url('<?php echo getContent('home', 'hero', 'hero_image_desktop', 'images/hero.jpg'); ?>')"
    aria-hidden="true"
  >
    <!-- 50% black overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10 flex flex-col h-full w-full">
      <div class="max-w-7xl mx-auto px-5 md:px-10 w-full">
        <div
          class="animated flex flex-col w-full md:w-1/2 space-y-5 my-auto mt-28 md:mt-40"
        >
          <h1 class="text-5xl font-bold text-white text-center md:text-left">
            <?php echo getContent('home', 'hero', 'title', 'Secure. Reliable. Delivered, with peace of mind.'); ?>
          </h1>
          <p class="text-white text-center md:text-left">
            <?php echo getContent('home', 'hero', 'subtitle', 'Experience delivery redefined,where security meets speed, and your peace of mind is guaranteed.'); ?>
          </p>
          <div
            class="flex flex-col md:flex-row md:gap-10 justify-center md:justify-start"
          >
            <a
              class="bg-carelineGreen md:mb-0 mb-5 py-4 px-6 rounded-[10px] text-white font-semibold text-center hover:bg-carelineBrightGreen transition-colors duration-300"
              href="contact.php"
              >Book a delivery</a
            >
            <a
              class="border-2 border-carelineGreen py-4 px-6 rounded-[10px] text-white font-semibold text-center hover:bg-carelineGreen transition-colors duration-300"
              href="contact.php"
              >Send a Parcel</a
            >
          </div>
        </div>
      </div>
      <!-- content -->
    </div>
  </div>
  <!--Mobile-->
  <div
    class="md:hidden relative overflow-hidden bg-cover bg-center p-10 pb-40"
    style="background-image: url('<?php echo getContent('home', 'hero', 'hero_image_mobile', 'images/generate_a_high-quality_realistic.png'); ?>')"
    aria-hidden="true"
  >
    <!-- 50% black overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10 flex flex-col h-full w-full">
      <div class="max-w-7xl mx-auto px-5 md:px-10 w-full">
        <div
          class="animated flex flex-col w-full md:w-1/2 space-y-5 my-auto mt-28 md:mt-40"
        >
          <h1 class="text-5xl font-bold text-white text-center md:text-left">
            <?php echo getContent('home', 'hero', 'title', 'Secure. Reliable. Delivered, with peace of mind.'); ?>
          </h1>
          <p class="text-white text-center md:text-left">
            <?php echo getContent('home', 'hero', 'subtitle', 'Experience delivery redefined,where security meets speed, and your peace of mind is guaranteed.'); ?>
          </p>
          <div
            class="flex flex-col md:flex-row md:gap-10 justify-center md:justify-start"
          >
            <a
              class="bg-carelineGreen md:mb-0 mb-5 py-4 px-6 rounded-[10px] text-white font-semibold text-center hover:bg-carelineBrightGreen transition-colors duration-300"
              href="contact.php"
              >Book a delivery</a
            >
            <a
              class="border-2 border-carelineGreen py-4 px-6 rounded-[10px] text-white font-semibold text-center hover:bg-carelineGreen transition-colors duration-300"
              href="contact.php"
              >Send a Parcel</a
            >
          </div>
        </div>
      </div>
      <!-- content -->
    </div>
  </div>
</section>
<!-- About -->
<section id="about">
  <div class="max-w-7xl mx-auto px-5 md:px-10">
    <div class="flex flex-col md:flex-row">
      <div class="w-full md:w-1/2 hidden md:flex justify-end">
        <div class="flex my-20 justify-end mr-10 animated">
          <div
            class="bg-carelinePaleWhite h-full w-48 rounded-3xl hidden lg:flex overflow-hidden"
          >
            <img src="images/black-female-courier-carrying-packages-looking-delivery-address-city.jpg" alt="Female courier looking at delivery address" class="object-cover w-full h-full" loading="lazy">
          </div>
          <div class="flex flex-col h-full ml-6">
            <div
              class="bg-carelinePaleWhite h-5/12 w-48 rounded-3xl mb-6 overflow-hidden"
            ><img src="images/close-up-delivery-person-giving-parcel-client.jpg" class="object-cover w-full h-full" alt="" loading="lazy"></div>
            <div class="bg-carelinePaleWhite h-6/12 w-48 rounded-3xl overflow-hidden">
              <img src="images/1.png" class="object-cover w-full h-full" alt="" loading="lazy"></div>
            </div>
          </div>
        </div>
        <div
          class="animated w-full flex flex-col justify-center items-center py-10 md:py-0 md:min-h-0 md:items-start md:justify-start md:w-1/2 md:my-20 mx-auto md:ml-10"
        >
          <div
            class="py-3 border-2 border-carelineGreen w-34 rounded-full justify-center mb-5"
          >
                <h3 class="text-carelineBlue text-center font-semibold">
                  <?php echo getContent('home', 'about', 'section_title', 'About Us'); ?>
                </h3>
              </div>
              <h2 class="text-carelineBlue font-semibold text-3xl mb-5 text-center md:text-left">
                <?php echo getContent('home', 'about', 'heading', 'Company Overview'); ?>
              </h2>
              <p class="max-w-[500px] mb-5 text-center md:text-left">
                <?php echo getContent('home', 'about', 'description', 'At careline courier and logistics, we are committed to redefining the way goods move. Established to meet the growing demand for fast, secure and dependable courier and logistics solutions, we provide a full range of delivery services designed to support individuals, businesses and large organisations.'); ?>
              </p>
          <a
            class="bg-carelineBlue rounded-full py-4 px-10 text-center text-white w-54 font-semibold hover:bg-carelineGreen transition-colors duration-300"
            href="about.php#Expertise"
            >Explore services</a
          >
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Why Choose Us -->
<section id="why choose us">
  <div class="bg-carelinePaleWhite py-20 px-5 flex flex-col">
    <div class="max-w-7xl mx-auto w-full">
      <div class="items-center mx-auto animated">
        <div
          class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto"
        >
              <h3 class="text-carelineBlue text-center font-semibold">
                <?php echo isset($whyChooseUsSection['content_data']['section_title']) ? htmlspecialchars($whyChooseUsSection['content_data']['section_title']) : 'Why Choose us'; ?>
              </h3>
            </div>
            <h2
              class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl mx-auto"
            >
              <?php echo isset($whyChooseUsSection['content_data']['heading']) ? htmlspecialchars($whyChooseUsSection['content_data']['heading']) : 'We don\'t just deliver. We protect, care, and exceed expectations.'; ?>
            </h2>
      </div>
      <!-- Cards from Database -->
      <div class="flex flex-col md:flex-row mt-5 gap-5 justify-center">
      <?php 
      $whyChooseUsCards = [];
      if ($whyChooseUsSection && isset($whyChooseUsSection['cards'])) {
          $whyChooseUsCards = $whyChooseUsSection['cards'];
      }
      
      // If no cards in database, use default
      if (empty($whyChooseUsCards)) {
          $whyChooseUsCards = [
              ['card_title' => 'Reliable Delivery', 'card_description' => 'We ensure your packages arrive on time, every time,no excuses, no delays.', 'card_image' => 'images/icons/validation.png'],
              ['card_title' => 'Secure Handling', 'card_description' => 'Every item is treated with care, using tamper-proof packaging and safe transit protocols.', 'card_image' => 'images/icons/shield.png'],
              ['card_title' => 'Customer Centric Service', 'card_description' => 'Our support team is always ready to assist, making your experience smooth and stress-free.', 'card_image' => 'images/icons/customer-service.png']
          ];
      }
      
      $cardIndex = 0;
      foreach ($whyChooseUsCards as $card): 
          // Alternate background colors
          $isEven = ($cardIndex % 2 === 0);
          $bgColor = $isEven ? 'bg-carelineBlue' : 'bg-carelineGreen';
          $hoverBgColor = $isEven ? 'hover:bg-carelineGreen' : 'hover:bg-carelineBlue';
          $textColor = $isEven ? 'text-white' : 'text-carelineBlue';
          $hoverTextColor = $isEven ? 'group-hover:text-carelineBlue' : 'group-hover:text-white';
          
          // Get hover image (if card_link contains hover image path, otherwise derive from main image)
          $mainImage = $card['card_image'] ?? '';
          $hoverImage = '';
          if (!empty($mainImage)) {
              $pathInfo = pathinfo($mainImage);
              $dirname = $pathInfo['dirname'];
              $filename = $pathInfo['filename'];
              $extension = $pathInfo['extension'];
              
              // Try multiple hover image patterns
              $hoverImagePatterns = [
                  $dirname . '/' . $filename . ' (1).' . $extension,  // validation.png -> validation (1).png
                  $dirname . '/' . $filename . '-green.' . $extension, // shield.png -> shield-green.png
                  $dirname . '/' . $filename . '-white.' . $extension  // customer-service.png -> customer-service-white.png
              ];
              
              // Check each pattern until we find an existing file
              foreach ($hoverImagePatterns as $pattern) {
                  if (file_exists($pattern)) {
                      $hoverImage = $pattern;
                      break;
                  }
              }
              
              // If no hover image found, use main image
              if (empty($hoverImage)) {
                  $hoverImage = $mainImage;
              }
          }
          
          $cardIndex++;
      ?>
      <div class="animated <?php echo $bgColor; ?> <?php echo $hoverBgColor; ?> p-5 flex flex-col rounded-3xl md:max-w-[300px] group transition-colors duration-300">
        <div class="flex items-center">
          <div class="bg-carelinePaleWhite w-12 h-12 rounded-full flex items-center justify-center relative">
            <?php if (!empty($mainImage)): ?>
              <img src="<?php echo htmlspecialchars($mainImage); ?>" class="w-2/3 absolute opacity-100 group-hover:opacity-0 transition-opacity duration-300" alt="<?php echo htmlspecialchars($card['card_title'] ?? 'Icon'); ?>" loading="lazy">
              <img src="<?php echo htmlspecialchars($hoverImage); ?>" class="w-2/3 absolute opacity-0 group-hover:opacity-100 transition-opacity duration-300" alt="<?php echo htmlspecialchars($card['card_title'] ?? 'Icon'); ?>" loading="lazy">
            <?php else: ?>
              <div class="w-2/3 h-2/3 bg-carelineBlue rounded-full"></div>
            <?php endif; ?>
          </div>
          <h3 class="ml-5 <?php echo $textColor; ?> <?php echo $hoverTextColor; ?> font-semibold transition-colors duration-300">
            <?php echo htmlspecialchars($card['card_title'] ?? 'Feature'); ?>
          </h3>
        </div>
        <p class="<?php echo $textColor; ?> <?php echo $hoverTextColor; ?> mt-5 transition-colors duration-300">
          <?php echo htmlspecialchars($card['card_description'] ?? ''); ?>
        </p>
      </div>
      <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/cta.php'; ?>
<section id="Testimonials">
  <div class="py-20 px-5 flex flex-col">
    <div class="max-w-7xl mx-auto w-full">
      <div class="items-center mx-auto animated">
        <div
          class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto"
        >
              <h3 class="text-carelineBlue text-center font-semibold">
                <?php echo isset($testimonialsSection['content_data']['section_title']) ? htmlspecialchars($testimonialsSection['content_data']['section_title']) : 'Testimonials'; ?>
              </h3>
            </div>
            <h2
              class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl mx-auto"
            >
              <?php echo isset($testimonialsSection['content_data']['heading']) ? htmlspecialchars($testimonialsSection['content_data']['heading']) : 'What our clients say about us'; ?>
            </h2>
      </div>
      <!-- Carousel Container -->
      <div class="relative mt-5 w-full">
      <div id="testimonial-carousel-wrapper" class="overflow-hidden w-full">
            <div id="testimonial-carousel" class="flex transition-transform duration-500 ease-in-out gap-5 justify-center md:justify-start">
              <?php 
              $testimonialCards = [];
              if ($testimonialsSection && isset($testimonialsSection['cards'])) {
                  $testimonialCards = $testimonialsSection['cards'];
              }
              
              // If no cards in database, use default
              if (empty($testimonialCards)) {
                  $testimonialCards = [
                      ['card_title' => 'Yohane Makolo', 'card_description' => 'They ensure your packages arrive on time, every time,no excuses, no delays.', 'card_image' => ''],
                      ['card_title' => 'Yohane Makolo', 'card_description' => 'They ensure your packages arrive on time, every time,no excuses, no delays.', 'card_image' => ''],
                      ['card_title' => 'Yohane Makolo', 'card_description' => 'They ensure your packages arrive on time, every time,no excuses, no delays.', 'card_image' => '']
                  ];
              }
              
              foreach ($testimonialCards as $card): 
              ?>
              <div class="testimonial-card bg-carelineGreen p-5 flex flex-col rounded-3xl md:max-w-[400px] flex-shrink-0">
                <div class="flex items-center">
                  <?php if (!empty($card['card_image'])): ?>
                    <img src="<?php echo htmlspecialchars($card['card_image']); ?>" alt="<?php echo htmlspecialchars($card['card_title'] ?? 'Customer'); ?>" class="w-12 h-12 rounded-full object-cover" loading="lazy">
                  <?php else: ?>
                    <div class="bg-carelinePaleWhite w-12 h-12 rounded-full"></div>
                  <?php endif; ?>
                  <div class="flex flex-col ml-5">
                    <p class="text-white font-semibold"><?php echo htmlspecialchars($card['card_title'] ?? 'Yohane Makolo'); ?></p>
                    <p class="text-white text-[12px]"><?php echo htmlspecialchars($card['card_link'] ?? 'CEO, Lilongwe Water Board'); ?></p>
                  </div>
                </div>
                <p class="text-white mt-5">
                  <?php echo htmlspecialchars($card['card_description'] ?? 'They ensure your packages arrive on time, every time,no excuses, no delays.'); ?>
                </p>
              </div>
              <?php endforeach; ?>
            </div>
      </div>
      <!-- Navigation Dots (dynamically generated) -->
      <div id="carousel-dots" class="flex justify-center gap-2 mt-5">
        <!-- Dots will be generated by JavaScript -->
      </div>
      </div>
    </div>
  </div>
</section>

<?php
include 'includes/footer.php';
include 'includes/scripts.php';
?>

