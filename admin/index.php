<?php
require_once 'config/config.php';
requireLogin();

$currentPage = getCurrentPage();
$pageTitle = ucfirst($currentPage) . ' - Admin Panel';

require_once 'includes/header.php';
require_once 'includes/functions.php';
?>

<div class="flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 flex-1 p-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Edit <?php echo ucfirst($currentPage); ?> Page</h1>
            <p class="text-gray-600 mt-2">Manage content for the <?php echo strtolower($currentPage); ?> page</p>
        </div>
        
        <?php
        // Include the appropriate page editor
        $editorFile = 'pages/' . $currentPage . '.php';
        if (file_exists($editorFile)) {
            include $editorFile;
        } else {
            echo '<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">Page editor not found.</div>';
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

