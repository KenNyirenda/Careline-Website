<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save_section') {
        $sectionName = sanitizeInput($_POST['section_name']);
        $sectionType = sanitizeInput($_POST['section_type']);
        $contentData = [];
        
        // Collect all form data for this section
        foreach ($_POST as $key => $value) {
            if ($key !== 'action' && $key !== 'section_name' && $key !== 'section_type') {
                $contentData[$key] = is_array($value) ? $value : sanitizeInput($value);
            }
        }
        
        savePageContent('home', $sectionName, $contentData, $sectionType);
        $success = 'Section saved successfully!';
    }
}

// Get existing content
$heroContent = getPageContent('home', 'hero');
$aboutContent = getPageContent('home', 'about');
$whyChooseUsContent = getPageContent('home', 'why_choose_us');
$ctaContent = getPageContent('home', 'call_to_action');
$testimonialsSection = getPageContent('home', 'testimonials');

$heroData = $heroContent ? json_decode($heroContent['content_data'], true) : [];
$aboutData = $aboutContent ? json_decode($aboutContent['content_data'], true) : [];
$whyChooseUsData = $whyChooseUsContent ? json_decode($whyChooseUsContent['content_data'], true) : [];
$ctaData = $ctaContent ? json_decode($ctaContent['content_data'], true) : [];
?>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<!-- Hero Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Hero Section</h2>
        <button onclick="toggleSection('hero')" class="text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="hero-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="hero">
            <input type="hidden" name="section_type" value="hero">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hero Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($heroData['title'] ?? 'Secure. Reliable. Delivered, with peace of mind.'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hero Subtitle</label>
                    <textarea name="subtitle" rows="3" 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($heroData['subtitle'] ?? 'Experience delivery redefined,where security meets speed, and your peace of mind is guaranteed.'); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hero Image (Desktop)</label>
                    <input type="text" name="hero_image_desktop" value="<?php echo htmlspecialchars($heroData['hero_image_desktop'] ?? 'images/hero.jpg'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="uploadImage('hero_image_desktop')" class="mt-2 text-sm text-blue-600 hover:text-blue-800">Upload Image</button>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hero Image (Mobile)</label>
                    <input type="text" name="hero_image_mobile" value="<?php echo htmlspecialchars($heroData['hero_image_mobile'] ?? 'images/generate_a_high-quality_realistic.png'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="uploadImage('hero_image_mobile')" class="mt-2 text-sm text-blue-600 hover:text-blue-800">Upload Image</button>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php" target="_blank" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- About Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-800">About Section</h2>
        <button onclick="toggleSection('about')" class="text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="about-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="about">
            <input type="hidden" name="section_type" value="text">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($aboutData['section_title'] ?? 'About Us'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($aboutData['heading'] ?? 'Company Overview'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($aboutData['description'] ?? 'At careline courier and logistics, we are committed to redefining the way goods move...'); ?></textarea>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php" target="_blank" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Why Choose Us Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Why Choose Us Section</h2>
        <button onclick="toggleSection('why_choose_us')" class="text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="why_choose_us-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="why_choose_us">
            <input type="hidden" name="section_type" value="text">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($whyChooseUsData['section_title'] ?? 'Why Choose us'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($whyChooseUsData['heading'] ?? 'We don\'t just deliver. We protect, care, and exceed expectations.'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Feature Cards</h3>
                <div id="cards-container" class="space-y-4">
                    <!-- Cards will be loaded here -->
                </div>
                <button type="button" onclick="addCard('why_choose_us')" class="mt-4 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    + Add Card
                </button>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php" target="_blank" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Testimonials Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Testimonials Section</h2>
        <button onclick="toggleSection('testimonials')" class="text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="testimonials-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="testimonials">
            <input type="hidden" name="section_type" value="cards">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Section Title</label>
                    <input type="text" name="section_title" value="Testimonials" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Heading</label>
                    <input type="text" name="heading" value="What our clients say about us" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Testimonial Cards</h3>
                <div id="testimonials-cards-container" class="space-y-4">
                    <!-- Testimonial cards will be managed here -->
                </div>
                <button type="button" onclick="addTestimonialCard()" class="mt-4 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    + Add Testimonial
                </button>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php#Testimonials" target="_blank" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Call to Action Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Call to Action Section</h2>
        <button onclick="toggleSection('cta')" class="text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="cta-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="call_to_action">
            <input type="hidden" name="section_type" value="cta">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">CTA Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($ctaData['title'] ?? 'Your next delivery done right'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">CTA Description</label>
                    <textarea name="description" rows="4" 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($ctaData['description'] ?? 'Whether it\'s across town or across Malawi, we\'re here to deliver your packages with care, speed, and security because every delivery deserves attention, and every customer deserves peace of mind.'); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Button Text</label>
                    <input type="text" name="button_text" value="<?php echo htmlspecialchars($ctaData['button_text'] ?? 'Contact Us'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">CTA Background Image</label>
                    <input type="text" name="cta_image" value="<?php echo htmlspecialchars($ctaData['cta_image'] ?? 'images/cta image.jpg'); ?>" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="uploadImage('cta_image')" class="mt-2 text-sm text-blue-600 hover:text-blue-800">Upload Image</button>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php#call-to-action" target="_blank" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleSection(sectionId) {
    const content = document.getElementById(sectionId + '-content');
    if (content.style.display === 'none') {
        content.style.display = 'block';
    } else {
        content.style.display = 'none';
    }
}

function addCard(sectionName) {
    // Card management functionality
    alert('Card management will be implemented');
}

function addTestimonialCard() {
    // Testimonial card management
    alert('Testimonial card management will be implemented');
}

function uploadImage(inputName) {
    // Image upload functionality
    alert('Image upload will be implemented');
}
</script>

