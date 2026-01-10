<?php
require_once 'config/config.php';
requireLogin();

$error = '';
$success = '';

// Get current user info
$conn = getDBConnection();
$userId = $_SESSION['admin_user_id'];
$userQuery = $conn->prepare("SELECT username FROM admin_users WHERE id = ?");
$userQuery->bind_param("i", $userId);
$userQuery->execute();
$userResult = $userQuery->get_result();
$currentUser = $userResult->fetch_assoc();
$currentUsername = $currentUser['username'] ?? '';
$userQuery->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = sanitizeInput($_POST['new_username'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($newUsername)) {
        $error = 'Username is required.';
    } elseif (strlen($newUsername) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (empty($currentPassword)) {
        $error = 'Current password is required to make changes.';
    } else {
        // Verify current password first
        $verifyQuery = $conn->prepare("SELECT password FROM admin_users WHERE id = ?");
        $verifyQuery->bind_param("i", $userId);
        $verifyQuery->execute();
        $verifyResult = $verifyQuery->get_result();
        
        if ($verifyResult->num_rows === 1) {
            $user = $verifyResult->fetch_assoc();
            
            if (password_verify($currentPassword, $user['password'])) {
                // Check if username is being changed
                $usernameChanged = ($newUsername !== $currentUsername);
                
                // Check if username already exists (only if changing username)
                if ($usernameChanged) {
                    $checkQuery = $conn->prepare("SELECT id FROM admin_users WHERE username = ? AND id != ?");
                    $checkQuery->bind_param("si", $newUsername, $userId);
                    $checkQuery->execute();
                    $checkResult = $checkQuery->get_result();
                    
                    if ($checkResult->num_rows > 0) {
                        $error = 'Username already exists. Please choose a different username.';
                        $checkQuery->close();
                        $verifyQuery->close();
                        $conn->close();
                    } else {
                        $checkQuery->close();
                    }
                }
                
                // If no error, proceed with updates
                if (empty($error)) {
                    $updateFields = [];
                    $updateParams = [];
                    $updateTypes = '';
                    
                    // Update username if changed
                    if ($usernameChanged) {
                        $updateFields[] = "username = ?";
                        $updateParams[] = $newUsername;
                        $updateTypes .= "s";
                    }
                    
                    // Update password if provided
                    if (!empty($newPassword)) {
                        if ($newPassword !== $confirmPassword) {
                            $error = 'New password and confirmation password do not match.';
                        } elseif (strlen($newPassword) < 6) {
                            $error = 'New password must be at least 6 characters long.';
                        } else {
                            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                            $updateFields[] = "password = ?";
                            $updateParams[] = $hashedPassword;
                            $updateTypes .= "s";
                        }
                    }
                    
                    // Execute update if no errors
                    if (empty($error) && !empty($updateFields)) {
                        $updateParams[] = $userId;
                        $updateTypes .= "i";
                        
                        $sql = "UPDATE admin_users SET " . implode(", ", $updateFields) . " WHERE id = ?";
                        $updateQuery = $conn->prepare($sql);
                        $updateQuery->bind_param($updateTypes, ...$updateParams);
                        
                        if ($updateQuery->execute()) {
                            // Update session if username changed
                            if ($usernameChanged) {
                                $_SESSION['admin_username'] = $newUsername;
                            }
                            
                            $successMessages = [];
                            if ($usernameChanged) {
                                $successMessages[] = 'Username updated successfully!';
                            }
                            if (!empty($newPassword)) {
                                $successMessages[] = 'Password changed successfully!';
                            }
                            $success = implode(' ', $successMessages);
                        } else {
                            $error = 'Failed to update account. Please try again.';
                        }
                        $updateQuery->close();
                    }
                }
            } else {
                $error = 'Current password is incorrect.';
            }
        } else {
            $error = 'User not found.';
        }
        
        $verifyQuery->close();
    }
    
    $conn->close();
}

$pageTitle = 'Account Settings - Admin Panel';
require_once 'includes/header.php';
require_once 'includes/functions.php';
?>

<div class="flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="w-full md:ml-64 flex-1 p-4 md:p-8">
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-carelineBlue">Account Settings</h1>
            <p class="text-carelineBlue mt-2 opacity-75 text-sm md:text-base">Update your username and password</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4 md:p-6 max-w-2xl">
            <?php if ($error): ?>
                <div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="space-y-6">
                <div>
                    <label for="new_username" class="block text-sm font-medium text-carelineBlue mb-2">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="new_username" 
                        name="new_username" 
                        required
                        minlength="3"
                        value="<?php echo htmlspecialchars($currentUsername); ?>"
                        class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"
                        placeholder="Enter your username (min. 3 characters)"
                    >
                    <p class="text-sm text-carelineBlue opacity-75 mt-1">Username must be at least 3 characters long.</p>
                </div>
                
                <div class="border-t border-carelineGreen pt-6">
                    <h3 class="text-lg font-semibold text-carelineBlue mb-4">Change Password</h3>
                    <p class="text-sm text-carelineBlue opacity-75 mb-4">Leave password fields blank if you only want to change your username.</p>
                </div>
                
                <div>
                    <label for="current_password" class="block text-sm font-medium text-carelineBlue mb-2">
                        Current Password <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        required
                        class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"
                        placeholder="Enter your current password (required for any changes)"
                    >
                    <p class="text-sm text-carelineBlue opacity-75 mt-1">Required to verify your identity before making changes.</p>
                </div>
                
                <div>
                    <label for="new_password" class="block text-sm font-medium text-carelineBlue mb-2">
                        New Password (Optional)
                    </label>
                    <input 
                        type="password" 
                        id="new_password" 
                        name="new_password" 
                        minlength="6"
                        class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"
                        placeholder="Enter your new password (min. 6 characters, leave blank to keep current)"
                    >
                    <p class="text-sm text-carelineBlue opacity-75 mt-1">Leave blank if you don't want to change your password.</p>
                </div>
                
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-carelineBlue mb-2">
                        Confirm New Password
                    </label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        minlength="6"
                        class="w-full border border-carelineGreen rounded-md px-3 py-2 text-carelineBlue focus:outline-none focus:ring-2 focus:ring-carelineBlue"
                        placeholder="Confirm your new password"
                    >
                </div>
                
                <div class="flex gap-4 pt-4">
                    <button 
                        type="submit" 
                        class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-6 rounded transition-colors duration-300"
                    >
                        Save Changes
                    </button>
                    <a 
                        href="index.php" 
                        class="bg-carelineGreen hover:bg-carelineBrightGreen text-white font-bold py-2 px-6 rounded transition-colors duration-300 inline-flex items-center"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

