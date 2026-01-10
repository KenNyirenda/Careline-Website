<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save_section') {
        $sectionName = sanitizeInput($_POST['section_name']);
        $sectionType = sanitizeInput($_POST['section_type']);
        $contentData = [];
        
        // Handle cards separately
        $cards = [];
        if (isset($_POST['cards']) && is_array($_POST['cards'])) {
            $cards = $_POST['cards'];
        }
        
        foreach ($_POST as $key => $value) {
            if ($key !== 'action' && $key !== 'section_name' && $key !== 'section_type' && $key !== 'cards') {
                $contentData[$key] = is_array($value) ? $value : sanitizeInput($value);
            }
        }
        
        // Save section content
        $sectionResult = savePageContent('home', $sectionName, $contentData, $sectionType);
        
        // Save cards if section has cards
        if (!empty($cards) && ($sectionName === 'why_choose_us' || $sectionName === 'testimonials')) {
            $section = getPageContent('home', $sectionName);
            if ($section) {
                $sectionId = $section['id'];
                foreach ($cards as $cardData) {
                    $cardId = isset($cardData['card_id']) ? intval($cardData['card_id']) : null;
                    $saveCardData = [
                        'title' => sanitizeInput($cardData['title'] ?? ''),
                        'description' => sanitizeInput($cardData['description'] ?? ''),
                        'image' => sanitizeInput($cardData['image'] ?? ''),
                        'link' => sanitizeInput($cardData['link'] ?? ''),
                        'order' => intval($cardData['order'] ?? 0)
                    ];
                    saveCard($sectionId, $saveCardData, $cardId);
                }
            }
        }
        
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

// Auto-create Why Choose Us section and cards if they don't exist
if (!$whyChooseUsContent) {
    // Create the section if it doesn't exist
    $contentData = [
        'section_title' => 'Why Choose us',
        'heading' => 'We don\'t just deliver. We protect, care, and exceed expectations.'
    ];
    savePageContent('home', 'why_choose_us', $contentData, 'cards');
    $whyChooseUsContent = getPageContent('home', 'why_choose_us');
    $whyChooseUsData = json_decode($whyChooseUsContent['content_data'], true);
}

if ($whyChooseUsContent) {
    $whyChooseUsSectionId = $whyChooseUsContent['id'];
    $whyChooseUsCards = getSectionCards($whyChooseUsSectionId);
    
    if (empty($whyChooseUsCards)) {
        // Create default cards
        $defaultCards = [
            [
                'title' => 'Reliable Delivery',
                'description' => 'We ensure your packages arrive on time, every time,no excuses, no delays.',
                'image' => 'images/icons/validation.png',
                'link' => '',
                'order' => 1
            ],
            [
                'title' => 'Secure Handling',
                'description' => 'Every item is treated with care, using tamper-proof packaging and safe transit protocols.',
                'image' => 'images/icons/shield.png',
                'link' => '',
                'order' => 2
            ],
            [
                'title' => 'Customer Centric Service',
                'description' => 'Our support team is always ready to assist, making your experience smooth and stress-free.',
                'image' => 'images/icons/customer-service.png',
                'link' => '',
                'order' => 3
            ]
        ];
        
        foreach ($defaultCards as $cardData) {
            saveCard($whyChooseUsSectionId, $cardData, null);
        }
        
        // Reload cards after creation
        $whyChooseUsCards = getSectionCards($whyChooseUsSectionId);
    }
}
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
        <button onclick="toggleSection('hero')" class="text-carelineBlue hover:text-carelineGreen">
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
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Hero Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($heroData['title'] ?? 'Secure. Reliable. Delivered, with peace of mind.'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Hero Subtitle</label>
                    <textarea name="subtitle" rows="3" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($heroData['subtitle'] ?? 'Experience delivery redefined,where security meets speed, and your peace of mind is guaranteed.'); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Hero Image (Desktop)</label>
                    <input type="text" name="hero_image_desktop" value="<?php echo htmlspecialchars($heroData['hero_image_desktop'] ?? 'images/hero.jpg'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    <button type="button" onclick="uploadImage('hero_image_desktop')" class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Hero Image (Mobile)</label>
                    <input type="text" name="hero_image_mobile" value="<?php echo htmlspecialchars($heroData['hero_image_mobile'] ?? 'images/generate_a_high-quality_realistic.png'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    <button type="button" onclick="uploadImage('hero_image_mobile')" class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- About Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">About Section</h2>
        <button onclick="toggleSection('about')" class="text-gray-600 hover:text-carelineBlue">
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
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($aboutData['section_title'] ?? 'About Us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($aboutData['heading'] ?? 'Company Overview'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($aboutData['description'] ?? 'At careline courier and logistics, we are committed to redefining the way goods move...'); ?></textarea>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Why Choose Us Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Why Choose Us Section</h2>
        <button onclick="toggleSection('why_choose_us')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="why_choose_us-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="why_choose_us">
            <input type="hidden" name="section_type" value="cards">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($whyChooseUsData['section_title'] ?? 'Why Choose us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($whyChooseUsData['heading'] ?? 'We don\'t just deliver. We protect, care, and exceed expectations.'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Feature Cards</h3>
                <div id="why_choose_us-cards-container" class="space-y-4">
                    <?php
                    // Cards should already be loaded above, but reload if not set
                    if (!isset($whyChooseUsCards) && $whyChooseUsContent) {
                        $whyChooseUsSectionId = $whyChooseUsContent['id'];
                        $whyChooseUsCards = getSectionCards($whyChooseUsSectionId);
                    }
                    
                    // Initialize as empty array if still not set
                    if (!isset($whyChooseUsCards)) {
                        $whyChooseUsCards = [];
                    }
                    
                    if (empty($whyChooseUsCards)):
                    ?>
                    <div class="border border-carelineGreen rounded-lg p-6 bg-carelinePaleWhite text-center">
                        <p class="text-carelineBlue">No cards found. Cards need to be created in the database first.</p>
                    </div>
                    <?php
                    else:
                        foreach ($whyChooseUsCards as $index => $card):
                    ?>
                    <div class="card-item border border-carelineGreen rounded-lg p-4 bg-carelinePaleWhite" data-card-id="<?php echo $card['id']; ?>">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-semibold text-carelineBlue">Card <?php echo $index + 1; ?></h4>
                            <span class="text-xs text-carelineBlue opacity-75">(Editable only - cannot be removed)</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Title</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][title]" value="<?php echo htmlspecialchars($card['card_title'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Image (Icon)</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][image]" value="<?php echo htmlspecialchars($card['card_image'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                                <button type="button" onclick="uploadImage('cards[<?php echo $card['id']; ?>][image]')" 
                                        class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Description</label>
                                <textarea name="cards[<?php echo $card['id']; ?>][description]" rows="3" 
                                          class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($card['card_description'] ?? ''); ?></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Link (optional)</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][link]" value="<?php echo htmlspecialchars($card['card_link'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Display Order</label>
                                <input type="number" name="cards[<?php echo $card['id']; ?>][order]" value="<?php echo $card['display_order']; ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                        </div>
                        <input type="hidden" name="cards[<?php echo $card['id']; ?>][card_id]" value="<?php echo $card['id']; ?>">
                    </div>
                    <?php 
                        endforeach;
                    endif;
                    ?>
                </div>
                <p class="mt-4 text-sm text-carelineBlue opacity-75 italic">Note: Why Choose Us cards cannot be added or removed. Only existing cards can be edited.</p>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Testimonials Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Testimonials Section</h2>
        <button onclick="toggleSection('testimonials')" class="text-gray-600 hover:text-carelineBlue">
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
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="Testimonials" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="What our clients say about us" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Testimonial Cards</h3>
                <div id="testimonials-cards-container" class="space-y-4">
                    <?php
                    $testimonialsCards = [];
                    if ($testimonialsSection) {
                        $testimonialsSectionId = $testimonialsSection['id'];
                        $testimonialsCards = getSectionCards($testimonialsSectionId);
                    }
                    
                    foreach ($testimonialsCards as $index => $card):
                    ?>
                    <div class="card-item border border-carelineGreen rounded-lg p-4 bg-carelinePaleWhite" data-card-id="<?php echo $card['id']; ?>">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-semibold text-carelineBlue">Testimonial <?php echo $index + 1; ?></h4>
                            <button type="button" onclick="removeCardById(<?php echo $card['id']; ?>)" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white px-3 py-1 rounded text-sm transition-colors">
                                Remove
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Customer Image</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][image]" value="<?php echo htmlspecialchars($card['card_image'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                                <button type="button" onclick="uploadImage('cards[<?php echo $card['id']; ?>][image]')" 
                                        class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Customer Name</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][title]" value="<?php echo htmlspecialchars($card['card_title'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Position in Company <span class="text-xs text-gray-500">(e.g., CEO, Lilongwe Water Board)</span></label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][link]" value="<?php echo htmlspecialchars($card['card_link'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Testimonial Description</label>
                                <textarea name="cards[<?php echo $card['id']; ?>][description]" rows="3" 
                                          class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($card['card_description'] ?? ''); ?></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Display Order</label>
                                <input type="number" name="cards[<?php echo $card['id']; ?>][order]" value="<?php echo $card['display_order']; ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                        </div>
                        <input type="hidden" name="cards[<?php echo $card['id']; ?>][card_id]" value="<?php echo $card['id']; ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" onclick="addCard('testimonials', <?php echo isset($testimonialsSection['id']) ? $testimonialsSection['id'] : 0; ?>)" class="mt-4 bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    + Add Testimonial
                </button>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php#Testimonials" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Call to Action Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Call to Action Section</h2>
        <button onclick="toggleSection('cta')" class="text-gray-600 hover:text-carelineBlue">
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
                    <label class="block text-sm font-medium text-carelineBlue mb-2">CTA Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($ctaData['title'] ?? 'Your next delivery done right'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">CTA Description</label>
                    <textarea name="description" rows="4" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($ctaData['description'] ?? 'Whether it\'s across town or across Malawi, we\'re here to deliver your packages with care, speed, and security because every delivery deserves attention, and every customer deserves peace of mind.'); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Button Text</label>
                    <input type="text" name="button_text" value="<?php echo htmlspecialchars($ctaData['button_text'] ?? 'Contact Us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">CTA Background Image</label>
                    <input type="text" name="cta_image" value="<?php echo htmlspecialchars($ctaData['cta_image'] ?? 'images/cta image.jpg'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    <button type="button" onclick="uploadImage('cta_image')" class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../index.php#call-to-action" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>


