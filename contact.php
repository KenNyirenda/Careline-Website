<?php
$pageTitle = 'Contact Us';
include 'includes/content-loader.php';
include 'includes/header.php';
include 'includes/nav.php';

// Load content from database
$heroContent = getSectionContent('contact', 'hero');
$getInTouchContent = getSectionContent('contact', 'get_in_touch');
$contactInfoContent = getSectionContent('contact', 'contact_info');
?>

<section id="hero">
  <div
    class="relative overflow-hidden bg-cover bg-center p-10 pb-20"
    style="
      background-image: url('images/close-up-delivery-person-with-parcels.jpg');
    "
    aria-hidden="true"
  >
    <!-- 50% black overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10 flex flex-col h-full w-full">
      <div class="animated flex flex-col w-full space-y-5 my-auto mt-20">
        <h1 class="text-5xl font-bold text-white text-center">
          <?php echo getContent('contact', 'hero', 'title', 'Contact Us'); ?>
        </h1>
        <p class="text-white text-center"><?php echo getContent('contact', 'hero', 'breadcrumb', 'Home | About Us | Contact US'); ?></p>
      </div>
      <!-- content -->
    </div>
  </div>
</section>
<section id="Our Values">
  <div class="py-20 px-5 flex flex-col">
    <div class="items-center mx-auto animated">
      <div
        class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto"
      >
        <h3 class="text-carelineBlue text-center font-semibold">
          <?php echo getContent('contact', 'get_in_touch', 'section_title', 'Get in Touch'); ?>
        </h3>
      </div>
      <h2
        class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl"
      >
        <?php echo getContent('contact', 'get_in_touch', 'heading', 'Reach Out. We\'re Ready to Deliver'); ?>
      </h2>
      <p class="mb-5 text-center max-w-2xl">
        <?php echo getContent('contact', 'get_in_touch', 'description', 'We\'re here to help whether you\'re booking a delivery, asking a question, or following up on a shipment. Reach out to our team by phone, email, or message, and we\'ll respond promptly with the support you need'); ?>
      </p>
    </div>
    <div
      class="justify-center mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 max-w-[1000px] gap-10"
    >
      <div class="animated flex flex-col md:flex-row mt-5 gap-5 justify-center">
        <div
          class="bg-carelineBlue p-5 flex flex-col rounded-3xl min-w-[230px]"
        >
          <div class="flex justify-center">
            <div class="bg-carelineGreen w-12 h-12 rounded-full flex justify-center items-center">
              <img src="images/icons/telephone-call.png" class="w-1/2" alt="phone icon">
            </div>
          </div>
          <div>
            <h3 class="text-white font-semibold text-center mx-auto mt-5">
              Phone
            </h3>
            <p class="mt-5 text-white text-center"><?php echo htmlspecialchars($contactInfoContent['phone1'] ?? '+265 992 353 009'); ?></p>
            <p class="text-white text-center"><?php echo htmlspecialchars($contactInfoContent['phone2'] ?? '+265 880 650 720'); ?></p>
          </div>
        </div>
      </div>
      <div class="animated flex flex-col md:flex-row mt-5 gap-5 justify-center">
        <div
          class="bg-carelineBlue p-5 flex flex-col rounded-3xl min-w-[230px]"
        >
          <div class="flex justify-center">
            <div class="bg-carelineGreen w-12 h-12 rounded-full flex justify-center items-center">
              <img src="images/icons/email (2).png" class="w-1/2" alt="email icon">
            </div>
          </div>
          <div>
            <h3 class="text-white font-semibold text-center mx-auto mt-5">
              Email
            </h3>
            <p class="mt-5 text-white text-center">
              <?php echo htmlspecialchars($contactInfoContent['email'] ?? 'Carelinecourier@logistics.com'); ?>
            </p>
          </div>
        </div>
      </div>
      <div class="animated flex flex-col md:flex-row mt-5 gap-5 justify-center">
        <div
          class="bg-carelineBlue p-5 flex flex-col rounded-3xl min-w-[230px]"
        >
          <div class="flex justify-center">
            <div class="bg-carelineGreen w-12 h-12 rounded-full flex justify-center items-center">
              <img src="images/icons/location (1).png" class="w-1/2" alt="location icon">
            </div>
          </div>
          <div>
            <h3 class="text-white font-semibold text-center mx-auto mt-5">
              Head Office
            </h3>
            <p class="mt-5 text-white text-center">
              <?php echo htmlspecialchars($contactInfoContent['address'] ?? 'Limbe, Blantyre, Malawi'); ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="Form" class="px-5 mb-20">
  <div
    class="animated border-2 border-carelineGreen max-w-[700px] mx-auto rounded-3xl"
  >
    <form action="" class="px-10 py-7">
      <tr>
        <h3 class="text-carelineBlue text-3xl font-semibold mx-auto">
          Message Us
        </h3>
      </tr>
      <tr class="">
        <p class="mt-7">
          Please fill out the form below with your details and message, and
          our team will get back to you as soon as possible.
        </p>
      </tr>
      <div class="mt-5 w-full flex flex-col md:flex-row md:items-center">
        <input
          type="text"
          placeholder="First Name*"
          required
          class="border border-carelineBlue rounded-[10px] p-5 flex-1 h-14 md:mr-4"
        />
        <input
          type="text"
          placeholder="Surname*"
          required
          class="border border-carelineBlue rounded-[10px] p-5 h-14 mt-5 md:mt-0 md:ml-auto md:w-1/2"
        />
      </div>
      <div class="mt-5 w-full flex flex-col md:flex-row md:items-center">
        <input
          type="text"
          placeholder="Email*"
          required
          class="border border-carelineBlue rounded-[10px] p-5 flex-1 h-14 md:mr-4"
        />
        <input
          type="text"
          placeholder="Phone*"
          required
          class="border border-carelineBlue rounded-[10px] p-5 h-14 mt-5 md:mt-0 md:ml-auto md:w-1/2"
        />
      </div>
      <div class="mt-5 w-full flex flex-col md:flex-row md:items-center">
        <textarea
          placeholder="Message*"
          required
          class="border border-carelineBlue rounded-[10px] p-5 flex-1 h-30 align-text-top"
        ></textarea>
      </div>

      <div class="mt-6 flex">
        <button
          type="submit"
          class="bg-carelineGreen text-white py-3 px-6 rounded-[10px] font-semibold"
        >
          Send Message
        </button>
      </div>
    </form>
  </div>
</section>

<?php
include 'includes/footer.php';
include 'includes/scripts.php';
?>

