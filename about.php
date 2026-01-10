<?php
$pageTitle = 'About Us';
include 'includes/content-loader.php';
include 'includes/header.php';
include 'includes/nav.php';

// Load content from database
$heroContent = getSectionContent('about', 'hero');
$ourStoryContent = getSectionContent('about', 'our_story');
$missionContent = getSectionContent('about', 'mission');
$visionContent = getSectionContent('about', 'vision');
$expertiseSection = getSectionWithCards('about', 'expertise');
$valuesSection = getSectionWithCards('about', 'values');
?>

<section id="hero">
  <!-- desktop-->
  <div class="relative overflow-hidden bg-cover bg-center p-10 pb-20" style="
        background-image: url('images/close-up-delivery-person-with-parcels.jpg');
      " aria-hidden="true">
    <!-- 50% black overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10 flex flex-col h-full w-full">
      <div class="max-w-7xl mx-auto px-5 md:px-10 w-full">
        <div class="animated flex flex-col w-full space-y-5 my-auto mt-20">
          <h1 class="text-5xl font-bold text-white text-center"><?php echo getContent('about', 'hero', 'title', 'About Us'); ?></h1>
          <p class="text-white text-center"><?php echo getContent('about', 'hero', 'breadcrumb', 'Home | About Us'); ?></p>
        </div>
      </div>
      <!-- content -->
    </div>
  </div>
</section>

<section id="ourStory">
  <div class="max-w-7xl mx-auto px-5 md:px-10">
    <div class="flex w-full">
      <div class="animated flex flex-col items-center md:items-start flex-1 my-20 justify-center">
        <div class="md:justify-end md:ml-auto justify-center">
          <div class="py-3 border-2 border-carelineGreen w-34 rounded-full justify-center mb-5 flex mx-auto md:mx-0">
            <h3 class="text-carelineBlue text-center font-semibold">
              <?php echo getContent('about', 'our_story', 'section_title', 'Our Story'); ?>
            </h3>
          </div>
          <h2 class="text-carelineBlue font-semibold text-center md:text-left text-3xl mb-5 md:max-w-[500px]">
            <?php echo getContent('about', 'our_story', 'heading', 'Founded to fix the flaws in everyday delivery'); ?>
          </h2>
          <p class="md:max-w-[500px] mb-5 text-center md:text-left">
            <?php echo getContent('about', 'our_story', 'description', 'Careline Courier and Logistics is a Malawian delivery company founded in 2025 to solve everyday frustrations in the logistics industry—missing items, damaged goods, and unreliable service. We\'re here to change that. We specialize in secure, efficient, and customer-focused delivery solutions for individuals and businesses. Whether it\'s a single parcel or a bulk shipment, we treat every item with care and urgency.'); ?>
          </p>
        </div>
      </div>
      <div class="animated hidden flex-1 md:flex my-20 ml-10">
        <div
          class="bg-carelinePaleWhite h-full w-full md:max-w-[450px] rounded-3xl flex justify-center object-cover overflow-hidden">
          <img src="images/2.png" alt="" class=" object-cover" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>
<section id="Vision and Mission">
  <div class="bg-carelineGreen">
    <div class="max-w-7xl mx-auto px-5 md:px-10">
      <div class="flex flex-col md:flex-row">
        <div class="flex md:w-1/2 flex-col md:flex-row">
          <div class="md:flex-1 flex md:mt-10 mt-20 md:mt-20 md:mb-20 md:ml-10 md:justify-end justify-center">
            <div
              class="flex bg-carelinePaleWhite h-52 md:h-full w-full md:max-w-[200px] rounded-3xl mx-auto overflow-hidden">
              <img src="images/5.png" alt="" class=" object-cover w-full" loading="lazy">
            </div>
          </div>
        </div>
        <div class="flex flex-col items-center md:items-start md:flex-1 md:mb-20 mt-10 md:mt-20 md:pl-0 md:-ml-20">
          <div>
            <h2 class="text-carelineBlue text-center md:text-left font-semibold text-3xl mb-5 md:max-w-[500px]">
              <?php echo getContent('about', 'mission', 'heading', 'Mission'); ?>
            </h2>
            <p class="md:max-w-[500px] mb-5 text-center md:text-left px-5 md:px-0">
              <?php echo getContent('about', 'mission', 'description', 'To provide reliable, secure, and efficient delivery services that prioritize the safety of your packages. We are committed to minimizing the risk of loss and damage, ensuring peace of mind for both individual customers and businesses.'); ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-5 md:px-10">
      <div class="flex w-full flex-col-reverse md:flex-row">
        <div class="flex flex-col items-center md:items-start md:flex-2 md:mb-20 mt-10 md:mt-20">
          <div class="md:justify-end md:ml-auto">
            <h2 class="text-carelineBlue text-center md:text-left font-semibold text-3xl mt-0 mb-5 md:max-w-[500px]">
              <?php echo getContent('about', 'vision', 'heading', 'Vision'); ?>
            </h2>
            <p class="md:max-w-[500px] mb-20 md:mb-5 text-center md:text-left">
              <?php echo getContent('about', 'vision', 'description', 'To redefine the courier and logistics experience by setting new standards for security and care in the handling of packages. We aspire to become the go-to solution for customers who value their belongings and seek assurance that their items will arrive safely and on time.'); ?>
            </p>
          </div>
        </div>
        <div class="md:flex-1 flex mt-10 md:mt-20 md:mb-20 md:ml-10">
          <div
            class="flex bg-carelinePaleWhite h-52 md:h-full w-full md:max-w-[200px] rounded-3xl overflow-hidden object-cover">
            <img src="images/3.png" alt="" class=" object-cover w-full" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="Expertise">
  <div class="bg-carelinePaleWhite py-20 px-5 flex flex-col">
    <div class="max-w-7xl mx-auto w-full">
      <div class="items-center mx-auto animated">
        <div class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto">
          <h3 class="text-carelineBlue text-center font-semibold">
            <?php echo isset($expertiseSection['content_data']['section_title']) ? htmlspecialchars($expertiseSection['content_data']['section_title']) : 'Our Expertise'; ?>
          </h3>
        </div>
        <h2 class="text-carelineBlue font-semibold text-3xl mb-10 text-center max-w-2xl mx-auto">
          <?php echo isset($expertiseSection['content_data']['heading']) ? htmlspecialchars($expertiseSection['content_data']['heading']) : 'What we believe is how we deliver'; ?>
        </h2>
      </div>
      <div class="justify-center mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 max-w-[1000px] gap-10 items-start">
      <?php 
      $expertiseCards = [];
      if ($expertiseSection && isset($expertiseSection['cards'])) {
          $expertiseCards = $expertiseSection['cards'];
      }
      
      // If no cards in database, use default
      if (empty($expertiseCards)) {
          $expertiseCards = [
              ['card_title' => 'Local Courier', 'card_description' => 'Ideal for individuals and small businesses, our courier service handles parcels of all sizes with care and urgency. From same-day drop-offs to scheduled pickups, we make local delivery simple and reliable.', 'card_image' => 'images/6.png', 'card_link' => ''],
              ['card_title' => 'Business Logistics', 'card_description' => 'We support companies with scheduled pickups, bulk deliveries, and tailored logistics plans. Whether you\'re distributing products, documents, or supplies, we ensure your operations run smoothly and on time.', 'card_image' => 'images/8.png', 'card_link' => ''],
              ['card_title' => 'Moving Services', 'card_description' => 'Whether you\'re moving homes, offices, or equipment, our team ensures safe packing, careful handling, and timely transport. We make moving stress-free—so you can focus on settling in.', 'card_image' => 'images/7.png', 'card_link' => '']
          ];
      }
      
      foreach ($expertiseCards as $card): 
      ?>
      <div class="animated">
        <div class="bg-carelineBlue p-5 flex flex-col rounded-3xl md:max-w-[300px] h-full">
          <div class="flex items-left">
            <div class="bg-carelineGreen w-12 h-12 rounded-full flex justify-center items-center">
              <?php 
              // Use card_link for icon if available, otherwise use a default icon
              $iconPath = !empty($card['card_link']) ? $card['card_link'] : 'images/icons/fast-delivery.png';
              ?>
              <img src="<?php echo htmlspecialchars($iconPath); ?>" class="w-2/3" alt="<?php echo htmlspecialchars($card['card_title'] ?? 'Icon'); ?>" loading="lazy" />
            </div>
          </div>
          <div class="flex-1">
            <h3 class="text-carelineGreen font-semibold mt-5">
              <?php echo htmlspecialchars($card['card_title'] ?? 'Service'); ?>
            </h3>
            <p class="text-white mt-5 text-justify" style="
                  -webkit-text-align-last: left;
                  text-align-last: left;
                  text-justify: inter-word;
                ">
              <?php echo htmlspecialchars($card['card_description'] ?? ''); ?>
            </p>
          </div>
          <?php if (!empty($card['card_image'])): ?>
          <div class="mt-5 w-full bg-carelinePaleWhite rounded-2xl overflow-hidden">
            <img src="<?php echo htmlspecialchars($card['card_image']); ?>" alt="<?php echo htmlspecialchars($card['card_title'] ?? ''); ?>" class="object-cover w-full h-auto" loading="lazy">
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section id="Values">
  <div class="py-20 px-5 flex flex-col">
    <div class="max-w-7xl mx-auto w-full">
      <div class="items-center mx-auto animated">
        <div class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto">
          <h3 class="text-carelineBlue text-center font-semibold">
            <?php echo isset($valuesSection['content_data']['section_title']) ? htmlspecialchars($valuesSection['content_data']['section_title']) : 'Our Values'; ?>
          </h3>
        </div>
        <h2 class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl mx-auto">
          <?php echo isset($valuesSection['content_data']['heading']) ? htmlspecialchars($valuesSection['content_data']['heading']) : 'What we believe is how we deliver'; ?>
        </h2>
      </div>
      <div class="justify-center mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 max-w-[1000px] gap-10">
      <?php 
      $valuesCards = [];
      if ($valuesSection && isset($valuesSection['cards'])) {
          $valuesCards = $valuesSection['cards'];
      }
      
      // If no cards in database, use default
      if (empty($valuesCards)) {
          $valuesCards = [
              ['card_title' => 'Reliability', 'card_description' => 'Commitment to timely and dependable delivery service.', 'card_image' => 'images/icons/validation (1).png', 'card_link' => ''],
              ['card_title' => 'Security', 'card_description' => 'Prioritizing the safety and protection of packages.', 'card_image' => 'images/icons/shield.png', 'card_link' => ''],
              ['card_title' => 'Customer Focus', 'card_description' => 'Ensuring a superior experience by addressing customer needs.', 'card_image' => 'images/icons/targets.png', 'card_link' => ''],
              ['card_title' => 'Innovation', 'card_description' => 'Leveraging advanced technology to enhance service quality.', 'card_image' => 'images/icons/idea.png', 'card_link' => ''],
              ['card_title' => 'Excellence', 'card_description' => 'Striving for high standards in every aspect of service delivery.', 'card_image' => 'images/icons/validation (1).png', 'card_link' => '']
          ];
      }
      
      foreach ($valuesCards as $card): 
      ?>
      <div class="animated flex flex-col md:flex-row mt-5 gap-5 justify-center">
        <div class="border-2 border-carelineGreen group hover:border-carelineBlue transition-colors duration-300 p-5 flex flex-col rounded-3xl md:max-w-[250px]">
          <div class="flex items-left">
            <div class="bg-carelineGreen group-hover:bg-carelineBlue transition-colors duration-300 w-12 h-12 rounded-full flex justify-center items-center">
              <?php if (!empty($card['card_image'])): ?>
              <img src="<?php echo htmlspecialchars($card['card_image']); ?>" class="w-2/3" alt="<?php echo htmlspecialchars($card['card_title'] ?? ''); ?>" loading="lazy" />
              <?php else: ?>
              <img src="images/icons/validation (1).png" class="w-2/3" alt="" loading="lazy" />
              <?php endif; ?>
            </div>
          </div>
          <div>
            <h3 class="text-carelineBlue font-semibold mt-5">
              <?php echo htmlspecialchars($card['card_title'] ?? 'Value'); ?>
            </h3>
            <p class="mt-5 text-justify" style="
                  -webkit-text-align-last: left;
                  text-align-last: left;
                  text-justify: inter-word;
                ">
              <?php echo htmlspecialchars($card['card_description'] ?? ''); ?>
            </p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/cta.php'; ?>

<?php
include 'includes/footer.php';
include 'includes/scripts.php';
?>

