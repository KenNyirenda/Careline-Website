<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Admin Panel'; ?> - Careline CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?php echo ADMIN_URL; ?>assets/admin.js"></script>
    <style>
        [x-cloak] { display: none !important; }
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
<body class="bg-carelinePaleWhite">

