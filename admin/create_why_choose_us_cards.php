<?php
/**
 * Script to create Why Choose Us cards in the database
 * Run this once to populate the cards with current frontend data
 */

require_once 'config/config.php';
requireLogin();
require_once 'includes/functions.php';

// Get or create the why_choose_us section
$whyChooseUsSection = getPageContent('home', 'why_choose_us');

if (!$whyChooseUsSection) {
    // Create the section if it doesn't exist
    $contentData = [
        'section_title' => 'Why Choose us',
        'heading' => 'We don\'t just deliver. We protect, care, and exceed expectations.'
    ];
    savePageContent('home', 'why_choose_us', $contentData, 'cards');
    $whyChooseUsSection = getPageContent('home', 'why_choose_us');
}

$sectionId = $whyChooseUsSection['id'];

// Check if cards already exist
$existingCards = getSectionCards($sectionId);

if (!empty($existingCards)) {
    echo "<!DOCTYPE html><html><head><title>Cards Already Exist</title></head><body style='font-family: Arial; padding: 20px;'>";
    echo "<h2>Cards already exist!</h2>";
    echo "<p>There are already " . count($existingCards) . " cards in the database.</p>";
    echo "<p><a href='index.php?page=home'>Go back to admin panel</a></p>";
    echo "</body></html>";
    exit;
}

// Define the three cards based on current frontend content
$cards = [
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

// Insert cards into database
$conn = getDBConnection();
$inserted = 0;
$errors = [];

foreach ($cards as $cardData) {
    $query = $conn->prepare("INSERT INTO cards (section_id, card_title, card_description, card_image, card_link, display_order) VALUES (?, ?, ?, ?, ?, ?)");
    $query->bind_param("issssi", 
        $sectionId, 
        $cardData['title'], 
        $cardData['description'], 
        $cardData['image'],
        $cardData['link'],
        $cardData['order']
    );
    
    if ($query->execute()) {
        $inserted++;
    } else {
        $errors[] = "Error inserting card: " . $cardData['title'] . " - " . $conn->error;
    }
    $query->close();
}

$conn->close();

echo "<!DOCTYPE html><html><head><title>Create Cards</title></head><body style='font-family: Arial; padding: 20px;'>";

if ($inserted > 0) {
    echo "<h2 style='color: green;'>Success!</h2>";
    echo "<p>Created $inserted cards in the database.</p>";
    if (!empty($errors)) {
        echo "<p style='color: orange;'>Warnings:</p><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    }
    echo "<p><a href='index.php?page=home' style='background: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go back to admin panel</a></p>";
} else {
    echo "<h2 style='color: red;'>Error</h2>";
    echo "<p>No cards were created. Please check the database connection.</p>";
    if (!empty($errors)) {
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: red;'>$error</li>";
        }
        echo "</ul>";
    }
}

echo "</body></html>";
?>

