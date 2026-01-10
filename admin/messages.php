<?php
require_once 'config/config.php';
requireLogin();

// Handle message deletion
$deleteSuccess = '';
$deleteError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message'])) {
    $messageId = intval($_POST['message_id'] ?? 0);
    
    if ($messageId > 0) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->bind_param("i", $messageId);
        
        if ($stmt->execute()) {
            $deleteSuccess = 'Message deleted successfully.';
        } else {
            $deleteError = 'Failed to delete message.';
        }
        
        $stmt->close();
        $conn->close();
    }
}

// Get all messages from database
$conn = getDBConnection();
$messages = [];

// Check if table exists, if not create it
$conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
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

$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
$conn->close();

$pageTitle = 'Contact Messages - Admin Panel';
require_once 'includes/header.php';
require_once 'includes/functions.php';
?>

<div class="flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="w-full md:ml-64 flex-1 p-4 md:p-8">
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-carelineBlue">Contact Messages</h1>
            <p class="text-carelineBlue mt-2 opacity-75 text-sm md:text-base">View and manage contact form submissions</p>
        </div>
        
        <?php if ($deleteSuccess): ?>
            <div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($deleteSuccess); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($deleteError): ?>
            <div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($deleteError); ?>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <?php if (empty($messages)): ?>
                <div class="text-center py-10">
                    <p class="text-carelineBlue text-lg">No messages yet.</p>
                    <p class="text-carelineBlue opacity-75 mt-2">Contact form submissions will appear here.</p>
                </div>
            <?php else: ?>
                <div class="mb-4">
                    <p class="text-carelineBlue">
                        <strong>Total Messages:</strong> <?php echo count($messages); ?>
                    </p>
                </div>
                
                <div class="overflow-x-auto -mx-4 md:mx-0">
                    <table class="w-full border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-carelinePaleWhite">
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm">Date</th>
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm">Name</th>
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm hidden md:table-cell">Email</th>
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm hidden lg:table-cell">Phone</th>
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm">Message</th>
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm hidden md:table-cell">Email Sent</th>
                                <th class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-left text-carelineBlue font-semibold text-xs md:text-sm">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr class="hover:bg-carelinePaleWhite transition-colors">
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-carelineBlue text-xs md:text-sm">
                                        <?php 
                                            $date = new DateTime($msg['created_at']);
                                            echo $date->format('M d, Y') . '<br>' . $date->format('H:i:s');
                                        ?>
                                    </td>
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-carelineBlue text-xs md:text-sm">
                                        <strong><?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['surname']); ?></strong>
                                        <div class="md:hidden mt-1">
                                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="text-carelineGreen hover:text-carelineBrightGreen text-xs block">
                                                <?php echo htmlspecialchars($msg['email']); ?>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-carelineBlue text-xs md:text-sm hidden md:table-cell">
                                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="text-carelineGreen hover:text-carelineBrightGreen">
                                            <?php echo htmlspecialchars($msg['email']); ?>
                                        </a>
                                    </td>
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-carelineBlue text-xs md:text-sm hidden lg:table-cell">
                                        <a href="tel:<?php echo htmlspecialchars($msg['phone']); ?>" class="text-carelineGreen hover:text-carelineBrightGreen">
                                            <?php echo htmlspecialchars($msg['phone']); ?>
                                        </a>
                                    </td>
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-carelineBlue text-xs md:text-sm max-w-xs">
                                        <div class="truncate" title="<?php echo htmlspecialchars($msg['message']); ?>">
                                            <?php echo htmlspecialchars(substr($msg['message'], 0, 30)); ?>
                                            <?php if (strlen($msg['message']) > 30): ?>...<?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3 text-center hidden md:table-cell">
                                        <?php if ($msg['email_sent'] == 1): ?>
                                            <span class="bg-carelineGreen text-white px-2 py-1 rounded text-xs">Yes</span>
                                        <?php else: ?>
                                            <span class="bg-carelinePaleWhite text-carelineBlue px-2 py-1 rounded text-xs">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="border border-carelineGreen px-2 md:px-4 py-2 md:py-3">
                                        <div class="flex flex-col md:flex-row gap-2">
                                            <button 
                                                onclick="showMessageDetails(<?php echo htmlspecialchars(json_encode($msg)); ?>)" 
                                                class="bg-carelineBlue hover:bg-carelineGreen text-white px-2 md:px-3 py-1 rounded text-xs md:text-sm transition-colors"
                                            >
                                                View
                                            </button>
                                            <form method="POST" action="" class="inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                <input type="hidden" name="delete_message" value="1">
                                                <button 
                                                    type="submit"
                                                    class="bg-carelineGreen hover:bg-carelineBrightGreen text-white px-2 md:px-3 py-1 rounded text-xs md:text-sm transition-colors w-full md:w-auto"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Message Details Modal -->
<div id="messageModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-4 md:p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-carelineBlue">Message Details</h2>
                <button onclick="closeMessageModal()" class="text-carelineBlue hover:text-carelineGreen text-2xl">&times;</button>
            </div>
            
            <div id="messageContent" class="space-y-4">
                <!-- Message details will be inserted here -->
            </div>
            
            <div class="mt-6 flex justify-end">
                <button onclick="closeMessageModal()" class="bg-carelineBlue hover:bg-carelineGreen text-white px-6 py-2 rounded transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function showMessageDetails(message) {
    const modal = document.getElementById('messageModal');
    const content = document.getElementById('messageContent');
    
    const date = new Date(message.created_at);
    const formattedDate = date.toLocaleString();
    
    content.innerHTML = `
        <div class="border-b border-carelineGreen pb-4">
            <p class="text-sm text-carelineBlue opacity-75">Date & Time</p>
            <p class="text-carelineBlue font-semibold">${formattedDate}</p>
        </div>
        
        <div class="border-b border-carelineGreen pb-4">
            <p class="text-sm text-carelineBlue opacity-75">Name</p>
            <p class="text-carelineBlue font-semibold">${escapeHtml(message.first_name)} ${escapeHtml(message.surname)}</p>
        </div>
        
        <div class="border-b border-carelineGreen pb-4">
            <p class="text-sm text-carelineBlue opacity-75">Email</p>
            <p class="text-carelineBlue">
                <a href="mailto:${escapeHtml(message.email)}" class="text-carelineGreen hover:text-carelineBrightGreen">
                    ${escapeHtml(message.email)}
                </a>
            </p>
        </div>
        
        <div class="border-b border-carelineGreen pb-4">
            <p class="text-sm text-carelineBlue opacity-75">Phone</p>
            <p class="text-carelineBlue">
                <a href="tel:${escapeHtml(message.phone)}" class="text-carelineGreen hover:text-carelineBrightGreen">
                    ${escapeHtml(message.phone)}
                </a>
            </p>
        </div>
        
        <div class="border-b border-carelineGreen pb-4">
            <p class="text-sm text-carelineBlue opacity-75">IP Address</p>
            <p class="text-carelineBlue">${escapeHtml(message.ip_address || 'Unknown')}</p>
        </div>
        
        <div class="border-b border-carelineGreen pb-4">
            <p class="text-sm text-carelineBlue opacity-75">Email Sent</p>
            <p class="text-carelineBlue">
                ${message.email_sent == 1 ? '<span class="bg-carelineGreen text-white px-2 py-1 rounded text-xs">Yes</span>' : '<span class="bg-carelinePaleWhite text-carelineBlue px-2 py-1 rounded text-xs">No</span>'}
            </p>
        </div>
        
        <div>
            <p class="text-sm text-carelineBlue opacity-75 mb-2">Message</p>
            <div class="bg-carelinePaleWhite p-4 rounded border border-carelineGreen">
                <p class="text-carelineBlue whitespace-pre-wrap">${escapeHtml(message.message)}</p>
            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
}

function closeMessageModal() {
    document.getElementById('messageModal').classList.add('hidden');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal on outside click
document.getElementById('messageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeMessageModal();
    }
});
</script>

<?php include 'includes/footer.php'; ?>

