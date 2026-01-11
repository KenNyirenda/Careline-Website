<?php
// Error handling
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

try {
    require_once __DIR__ . '/config/config.php';
    
    // Initialize database on first access (if not already done)
    if (function_exists('initDatabase') && defined('DB_HOST') && defined('DB_USER') && defined('DB_PASS') && defined('DB_NAME')) {
        @initDatabase(); // Suppress errors, will log if fails
    }

    // Redirect if already logged in
    if (isLoggedIn()) {
        header('Location: index.php');
        exit;
    }

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = sanitizeInput($_POST['username']);
        $password = $_POST['password'];
        
        $conn = getDBConnection();
        if (!$conn) {
            $error = 'Database connection failed. Please contact administrator.';
        } else {
            $query = @$conn->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
            if ($query) {
                $query->bind_param("s", $username);
                $query->execute();
                $result = $query->get_result();
                
                if ($result && $result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_user_id'] = $user['id'];
                        $_SESSION['admin_username'] = $user['username'];
                        header('Location: index.php');
                        exit;
                    } else {
                        $error = 'Invalid username or password';
                    }
                } else {
                    $error = 'Invalid username or password';
                }
                $query->close();
            } else {
                $error = 'Database query failed. Please contact administrator.';
            }
            $conn->close();
        }
    }
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    $error = 'An error occurred. Please try again or contact administrator.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Careline CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --careline-blue: hsl(259, 73%, 28%);
            --careline-bright-blue: hsl(259, 73%, 35%);
            --careline-green: hsl(168, 100%, 42%);
            --careline-gradient-green: hsl(168, 60%, 42%);
            --careline-bright-green: hsl(168, 100%, 47%);
            --careline-white: hsl(0, 0%, 85%);
            --careline-pale-white: hsla(0, 0%, 85%, 0.6);
        }
        .bg-carelineBlue { background-color: var(--careline-blue); }
        .bg-carelineGreen { background-color: var(--careline-green); }
        .bg-carelineBrightGreen { background-color: var(--careline-bright-green); }
        .bg-carelinePaleWhite { background-color: var(--careline-pale-white); }
        .text-carelineBlue { color: var(--careline-blue); }
        .text-carelineGreen { color: var(--careline-green); }
        .text-carelineBrightGreen { color: var(--careline-bright-green); }
        .border-carelineBlue { border-color: var(--careline-blue); }
        .border-carelineGreen { border-color: var(--careline-green); }
        .hover\:bg-carelineGreen:hover { background-color: var(--careline-green); }
        .hover\:bg-carelineBrightGreen:hover { background-color: var(--careline-bright-green); }
        .hover\:text-carelineBlue:hover { color: var(--careline-blue); }
        .focus\:ring-carelineBlue:focus { --tw-ring-color: var(--careline-blue); }
        .focus\:ring-carelineGreen:focus { --tw-ring-color: var(--careline-green); }
    </style>
</head>
<body class="bg-carelinePaleWhite flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <div class="flex justify-center mb-6">
            <img 
                src="../images/icons/Careline logo horizontal blue.svg" 
                alt="Careline Logo" 
                class="h-8 w-auto"
            >
        </div>
        <h1 class="text-3xl font-bold text-center mb-2 text-carelineBlue">Careline CMS</h1>
        <!-- <h2 class="text-xl text-center mb-8 text-carelineBlue opacity-75">Admin Login</h2> -->
        
        <?php if ($error): ?>
            <div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label for="username" class="block text-carelineBlue text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" required
                    class="shadow appearance-none border border-carelineGreen rounded w-full py-2 px-3 text-carelineBlue leading-tight focus:outline-none focus:ring-2 focus:ring-carelineBlue">
            </div>
            
            <div class="mb-6">
                <label for="password" class="block text-carelineBlue text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required
                    class="shadow appearance-none border border-carelineGreen rounded w-full py-2 px-3 text-carelineBlue leading-tight focus:outline-none focus:ring-2 focus:ring-carelineBlue">
            </div>
            
            <button type="submit" 
                class="bg-carelineBlue hover:bg-carelineGreen text-white font-bold py-2 px-4 rounded w-full focus:outline-none focus:ring-2 focus:ring-carelineGreen transition-colors duration-300">
                Login
            </button>
        </form>
    </div>
</body>
</html>

