<?php
$pageTitle = 'Home';
$includeCarousel = true;
include 'includes/content-loader.php';
include 'includes/header.php';
include 'includes/nav.php';

// Load content from database
$heroContent = getSectionContent('home', 'hero');
$aboutContent = getSectionContent('home', 'about');
$whyChooseUsContent = getSectionContent('home', 'why_choose_us');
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
      <!-- content -->
    </div>
  </div>
</section>
<!-- About -->
<section id="about" class="flex">
  <div class=" w-1/2 hidden md:flex px-5 md:px-10 justify-end">
    <div class="flex my-20 justify-end mr-10 animated">
      <div
        class="bg-carelinePaleWhite h-full w-48 rounded-3xl hidden lg:flex overflow-hidden"
      >
        <img src="images/black-female-courier-carrying-packages-looking-delivery-address-city.jpg" alt="Female courier looking at delivery address" class="object-cover w-full h-full">
      </div>
      <div class="flex flex-col h-full ml-6">
        <div
          class="bg-carelinePaleWhite h-5/12 w-48 rounded-3xl mb-6 overflow-hidden"
        ><img src="images/close-up-delivery-person-giving-parcel-client.jpg" class="object-cover w-full h-full" alt=""></div>
        <div class="bg-carelinePaleWhite h-6/12 w-48 rounded-3xl overflow-hidden">
          <img src="images/1.png" class="object-cover w-full h-full" alt=""></div>
        </div>
      </div>
    </div>
    <div
      class="animated w-full flex flex-col justify-center items-center min-h-screen md:min-h-0 md:items-start md:justify-start md:w-1/2 -my-36 md:my-20 mx-auto md:ml-10"
    >
      <div
        class="py-3 border-2 border-carelineGreen w-34 rounded-full justify-center mb-5"
      >
            <h3 class="text-carelineBlue text-center font-semibold">
              <?php echo getContent('home', 'about', 'section_title', 'About Us'); ?>
            </h3>
          </div>
          <h2 class="text-carelineBlue font-semibold text-3xl mb-5">
            <?php echo getContent('home', 'about', 'heading', 'Company Overview'); ?>
          </h2>
          <p class="md:max-w-[500px] mb-5 text-center md:text-left">
            <?php echo getContent('home', 'about', 'description', 'At careline courier and logistics, we are committed to redefining the way goods move. Established to meet the growing demand for fast, secure and dependable courier and logistics solutions, we provide a full range of delivery services designed to support individuals, businesses and large organisations.'); ?>
          </p>
      <a
        class="bg-carelineBlue rounded-full py-4 px-10 text-center text-white w-54 font-semibold hover:bg-carelineGreen transition-colors duration-300"
        href="about.php#Expertise"
        >Explore services</a
      >
    </div>
  </div>
</section>
<!-- Why Choose Us -->
<section id="why choose us">
  <div class="bg-carelinePaleWhite py-20 px-5 flex flex-col">
    <div class="items-center mx-auto animated">
      <div
        class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto"
      >
            <h3 class="text-carelineBlue text-center font-semibold">
              <?php echo getContent('home', 'why_choose_us', 'section_title', 'Why Choose us'); ?>
            </h3>
          </div>
          <h2
            class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl"
          >
            <?php echo getContent('home', 'why_choose_us', 'heading', 'We don\'t just deliver. We protect, care, and exceed expectations.'); ?>
          </h2>
    </div>
    <!--card 1-->
    <div class="flex flex-col md:flex-row mt-5 gap-5 justify-center">
      <div class="animated bg-carelineBlue p-5 flex flex-col rounded-3xl md:max-w-[300px] group hover:bg-carelineGreen transition-colors duration-300"
      >
        <div class="flex items-center">
          <div class="bg-carelinePaleWhite w-12 h-12 rounded-full flex items-center justify-center relative">
            <img src="images/icons/validation.png" class="w-2/3 absolute opacity-100 group-hover:opacity-0 transition-opacity duration-300" alt="Reliable Delivery Icon">
            <img src="images/icons/validation (1).png" class="w-2/3 absolute opacity-0 group-hover:opacity-100 transition-opacity duration-300" alt="Reliable Delivery Icon">
          </div>
          <h3 class="ml-5 text-white group-hover:text-carelineBlue font-semibold transition-colors duration-300">Reliable Delivery</h3>
        </div>
        <p class="text-white group-hover:text-carelineBlue mt-5 transition-colors duration-300">
          We ensure your packages arrive on time, every time,no excuses, no
          delays.
        </p>
      </div>
      <!--card 2-->
      <div
        class="animated bg-carelineGreen p-5 flex flex-col rounded-3xl md:max-w-[300px] group hover:bg-carelineBlue transition-colors duration-300"
      >
        <div class="flex items-center">
          <div class="bg-carelinePaleWhite w-12 h-12 rounded-full flex items-center justify-center relative">
            <img src="images/icons/shield.png" class="w-2/3 absolute opacity-100 group-hover:opacity-0 transition-opacity duration-300" alt="Secure Handling Icon">
            <img src="images/icons/shield-green.png" class="w-2/3 absolute opacity-0 group-hover:opacity-100 transition-opacity duration-300" alt="Secure Handling Icon">
          </div>
          <h3 class="ml-5 text-carelineBlue group-hover:text-white font-semibold transition-colors duration-300">Secure Handling</h3>
        </div>
        <p class="text-carelineBlue group-hover:text-white mt-5 transition-colors duration-300">
          Every item is treated with care, using tamper-proof packaging and
          safe transit protocols.
        </p>
      </div>
      <!--card 3-->
      <div
        class="animated bg-carelineBlue p-5 flex flex-col rounded-3xl md:max-w-[300px] group hover:bg-carelineGreen transition-colors duration-300"
      >
        <div class="flex items-center">
          <div class="bg-carelinePaleWhite w-12 h-12 rounded-full flex items-center justify-center relative">
            <img src="images/icons/customer-service.png" class="w-2/3 absolute opacity-100 group-hover:opacity-0 transition-opacity duration-300" alt="Reliable Delivery Icon">
            <img src="images/icons/customer-service-white.png" class="w-2/3 absolute opacity-0 group-hover:opacity-100 transition-opacity duration-300" alt="Reliable Delivery Icon">
          </div>
          <h3 class="ml-5 text-white font-semibold group-hover:text-carelineBlue transition-colors duration-300">
            Customer Centric Service
          </h3>
        </div>
        <p class="text-white group-hover:text-carelineBlue mt-5 transition-colors duration-300">
          Our support team is always ready to assist, making your experience
          smooth and stress-free.
        </p>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/cta.php'; ?>
<section id="Testimonials">
  <div class="py-20 px-5 flex flex-col">
    <div class="items-center mx-auto animated">
      <div
        class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto"
      >
            <h3 class="text-carelineBlue text-center font-semibold">
              <?php echo isset($testimonialsSection['content_data']['section_title']) ? htmlspecialchars($testimonialsSection['content_data']['section_title']) : 'Testimonials'; ?>
            </h3>
          </div>
          <h2
            class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl"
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
                  <div class="bg-carelinePaleWhite w-12 h-12 rounded-full"></div>
                  <div class="flex flex-col ml-5">
                    <p class="text-white font-semibold"><?php echo htmlspecialchars($card['card_title'] ?? 'Yohane Makolo'); ?></p>
                    <p class="text-white text-[12px]"><?php echo htmlspecialchars($card['card_description'] ?? 'CEO, Lilongwe Water Board'); ?></p>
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
</section>

<?php
include 'includes/footer.php';
include 'includes/scripts.php';
?>

