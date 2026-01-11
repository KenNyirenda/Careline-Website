<?php
// Error handling - TEMPORARILY enable errors for debugging
// Change display_errors back to 0 after fixing the issue
ini_set('display_errors', 0);
ini_set('display_startup_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

try {
    require_once __DIR__ . '/config/config.php';
    
    // Check login and redirect if needed
    if (!isLoggedIn()) {
        // Use ADMIN_URL if defined, otherwise build it
        if (defined('ADMIN_URL')) {
            $loginUrl = ADMIN_URL . 'login.php';
        } else {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            $loginUrl = $protocol . '://' . $host . '/admin/login.php';
        }
        header('Location: ' . $loginUrl);
        exit;
    }

    $currentPage = getCurrentPage();
    $pageTitle = ucfirst($currentPage) . ' - Admin Panel';

    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/functions.php';
} catch (Throwable $e) {
    // Catch both Exception and Error (fatal errors)
    error_log("Admin panel error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    // Show detailed error for debugging (REMOVE IN PRODUCTION)
    die("Error loading admin panel:<br><br>" . 
        "Error: " . htmlspecialchars($e->getMessage()) . "<br><br>" .
        "File: " . htmlspecialchars($e->getFile()) . "<br>" .
        "Line: " . $e->getLine() . "<br><br>" .
        "Check error logs for full details or contact administrator.");
}
?>

<div class="flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="w-full md:ml-64 flex-1 p-4 md:p-8">
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-carelineBlue">Edit <?php echo ucfirst($currentPage); ?> Page</h1>
            <p class="text-carelineBlue mt-2 opacity-75 text-sm md:text-base">Manage content for the <?php echo strtolower($currentPage); ?> page</p>
        </div>
        
        <?php
        // Include the appropriate page editor
        $editorFile = 'pages/' . $currentPage . '.php';
        if (file_exists($editorFile)) {
            include $editorFile;
        } else {
            echo '<div class="bg-carelinePaleWhite border border-carelineGreen text-carelineBlue px-4 py-3 rounded">Page editor not found.</div>';
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

