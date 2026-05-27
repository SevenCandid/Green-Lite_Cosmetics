<!-- Footer -->
<footer class="bg-white border-t border-pink-100 pt-16 pb-8 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <a href="index.php" class="text-2xl font-display font-bold tracking-tight text-gray-900">
                    GREEN <span class="text-primary">LITE</span>
                </a>
                <p class="mt-4 text-gray-500 leading-relaxed max-w-xs">
                    Elevating your natural beauty with sustainable, high-performance cosmetics.
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Shop</h3>
                <ul class="space-y-3">
                    <li><a href="shop.php" class="text-gray-500 hover:text-primary transition">All Products</a></li>
                    <li><a href="shop.php?category=Skincare"
                            class="text-gray-500 hover:text-primary transition">Skincare</a></li>
                    <li><a href="shop.php?category=Makeup"
                            class="text-gray-500 hover:text-primary transition">Makeup</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Brand</h3>
                <ul class="space-y-3">
                    <li><a href="gallery.php" class="text-gray-500 hover:text-primary transition">Gallery</a></li>
                    <li><a href="contact.php" class="text-gray-500 hover:text-primary transition">Contact Us</a></li>
                    <li><a href="admin/login.php" class="text-gray-400 hover:text-primary transition text-xs">Admin
                            Login</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Newsletter</h3>
                <form class="mt-4 flex">
                    <input type="email" placeholder="Email address"
                        class="w-full bg-pink-50 border-none rounded-l-lg px-4 py-2 focus:ring-1 focus:ring-primary text-sm">
                    <button type="button"
                        class="bg-primary text-white px-4 py-2 rounded-r-lg hover:bg-primary-dark transition text-sm font-medium">Join</button>
                </form>
            </div>
        </div>
        <div
            class="border-t border-pink-50 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-400 gap-4">
            <div class="flex flex-col md:flex-row items-center gap-2 md:gap-4">
                <p>&copy; <?= date('Y') ?> Green Lite Cosmetics. All rights reserved.</p>
                <div class="hidden md:block h-4 w-px bg-pink-100"></div>
                <div class="flex items-center gap-1.5">
                    <span class="text-[10px] opacity-60">Handcrafted with ❤️ by</span>
                    <span class="text-[11px] font-bold text-gray-900 tracking-tighter">SEVEN IX</span>
                </div>
            </div>
            <div class="flex space-x-6">
                <span>Privacy Policy</span>
                <span>Terms of Service</span>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>

</html>