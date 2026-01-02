<footer>
  <div
    class="bg-carelineBlue p-10 py-20 grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 w-full"
  >
    <div class="animated flex flex-col mx-auto md:mx-0">
      <img
        class="w-52"
        src="images/icons/Careline logo horizontal green.svg"
        alt="careline Logo"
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
      <a class="text-white text-center md:text-left" href="index.php"> Home </a>
      <a class="text-white text-center md:text-left" href="about.php">
        About us
      </a>
      <a
        class="text-white text-center md:text-left"
        href="about.php#Expertise"
      >
        Our Expertise
      </a>
      <a class="text-white text-center md:text-left" href="index.php#Testimonials">
        Testimonials
      </a>
      <a class="text-white text-center md:text-left" href="contact.php">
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
      <a class="text-white text-center md:text-left" href="">
        <?php echo htmlspecialchars($contactInfo['address'] ?? 'Blantyre, Malawi'); ?>
      </a>
      <a class="text-white text-center md:text-left" href="">
        <?php echo htmlspecialchars(($contactInfo['phone1'] ?? '+265 880 650 720') . ' | ' . ($contactInfo['phone2'] ?? '992 353 009')); ?>
      </a>
      <a class="text-white text-center md:text-left" href="mailto:<?php echo htmlspecialchars($contactInfo['email'] ?? 'Carelinecourierlogistics2gmail.com'); ?>">
        <?php echo htmlspecialchars($contactInfo['email'] ?? 'Carelinecourierlogistics2gmail.com'); ?>
      </a>
      <div class="flex mt-20 gap-5 justify-center md:justify-start">
        <a
          href="<?php echo htmlspecialchars($contactInfo['facebook_url'] ?? ''); ?>"
          class="bg-white h-10 w-10 rounded-full flex items-center justify-center"
          target="_blank"
        >
          <img src="images/icons/facebook.png" class="w-1/2" alt="Facebook" />
        </a>
        <a
          href="<?php echo htmlspecialchars($contactInfo['instagram_url'] ?? ''); ?>"
          class="bg-white h-10 w-10 rounded-full flex items-center justify-center"
          target="_blank"
        >
          <img src="images/icons/instagram.png" class="w-1/2" alt="Instagram" />
        </a>
        <a
          href="<?php echo htmlspecialchars($contactInfo['whatsapp_url'] ?? ''); ?>"
          class="bg-white h-10 w-10 rounded-full flex items-center justify-center"
          target="_blank"
        >
          <img src="images/icons/whatsapp.png" class="w-1/2" alt="WhatsApp" />
        </a>
      </div>
    </div>
  </div>
  <div
    class="bg-carelineGreen p-5 flex flex-col md:flex-row w-full text-carelineBlue text-center md:text-left"
  >
    <div class="md:w-1/2">
      <p>
        &copy; <span id="current-year"></span> Careline Courier and Logistics. All Rights Reserved.
      </p>
    </div>
    <div class="md:w-1/2 mt-5 md:mt-0">
      <p class="text-center md:text-right">
        <a class="text-carelineBlue" href="">Website Powered by Renova.</a>
      </p>
    </div>
  </div>
</footer>

