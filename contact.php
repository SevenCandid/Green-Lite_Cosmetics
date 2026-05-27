<?php include 'includes/header.php'; ?>

<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-24 items-center">
            <div>
                <h1 class="text-5xl font-display font-bold text-gray-900 leading-tight">We'd Love to <span class="text-primary italic">Hear From You</span></h1>
                <p class="mt-8 text-lg text-gray-600 leading-relaxed">Whether you have a question about our ingredients, need help with an order, or just want to share your glow story—our team is here for you.</p>
                
                <div class="mt-12 space-y-8">
                    <div class="flex items-start space-x-6">
                        <div class="bg-pink-100 p-4 rounded-2xl text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Email Us</h4>
                            <p class="text-gray-500"><?= e($shop['contact_email'] ?? 'hello@greenlite.com') ?></p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-6">
                        <div class="bg-pink-100 p-4 rounded-2xl text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Visit Studio</h4>
                            <p class="text-gray-500">123 Beauty Lane, Los Angeles, CA 90001</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] p-10 md:p-16 border border-pink-50 shadow-2xl shadow-pink-100">
                <form class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">My Name is...</label>
                        <input type="text" placeholder="Glow Getter" class="w-full bg-pink-50/50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Reach me at...</label>
                        <input type="email" placeholder="email@example.com" class="w-full bg-pink-50/50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">I want to talk about...</label>
                        <textarea rows="4" placeholder="How can we help?" class="w-full bg-pink-50/50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary outline-none"></textarea>
                    </div>
                    <button type="button" class="w-full bg-primary text-white py-5 rounded-2xl font-bold text-lg shadow-xl shadow-pink-100 hover:bg-primary-dark transition">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
