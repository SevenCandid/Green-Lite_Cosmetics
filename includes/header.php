<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

$shop = getShopSettings($pdo, SHOP_ID);
$primaryColor = $shop['primary_color'] ?? '#FBCFE8'; // Default Soft Pink
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($shop['name'] ?? 'Green Lite Cosmetics') ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '<?= $primaryColor ?>',
                        'primary-dark': '#f472b6',
                        'soft-nude': '#FFF5F5',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fdfaf9;
        }

        .font-display {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>

<body class="text-gray-800">
    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-xl sticky top-0 z-50 border-b border-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 md:h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php" class="text-xl md:text-2xl font-display font-bold tracking-tight text-gray-900">
                        GREEN <span class="text-primary italic">LITE</span>
                    </a>
                </div>
                <!-- Desktop Nav -->
                <div class="hidden md:flex space-x-10">
                    <a href="index.php" class="text-gray-600 hover:text-primary font-medium transition">Home</a>
                    <a href="shop.php" class="text-gray-600 hover:text-primary font-medium transition">Shop</a>
                    <a href="gallery.php" class="text-gray-600 hover:text-primary font-medium transition">Gallery</a>
                    <a href="contact.php" class="text-gray-600 hover:text-primary font-medium transition">Contact</a>
                </div>
                <!-- Icons -->
                <div class="flex items-center space-x-4">
                    <a href="cart.php" class="relative p-2 text-gray-600 hover:text-primary transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:h-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span id="cart-count"
                            class="absolute top-1 right-1 bg-primary text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full ring-2 ring-white hidden">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Bottom Navigation (Refined Size) -->
    <div
        class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-t border-pink-50 px-8 py-2.5 flex justify-between items-center shadow-[0_-5px_15px_rgba(251,207,232,0.08)]">
        <a href="index.php" class="flex flex-col items-center gap-0.5 text-gray-400 group [&.active]:text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-[8px] uppercase font-bold tracking-[0.1em]">Home</span>
        </a>
        <a href="shop.php" class="flex flex-col items-center gap-0.5 text-gray-400 group [&.active]:text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span class="text-[8px] uppercase font-bold tracking-[0.1em]">Shop</span>
        </a>
        <a href="gallery.php" class="flex flex-col items-center gap-0.5 text-gray-400 group [&.active]:text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="text-[8px] uppercase font-bold tracking-[0.1em]">Gallery</span>
        </a>
        <a href="cart.php"
            class="relative flex flex-col items-center gap-0.5 text-gray-400 group [&.active]:text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span class="text-[8px] uppercase font-bold tracking-[0.1em]">Cart</span>
        </a>
    </div>