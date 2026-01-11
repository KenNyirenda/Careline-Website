<?php
// Enable error reporting temporarily for debugging
// In production, set display_errors to 0 and log errors instead
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

$pageTitle = 'Contact Us';

// Include path configuration first
if (file_exists(__DIR__ . '/config/paths.php')) {
    require_once __DIR__ . '/config/paths.php';
}

include 'includes/content-loader.php';

// Ensure BASE_PATH is defined
if (!defined('BASE_PATH')) {
    if (file_exists(__DIR__ . '/config/paths.php')) {
        require_once __DIR__ . '/config/paths.php';
    } else {
        define('BASE_PATH', '');
    }
}
$basePath = defined('BASE_PATH_404') ? BASE_PATH_404 : (defined('BASE_PATH') ? BASE_PATH : '');

// Handle form submission
$formMessage = '';
$formError = '';
$formSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    // Sanitize and validate inputs
    $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $surname = isset($_POST['surname']) ? trim($_POST['surname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Sanitize against XSS and injection attacks
    $firstName = htmlspecialchars(strip_tags($firstName), ENT_QUOTES, 'UTF-8');
    $surname = htmlspecialchars(strip_tags($surname), ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars(strip_tags($phone), ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars(strip_tags($message), ENT_QUOTES, 'UTF-8');
    
    // Validate email
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $email = filter_var($email, FILTER_VALIDATE_EMAIL);
    
    // Validation
    if (empty($firstName) || empty($surname) || empty($email) || empty($phone) || empty($message)) {
        $formError = 'All fields are required. Please fill in all fields.';
    } elseif (!$email) {
        $formError = 'Please enter a valid email address.';
    } elseif (strlen($firstName) < 2 || strlen($surname) < 2) {
        $formError = 'Name must be at least 2 characters long.';
    } elseif (strlen($message) < 10) {
        $formError = 'Message must be at least 10 characters long.';
    } else {
        // Check if mail function is available
        if (!function_exists('mail')) {
            $formError = 'Mail function is not available on this server. Please contact the administrator.';
        } else {
            // Prepare email
            $to = 'info@carelinecouriermw.com';
            $subject = 'New Contact Form Submission - Careline Website';
            
            // Email body
            $emailBody = "New contact form submission from Careline website:\n\n";
            $emailBody .= "First Name: " . $firstName . "\n";
            $emailBody .= "Surname: " . $surname . "\n";
            $emailBody .= "Email: " . $email . "\n";
            $emailBody .= "Phone: " . $phone . "\n";
            $emailBody .= "Message:\n" . $message . "\n";
            $emailBody .= "\n---\n";
            $emailBody .= "Submitted on: " . date('Y-m-d H:i:s') . "\n";
            $emailBody .= "IP Address: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n";
            
            // Email headers - improved format
            $headers = array();
            $headers[] = "MIME-Version: 1.0";
            $headers[] = "Content-Type: text/plain; charset=UTF-8";
            $headers[] = "From: Careline Website <noreply@careline.com>";
            $headers[] = "Reply-To: " . $firstName . " " . $surname . " <" . $email . ">";
            $headers[] = "X-Mailer: PHP/" . phpversion();
            $headers[] = "X-Priority: 1";
            
            $headersString = implode("\r\n", $headers);
            
            // Send email with error suppression to check result
            $mailSent = @mail($to, $subject, $emailBody, $headersString);
            
            // Save to database as backup (even if email fails)
            $savedToDB = false;
            if (function_exists('getContentDB')) {
                try {
                    $conn = getContentDB();
                    if ($conn && !$conn->connect_error) {
                        // Create contact_messages table if it doesn't exist
                        @$conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            first_name VARCHAR(100) NOT NULL,
                            surname VARCHAR(100) NOT NULL,
                            email VARCHAR(255) NOT NULL,
                            phone VARCHAR(50) NOT NULL,
                            message TEXT NOT NULL,
                            ip_address VARCHAR(45),
                            email_sent TINYINT(1) DEFAULT 0,
                            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        )");
                        
                        // Save message to database
                        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
                        $emailSentStatus = $mailSent ? 1 : 0;
                        
                        $stmt = @$conn->prepare("INSERT INTO contact_messages (first_name, surname, email, phone, message, ip_address, email_sent) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        if ($stmt) {
                            $stmt->bind_param("ssssssi", $firstName, $surname, $email, $phone, $message, $ipAddress, $emailSentStatus);
                            if (@$stmt->execute()) {
                                $savedToDB = true;
                            }
                            $stmt->close();
                        }
                    }
                } catch (Exception $e) {
                    // Silently fail database save - don't break the form
                    error_log("Contact form database error: " . $e->getMessage());
                }
            }
            
            if ($mailSent) {
                $formSuccess = true;
                $formMessage = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
                
                // Clear form data
                $firstName = $surname = $email = $phone = $message = '';
            } elseif ($savedToDB) {
                // Email failed but saved to database
                $formSuccess = true;
                $formMessage = 'Thank you! Your message has been received and saved. We will get back to you soon.';
                
                // Clear form data
                $firstName = $surname = $email = $phone = $message = '';
            } else {
              
                // Both email and database save failed
                $formError = 'Sorry, there was an error processing your message. Please try again later or contact us directly at connect.renova@gmail.com.';
            }
        }
    }
}

// Include header and nav with error handling
try {
    include 'includes/header.php';
    include 'includes/nav.php';
} catch (Exception $e) {
    error_log("Contact page include error: " . $e->getMessage());
    // Fallback - minimal HTML if includes fail
    die("Error loading page. Please check error logs or contact administrator.");
}

// Load content from database (with error handling)
$heroContent = [];
$getInTouchContent = [];
$contactInfoContent = [];

try {
    if (function_exists('getSectionContent')) {
        $heroContent = getSectionContent('contact', 'hero') ?: [];
        $getInTouchContent = getSectionContent('contact', 'get_in_touch') ?: [];
        $contactInfoContent = getSectionContent('contact', 'contact_info') ?: [];
    }
} catch (Exception $e) {
    error_log("Contact page content loading error: " . $e->getMessage());
    // Continue with empty arrays as fallback
}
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
      <div class="max-w-7xl mx-auto md:px-10 w-full">
        <div class="animated flex flex-col w-full space-y-5 my-auto mt-20">
          <h1 class="text-5xl font-bold text-white text-center">
            <?php echo getContent('contact', 'hero', 'title', 'Contact Us'); ?>
          </h1>
          <p class="text-white text-center"><?php echo getContent('contact', 'hero', 'breadcrumb', 'Home | About Us | Contact US'); ?></p>
        </div>
      </div>
      <!-- content -->
    </div>
  </div>
</section>
<section id="Our Values">
  <div class="py-20 px-5 flex flex-col">
    <div class="max-w-7xl mx-auto w-full">
      <div class="items-center mx-auto animated">
        <div
          class="py-3 border-2 border-carelineGreen w-40 rounded-full justify-center mb-5 items-center mx-auto"
        >
          <h3 class="text-carelineBlue text-center font-semibold">
            <?php echo getContent('contact', 'get_in_touch', 'section_title', 'Get in Touch'); ?>
          </h3>
        </div>
        <h2
          class="text-carelineBlue font-semibold text-3xl mb-5 text-center max-w-2xl mx-auto"
        >
          <?php echo getContent('contact', 'get_in_touch', 'heading', 'Reach Out. We\'re Ready to Deliver'); ?>
        </h2>
        <p class="mb-5 text-center max-w-2xl mx-auto">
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
              <img src="images/icons/telephone-call.png" class="w-1/2" alt="phone icon" loading="lazy">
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
              <img src="images/icons/email (2).png" class="w-1/2" alt="email icon" loading="lazy">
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
              <img src="images/icons/location (1).png" class="w-1/2" alt="location icon" loading="lazy">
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
  </div>
</section>
<section id="Form" class="px-5 mb-20">
  <div class="max-w-7xl mx-auto">
    <div
      class="animated border-2 border-carelineGreen max-w-[700px] mx-auto rounded-3xl"
    >
    <form method="POST" action="<?php echo htmlspecialchars(($_SERVER['REQUEST_URI'] ?? 'contact') . '#Form'); ?>" class="px-10 py-7">
      <input type="hidden" name="contact_form" value="1">
      
      <div>
        <h3 class="text-carelineBlue text-3xl font-semibold mx-auto">
          Message Us
        </h3>
      </div>
      <div>
        <p class="mt-7">
          Please fill out the form below with your details and message, and
          our team will get back to you as soon as possible.
        </p>
      </div>
      
      <?php if ($formError): ?>
        <div class="mt-5 bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded">
          <?php echo htmlspecialchars($formError); ?>
        </div>
      <?php endif; ?>
      
      <?php if ($formSuccess && $formMessage): ?>
        <div class="mt-5 bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded">
          <?php echo htmlspecialchars($formMessage); ?>
        </div>
      <?php endif; ?>
      
      <div class="mt-5 w-full flex flex-col md:flex-row md:items-center">
        <input
          type="text"
          name="first_name"
          id="first_name"
          placeholder="First Name*"
          required
          minlength="2"
          value="<?php echo isset($firstName) ? htmlspecialchars($firstName) : ''; ?>"
          class="border border-carelineBlue rounded-[10px] p-5 flex-1 h-14 md:mr-4"
        />
        <input
          type="text"
          name="surname"
          id="surname"
          placeholder="Surname*"
          required
          minlength="2"
          value="<?php echo isset($surname) ? htmlspecialchars($surname) : ''; ?>"
          class="border border-carelineBlue rounded-[10px] p-5 h-14 mt-5 md:mt-0 md:ml-auto md:w-1/2"
        />
      </div>
      <div class="mt-5 w-full flex flex-col md:flex-row md:items-center">
        <input
          type="email"
          name="email"
          id="email"
          placeholder="Email*"
          required
          value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
          class="border border-carelineBlue rounded-[10px] p-5 flex-1 h-14 md:mr-4"
        />
        <input
          type="tel"
          name="phone"
          id="phone"
          placeholder="Phone*"
          required
          value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
          class="border border-carelineBlue rounded-[10px] p-5 h-14 mt-5 md:mt-0 md:ml-auto md:w-1/2"
        />
      </div>
      <div class="mt-5 w-full flex flex-col md:flex-row md:items-center">
        <textarea
          name="message"
          id="message"
          placeholder="Message*"
          required
          minlength="10"
          rows="5"
          class="border border-carelineBlue rounded-[10px] p-5 flex-1 align-text-top"
        ><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
      </div>

      <div class="mt-6 flex">
        <button
          type="submit"
          class="bg-carelineGreen hover:bg-carelineBrightGreen text-white py-3 px-6 rounded-[10px] font-semibold transition-colors duration-300"
        >
          Send Message
        </button>
      </div>
    </form>
    </div>
  </div>
</section>

<?php
include 'includes/footer.php';
include 'includes/scripts.php';
?>

