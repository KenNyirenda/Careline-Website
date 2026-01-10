// Admin Panel JavaScript Functions

// Toggle section visibility
function toggleSection(sectionId) {
    const content = document.getElementById(sectionId + '-content');
    if (content.style.display === 'none') {
        content.style.display = 'block';
    } else {
        content.style.display = 'none';
    }
}

// Image upload function
function uploadImage(inputName, folder = '') {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    
    input.onchange = function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        const formData = new FormData();
        formData.append('image', file);
        if (folder) {
            formData.append('folder', folder);
        }
        
        // Show loading state
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Uploading...';
        button.disabled = true;
        
        fetch('api/upload.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the corresponding input field
                const targetInput = document.querySelector(`input[name="${inputName}"]`);
                if (targetInput) {
                    targetInput.value = data.url;
                    // Show preview if possible
                    showImagePreview(targetInput, data.url);
                }
                alert('Image uploaded successfully!');
            } else {
                alert('Upload failed: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Upload failed. Please try again.');
        })
        .finally(() => {
            button.textContent = originalText;
            button.disabled = false;
        });
    };
    
    input.click();
}

// Show image preview
function showImagePreview(input, imageUrl) {
    // Remove existing preview if any
    const existingPreview = input.parentElement.querySelector('.image-preview');
    if (existingPreview) {
        existingPreview.remove();
    }
    
    // Create preview element
    const preview = document.createElement('div');
    preview.className = 'image-preview mt-2';
    preview.innerHTML = `
        <img src="${imageUrl}" alt="Preview" class="max-w-xs h-32 object-cover rounded border">
    `;
    input.parentElement.appendChild(preview);
}

// Card management functions
let cardCounter = 0;

function addCard(sectionName, sectionId) {
    const container = document.getElementById(sectionName + '-cards-container');
    if (!container) {
        console.error('Container not found:', sectionName + '-cards-container');
        return;
    }
    
    cardCounter++;
    const cardId = 'new_' + Date.now() + '_' + cardCounter;
    const cardIndex = container.querySelectorAll('.card-item').length + 1;
    
    // Check if this is testimonials section - use different structure
    const isTestimonials = sectionName === 'testimonials';
    
    let cardHtml;
    if (isTestimonials) {
        // Testimonials structure: Image, Customer Name, Position, Description
        cardHtml = `
        <div class="card-item border border-carelineGreen rounded-lg p-4 bg-carelinePaleWhite" data-card-id="${cardId}">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-semibold text-carelineBlue">Testimonial ${cardIndex}</h4>
                <button type="button" onclick="removeCard('${cardId}')" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white px-3 py-1 rounded text-sm transition-colors">
                    Remove
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Customer Image</label>
                    <input type="text" name="cards[${cardId}][image]" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    <button type="button" onclick="uploadImage('cards[${cardId}][image]')" 
                            class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                </div>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Customer Name</label>
                    <input type="text" name="cards[${cardId}][title]" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Position in Company <span class="text-xs text-gray-500">(e.g., CEO, Lilongwe Water Board)</span></label>
                    <input type="text" name="cards[${cardId}][link]" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Testimonial Description</label>
                    <textarea name="cards[${cardId}][description]" rows="3" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Display Order</label>
                    <input type="number" name="cards[${cardId}][order]" value="${cardIndex}" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
        </div>
        `;
    } else {
        // Default structure for other sections
        cardHtml = `
        <div class="card-item border border-carelineGreen rounded-lg p-4 bg-carelinePaleWhite" data-card-id="${cardId}">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-semibold text-carelineBlue">Card ${cardIndex}</h4>
                <button type="button" onclick="removeCard('${cardId}')" class="bg-carelineGreen hover:bg-carelineBrightGreen text-white px-3 py-1 rounded text-sm transition-colors">
                    Remove
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Card Title</label>
                    <input type="text" name="cards[${cardId}][title]" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Card Image</label>
                    <input type="text" name="cards[${cardId}][image]" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                    <button type="button" onclick="uploadImage('cards[${cardId}][image]')" 
                            class="mt-2 text-sm text-carelineBlue hover:text-carelineGreen">Upload Image</button>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Card Description</label>
                    <textarea name="cards[${cardId}][description]" rows="3" 
                              class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Card Link (optional)</label>
                    <input type="text" name="cards[${cardId}][link]" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-carelineBlue mb-2">Display Order</label>
                    <input type="number" name="cards[${cardId}][order]" value="${cardIndex}" 
                           class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue">
                </div>
            </div>
        </div>
        `;
    }
    
    container.insertAdjacentHTML('beforeend', cardHtml);
}

function removeCard(cardId) {
    const cardElement = document.querySelector(`[data-card-id="${cardId}"]`);
    if (cardElement && confirm('Are you sure you want to remove this card?')) {
        cardElement.remove();
    }
}

function removeCardById(cardId) {
    if (confirm('Are you sure you want to delete this card? This action cannot be undone.')) {
        fetch('api/cards.php?action=delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'card_id=' + cardId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cardElement = document.querySelector(`[data-card-id="${cardId}"]`);
                if (cardElement) {
                    cardElement.remove();
                }
                alert('Card deleted successfully!');
            } else {
                alert('Error deleting card: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting card. Please try again.');
        });
    }
}

// Testimonial card functions
function addTestimonialCard() {
    addCard('testimonials', 0);
}

// Expertise card functions
function addExpertiseCard() {
    addCard('expertise', 0);
}

// Value card functions
function addValueCard() {
    addCard('values', 0);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // All sections expanded by default
    const sections = document.querySelectorAll('[id$="-content"]');
    sections.forEach(section => {
        section.style.display = 'block';
    });
});

