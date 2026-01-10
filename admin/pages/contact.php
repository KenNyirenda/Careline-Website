<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save_section') {
        $sectionName = sanitizeInput($_POST['section_name']);
        $sectionType = sanitizeInput($_POST['section_type']);
        $contentData = [];
        
        foreach ($_POST as $key => $value) {
            if ($key !== 'action' && $key !== 'section_name' && $key !== 'section_type') {
                $contentData[$key] = is_array($value) ? $value : sanitizeInput($value);
            }
        }
        
        savePageContent('contact', $sectionName, $contentData, $sectionType);
        $success = 'Section saved successfully!';
    }
}

// Get existing content
$heroContent = getPageContent('contact', 'hero');
$getInTouchContent = getPageContent('contact', 'get_in_touch');
$contactInfoContent = getPageContent('contact', 'contact_info');

$heroData = $heroContent ? json_decode($heroContent['content_data'], true) : [];
$getInTouchData = $getInTouchContent ? json_decode($getInTouchContent['content_data'], true) : [];
$contactInfoData = $contactInfoContent ? json_decode($contactInfoContent['content_data'], true) : [];
?>

<?php if (isset($success)): ?>
    <div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<!-- Hero Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Hero Section</h2>
        <button onclick="toggleSection('hero')" class="text-gray-600 hover:text-carelineBlue">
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
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Hero Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($heroData['title'] ?? 'Contact Us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Breadcrumb</label>
                    <input type="text" name="breadcrumb" value="<?php echo htmlspecialchars($heroData['breadcrumb'] ?? 'Home | About Us | Contact US'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../contact.php" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Get in Touch Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Get in Touch Section</h2>
        <button onclick="toggleSection('get_in_touch')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="get_in_touch-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="get_in_touch">
            <input type="hidden" name="section_type" value="text">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($getInTouchData['section_title'] ?? 'Get in Touch'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($getInTouchData['heading'] ?? 'Reach Out. We\'re Ready to Deliver'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Description</label>
                    <textarea name="description" rows="4" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($getInTouchData['description'] ?? 'We\'re here to help whether you\'re booking a delivery...'); ?></textarea>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../contact.php#Our Values" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Contact Information Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Contact Information</h2>
        <button onclick="toggleSection('contact_info')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="contact_info-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="contact_info">
            <input type="hidden" name="section_type" value="contact">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-4">
                    <h3 class="font-semibold text-carelineBlue">Phone</h3>
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">Phone 1</label>
                        <input type="text" name="phone1" value="<?php echo htmlspecialchars($contactInfoData['phone1'] ?? '+265 992 353 009'); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">Phone 2</label>
                        <input type="text" name="phone2" value="<?php echo htmlspecialchars($contactInfoData['phone2'] ?? '+265 880 650 720'); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h3 class="font-semibold text-carelineBlue">Email</h3>
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($contactInfoData['email'] ?? 'Carelinecourier@logistics.com'); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h3 class="font-semibold text-carelineBlue">Location</h3>
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">Address</label>
                        <input type="text" name="address" value="<?php echo htmlspecialchars($contactInfoData['address'] ?? 'Limbe, Blantyre, Malawi'); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="font-semibold text-carelineBlue mb-4">Social Media Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">Facebook URL</label>
                        <input type="url" name="facebook_url" value="<?php echo htmlspecialchars($contactInfoData['facebook_url'] ?? ''); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">Instagram URL</label>
                        <input type="url" name="instagram_url" value="<?php echo htmlspecialchars($contactInfoData['instagram_url'] ?? ''); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-carelineBlue mb-2">WhatsApp URL</label>
                        <input type="url" name="whatsapp_url" value="<?php echo htmlspecialchars($contactInfoData['whatsapp_url'] ?? ''); ?>" 
                               class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    </div>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../contact.php" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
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
</script>

