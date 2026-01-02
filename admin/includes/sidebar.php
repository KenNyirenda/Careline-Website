<?php
$currentPage = getCurrentPage();
$pages = [
    'home' => 'Home',
    'about' => 'About Us',
    'contact' => 'Contact Us'
];
?>
<div class="w-64 bg-gray-800 text-white fixed h-full overflow-y-auto">
    <div class="p-6 border-b border-gray-700">
        <h1 class="text-xl font-bold">Careline CMS</h1>
        <p class="text-sm text-gray-400 mt-1">Content Management</p>
    </div>
    
    <nav class="mt-6">
        <div class="px-3 mb-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pages</p>
        </div>
        <?php foreach ($pages as $pageKey => $pageName): ?>
            <a href="index.php?page=<?php echo $pageKey; ?>" 
               class="block px-6 py-3 hover:bg-gray-700 transition-colors <?php echo $currentPage === $pageKey ? 'bg-gray-700 border-l-4 border-blue-500' : ''; ?>">
                <?php echo htmlspecialchars($pageName); ?>
            </a>
        <?php endforeach; ?>
    </nav>
    
    <div class="absolute bottom-0 w-full p-4 border-t border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">Logged in as:</span>
            <span class="text-sm font-semibold"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        </div>
        <a href="logout.php" class="block w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded transition-colors">
            Logout
        </a>
    </div>
</div>

