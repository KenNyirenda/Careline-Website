<?php
// Get current page name for active link highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- Navigation -->
<section id="nav" class="">
  <div class="bg-white p-5 fixed top-0 left-0 right-0 z-50">
    <nav class="relative flex text-carelineBlue items-center">
      <div class="flex-1 flex justify-start">
        <a href="index.php">
          <img
            class="w-40"
            src="images/icons/Careline logo horizontal blue.svg"
            alt="Careline Logo"
          />
        </a>
      </div>
      <div class="hidden md:flex flex-3 justify-center mx-20">
        <div class="flex gap-10">
          <a href="index.php" class="hover:text-carelineGreen transition-colors duration-300 <?php echo ($currentPage == 'index') ? 'text-carelineGreen' : ''; ?>">Home</a>
          <a href="about.php" class="hover:text-carelineGreen transition-colors duration-300 <?php echo ($currentPage == 'about') ? 'text-carelineGreen' : ''; ?>">About Us</a>
          <a href="about.php#Expertise" class="hover:text-carelineGreen transition-colors duration-300">Our Expertise</a>
          <a href="index.php#Testimonials" class="hover:text-carelineGreen transition-colors duration-300">Testimonials</a>
          <a href="contact.php" class="hover:text-carelineGreen transition-colors duration-300 <?php echo ($currentPage == 'contact') ? 'text-carelineGreen' : ''; ?>">Contact Us</a>
        </div>
      </div>
      <div class="flex-1 md:flex justify-end hidden">
        <button
          class="bg-carelineBlue hover:bg-carelineGreen rounded-full py-3 px-10 font-semibold transition-colors duration-300 text-white"
        >
          <a href="contact.php#Form">Track Parcel</a>
        </button>
      </div>
      <div class="flex justify-end md:hidden">
        <button id="menu-btn" class="block hamburger focus:outline-none">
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
          <a href="index.php" class="mb-5">Home</a>
          <a href="about.php" class="mb-5">About Us</a>
          <a href="about.php#Expertise" class="mb-5">Our Expertise</a>
          <a href="index.php#Testimonials" class="mb-5">Testimonials</a>
          <a href="contact.php" class="mb-5">Contact Us</a>
          <a
            href="contact.php#Form"
            class="mb-5 bg-carelineBlue rounded-full p-5 py-3 text-carelineGreen"
            >Track Parcel</a
          >
        </div>
      </div>
    </nav>
  </div>
  <!-- spacer equal to header height to avoid overlap -->
  <div class="h-16"></div>
</section>

