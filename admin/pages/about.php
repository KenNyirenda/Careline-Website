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
        $sectionResult = savePageContent('about', $sectionName, $contentData, $sectionType);
        
        // Save cards if section has cards
        if (!empty($cards) && ($sectionName === 'expertise' || $sectionName === 'values')) {
            $section = getPageContent('about', $sectionName);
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
$heroContent = getPageContent('about', 'hero');
$ourStoryContent = getPageContent('about', 'our_story');
$missionContent = getPageContent('about', 'mission');
$visionContent = getPageContent('about', 'vision');
$expertiseSection = getPageContent('about', 'expertise');
$valuesSection = getPageContent('about', 'values');

$heroData = $heroContent ? json_decode($heroContent['content_data'], true) : [];
$ourStoryData = $ourStoryContent ? json_decode($ourStoryContent['content_data'], true) : [];
$missionData = $missionContent ? json_decode($missionContent['content_data'], true) : [];
$visionData = $visionContent ? json_decode($visionContent['content_data'], true) : [];

// Auto-create Expertise section and cards if they don't exist
if (!$expertiseSection) {
    // Create the section if it doesn't exist
    $contentData = [
        'section_title' => 'Our Expertise',
        'heading' => 'What we believe is how we deliver'
    ];
    savePageContent('about', 'expertise', $contentData, 'cards');
    $expertiseSection = getPageContent('about', 'expertise');
}

if ($expertiseSection) {
    $expertiseSectionId = $expertiseSection['id'];
    $expertiseCards = getSectionCards($expertiseSectionId);
    
    if (empty($expertiseCards)) {
        // Create default cards
        $defaultCards = [
            [
                'title' => 'Local Courier',
                'description' => 'Ideal for individuals and small businesses, our courier service handles parcels of all sizes with care and urgency. From same-day drop-offs to scheduled pickups, we make local delivery simple and reliable.',
                'image' => 'images/6.png',
                'link' => 'images/icons/fast-delivery.png', // Icon for the green circle
                'order' => 1
            ],
            [
                'title' => 'Business Logistics',
                'description' => 'We support companies with scheduled pickups, bulk deliveries, and tailored logistics plans. Whether you\'re distributing products, documents, or supplies, we ensure your operations run smoothly and on time.',
                'image' => 'images/8.png',
                'link' => 'images/icons/fast-delivery.png', // Icon for the green circle
                'order' => 2
            ],
            [
                'title' => 'Moving Services',
                'description' => 'Whether you\'re moving homes, offices, or equipment, our team ensures safe packing, careful handling, and timely transport. We make moving stress-free—so you can focus on settling in.',
                'image' => 'images/7.png',
                'link' => 'images/icons/fast-delivery.png', // Icon for the green circle
                'order' => 3
            ]
        ];
        
        foreach ($defaultCards as $cardData) {
            saveCard($expertiseSectionId, $cardData, null);
        }
        
        // Reload cards after creation
        $expertiseCards = getSectionCards($expertiseSectionId);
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
                    <input type="text" name="title" value="<?php echo htmlspecialchars($heroData['title'] ?? 'About Us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Breadcrumb</label>
                    <input type="text" name="breadcrumb" value="<?php echo htmlspecialchars($heroData['breadcrumb'] ?? 'Home | About Us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Our Story Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Our Story Section</h2>
        <button onclick="toggleSection('our_story')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="our_story-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="our_story">
            <input type="hidden" name="section_type" value="text">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($ourStoryData['section_title'] ?? 'Our Story'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($ourStoryData['heading'] ?? 'Founded to fix the flaws in everyday delivery'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Description</label>
                    <textarea name="description" rows="6" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($ourStoryData['description'] ?? 'Careline Courier and Logistics is a Malawian delivery company...'); ?></textarea>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php#ourStory" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Mission Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Mission Section</h2>
        <button onclick="toggleSection('mission')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="mission-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="mission">
            <input type="hidden" name="section_type" value="text">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($missionData['heading'] ?? 'Mission'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($missionData['description'] ?? 'To provide reliable, secure, and efficient delivery services...'); ?></textarea>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php#Vision and Mission" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Vision Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Vision Section</h2>
        <button onclick="toggleSection('vision')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="vision-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="vision">
            <input type="hidden" name="section_type" value="text">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($visionData['heading'] ?? 'Vision'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($visionData['description'] ?? 'To redefine the courier and logistics experience...'); ?></textarea>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php#Vision and Mission" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Expertise Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Our Expertise Section</h2>
        <button onclick="toggleSection('expertise')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="expertise-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="expertise">
            <input type="hidden" name="section_type" value="cards">
            
            <div class="space-y-4">
                <?php
                $expertiseData = [];
                if ($expertiseSection) {
                    $expertiseData = is_array($expertiseSection['content_data']) ? $expertiseSection['content_data'] : json_decode($expertiseSection['content_data'], true);
                }
                ?>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($expertiseData['section_title'] ?? 'Our Expertise'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($expertiseData['heading'] ?? 'What we believe is how we deliver'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Expertise Cards</h3>
                <div id="expertise-cards-container" class="space-y-4">
                    <?php
                    // Cards should already be loaded above, but reload if not set
                    if (!isset($expertiseCards) && $expertiseSection) {
                        $expertiseSectionId = $expertiseSection['id'];
                        $expertiseCards = getSectionCards($expertiseSectionId);
                    }
                    
                    // Initialize as empty array if still not set
                    if (!isset($expertiseCards)) {
                        $expertiseCards = [];
                    }
                    
                    if (empty($expertiseCards)):
                    ?>
                    <div class="border border-carelineGreen rounded-lg p-6 bg-carelinePaleWhite text-center">
                        <p class="text-carelineBlue">No cards found. Cards need to be created in the database first.</p>
                    </div>
                    <?php
                    else:
                        foreach ($expertiseCards as $index => $card):
                    ?>
                    <div class="card-item border border-carelineGreen rounded-lg p-4 bg-carelinePaleWhite" data-card-id="<?php echo $card['id']; ?>">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-semibold text-carelineBlue">Card <?php echo $index + 1; ?></h4>
                            <span class="text-xs text-carelineBlue opacity-75">(Editable only)</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Title</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][title]" value="<?php echo htmlspecialchars($card['card_title']); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Image</label>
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
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Icon (for green circle)</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][link]" value="<?php echo htmlspecialchars($card['card_link'] ?? ''); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                                <button type="button" onclick="uploadImage('cards[<?php echo $card['id']; ?>][link]')" 
                                        class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Icon</button>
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
                <p class="mt-4 text-sm text-carelineBlue opacity-75 italic">Note: Expertise cards cannot be added or removed. Only existing cards can be edited.</p>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php#Expertise" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Values Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-carelineBlue">Our Values Section</h2>
        <button onclick="toggleSection('values')" class="text-gray-600 hover:text-carelineBlue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
    
    <div id="values-content" class="space-y-4">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_name" value="values">
            <input type="hidden" name="section_type" value="cards">
            
            <div class="space-y-4">
                <?php
                $valuesData = [];
                if ($valuesSection) {
                    $valuesData = is_array($valuesSection['content_data']) ? $valuesSection['content_data'] : json_decode($valuesSection['content_data'], true);
                }
                ?>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Section Title</label>
                    <input type="text" name="section_title" value="<?php echo htmlspecialchars($valuesData['section_title'] ?? 'Our Values'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Heading</label>
                    <input type="text" name="heading" value="<?php echo htmlspecialchars($valuesData['heading'] ?? 'What we believe is how we deliver'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Value Cards</h3>
                <div id="values-cards-container" class="space-y-4">
                    <?php
                    $valuesCards = [];
                    if ($valuesSection) {
                        $valuesSectionId = $valuesSection['id'];
                        $valuesCards = getSectionCards($valuesSectionId);
                    }
                    
                    foreach ($valuesCards as $index => $card):
                    ?>
                    <div class="card-item border border-carelineGreen rounded-lg p-4 bg-carelinePaleWhite" data-card-id="<?php echo $card['id']; ?>">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-semibold text-carelineBlue">Card <?php echo $index + 1; ?></h4>
                            <button type="button" onclick="removeCardById(<?php echo $card['id']; ?>)" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white px-3 py-1 rounded text-sm transition-colors">
                                Remove
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Title</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][title]" value="<?php echo htmlspecialchars($card['card_title']); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Image (Icon)</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][image]" value="<?php echo htmlspecialchars($card['card_image']); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                                <button type="button" onclick="uploadImage('cards[<?php echo $card['id']; ?>][image]')" 
                                        class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Description</label>
                                <textarea name="cards[<?php echo $card['id']; ?>][description]" rows="3" 
                                          class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($card['card_description']); ?></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Card Link (optional)</label>
                                <input type="text" name="cards[<?php echo $card['id']; ?>][link]" value="<?php echo htmlspecialchars($card['card_link']); ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-carelineBlue mb-2">Display Order</label>
                                <input type="number" name="cards[<?php echo $card['id']; ?>][order]" value="<?php echo $card['display_order']; ?>" 
                                       class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                            </div>
                        </div>
                        <input type="hidden" name="cards[<?php echo $card['id']; ?>][card_id]" value="<?php echo $card['id']; ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" onclick="addCard('values', <?php echo isset($valuesSection['id']) ? $valuesSection['id'] : 0; ?>)" class="mt-4 bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    + Add Value Card
                </button>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php#Values" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
                    Preview
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Call to Action Section -->
<div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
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
            
            <?php
            $aboutCtaContent = getPageContent('about', 'call_to_action');
            $aboutCtaData = $aboutCtaContent ? json_decode($aboutCtaContent['content_data'], true) : [];
            ?>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">CTA Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($aboutCtaData['title'] ?? 'Your next delivery done right'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">CTA Description</label>
                    <textarea name="description" rows="4" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue"><?php echo htmlspecialchars($aboutCtaData['description'] ?? 'Whether it\'s across town or across Malawi, we\'re here to deliver your packages with care, speed, and security because every delivery deserves attention, and every customer deserves peace of mind.'); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Button Text</label>
                    <input type="text" name="button_text" value="<?php echo htmlspecialchars($aboutCtaData['button_text'] ?? 'Contact Us'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">CTA Background Image</label>
                    <input type="text" name="cta_image" value="<?php echo htmlspecialchars($aboutCtaData['cta_image'] ?? 'images/cta image.jpg'); ?>" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    <button type="button" onclick="uploadImage('cta_image')" class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button type="submit" class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded">
                    Save Changes
                </button>
                <a href="../about.php#call-to-action" target="_blank" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-4 rounded">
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

function addExpertiseCard() {
    addCard('expertise', <?php echo isset($expertiseSection['id']) ? $expertiseSection['id'] : 0; ?>);
}

function addValueCard() {
    addCard('values', <?php echo isset($valuesSection['id']) ? $valuesSection['id'] : 0; ?>);
}
</script>

