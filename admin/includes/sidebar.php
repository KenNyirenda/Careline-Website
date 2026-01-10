<?php
$currentPage = getCurrentPage();
$pages = [
    'home' => 'Home',
    'about' => 'About Us',
    'contact' => 'Contact Us'
];
?>
<!-- Mobile Menu Overlay -->
<div id="mobileMenuOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden" onclick="toggleMobileMenu()"></div>

<!-- Sidebar -->
<div id="sidebar" class="w-64 bg-carelineBlue text-white fixed h-full overflow-y-auto z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 flex flex-col">
    <!-- Top Section -->
    <div class="flex-shrink-0 p-4 md:p-6 border-b border-carelineBrightGreen">
        <div class="mb-3">
            <img 
                src="../images/icons/Careline logo horizontal green.svg" 
                alt="Careline Logo" 
                class="h-8 w-auto"
            >
        </div>
        <h1 class="text-lg md:text-xl font-bold">Careline CMS</h1>
        <p class="text-xs md:text-sm text-carelinePaleWhite mt-1">Content Management</p>
    </div>
    
    <!-- Scrollable Content Area -->
    <div class="flex-1 overflow-y-auto pb-24">
        <nav class="mt-4 md:mt-6">
            <div class="px-3 mb-2">
                <p class="text-xs font-semibold text-carelinePaleWhite uppercase tracking-wider">Pages</p>
            </div>
            <?php foreach ($pages as $pageKey => $pageName): ?>
                <a href="index.php?page=<?php echo $pageKey; ?>" 
                   class="block px-4 md:px-6 py-2.5 md:py-3 hover:bg-carelineGreen transition-colors <?php echo $currentPage === $pageKey ? 'bg-carelineGreen border-l-4 border-carelineBrightGreen' : ''; ?>">
                    <?php echo htmlspecialchars($pageName); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        
        <div class="mt-4 md:mt-6 px-3 mb-2">
            <p class="text-xs font-semibold text-carelinePaleWhite uppercase tracking-wider">Messages</p>
        </div>
        <a href="messages.php" 
           class="block px-4 md:px-6 py-2.5 md:py-3 hover:bg-carelineGreen transition-colors <?php 
                $currentScript = basename($_SERVER['PHP_SELF']);
                echo ($currentScript === 'messages.php') ? 'bg-carelineGreen border-l-4 border-carelineBrightGreen' : '';
           ?>">
            Contact Messages
        </a>
        
        <div class="mt-4 md:mt-6 px-3 mb-2">
            <p class="text-xs font-semibold text-carelinePaleWhite uppercase tracking-wider">Settings</p>
        </div>
        <a href="change-password.php" 
           class="block px-4 md:px-6 py-2.5 md:py-3 hover:bg-carelineGreen transition-colors mb-4 <?php 
                $currentScript = basename($_SERVER['PHP_SELF']);
                echo ($currentScript === 'change-password.php') ? 'bg-carelineGreen border-l-4 border-carelineBrightGreen' : '';
           ?>">
            Account Settings
        </a>
    </div>
    
    <!-- Fixed Bottom Section -->
    <div class="flex-shrink-0 w-full p-4 border-t border-carelineBrightGreen bg-carelineBlue">
        <!-- <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-carelinePaleWhite">Logged in as:</span>
            <span class="text-sm font-semibold"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        </div> -->
        <a href="logout.php" class="block w-full text-center bg-carelineGreen hover:bg-carelineBrightGreen text-white py-2 px-4 rounded transition-colors">
            Logout
        </a>
    </div>
</div>

<!-- Mobile Menu Toggle Button -->
<button 
    id="mobileMenuToggle" 
    onclick="toggleMobileMenu()" 
    class="fixed top-4 left-4 z-50 md:hidden bg-carelineBlue text-white p-3 rounded-lg shadow-lg hover:bg-carelineGreen transition-colors"
    aria-label="Toggle menu"
>
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>
</button>

<script>
function toggleMobileMenu() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('mobileMenuOverlay');
    
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
</script>

