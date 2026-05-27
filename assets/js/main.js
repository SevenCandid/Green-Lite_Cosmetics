/**
 * Green Lite Cosmetics - Public JS
 */

// Mobile Menu Logic (Removed redundant overlay menu)
const mobileMenu = document.getElementById('mobile-menu');
if (mobileMenu) mobileMenu.remove();

// Active Nav Link Highlight
const currentPath = window.location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('.md\\:hidden.fixed.bottom-0 a').forEach(link => {
    if (link.getAttribute('href') === currentPath) {
        link.classList.add('text-primary');
        link.classList.remove('text-gray-400');
    }
});

// Global Cart Management
let cart = JSON.parse(localStorage.getItem('gl_cart')) || [];

function updateCartUI() {
    const cartCounts = document.querySelectorAll('#cart-count');
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    cartCounts.forEach(count => {
        if (totalItems > 0) {
            count.textContent = totalItems;
            count.classList.remove('hidden');
        } else {
            count.classList.add('hidden');
        }
    });
}

function addToCart(id, name, price, image) {
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ id, name, price, image, quantity: 1 });
    }
    saveCart();
    updateCartUI();
    
    // Simple toast notification (Modified for mobile)
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 left-4 right-4 md:left-auto md:right-8 bg-gray-900/95 backdrop-blur text-white px-6 py-4 rounded-2xl shadow-2xl z-[100] transform transition duration-500 -translate-y-20 opacity-0';
    toast.innerHTML = `<div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        <span class="text-sm font-medium">${name} added to cart</span>
    </div>`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.classList.remove('-translate-y-20', 'opacity-0'); }, 10);
    setTimeout(() => { toast.classList.add('-translate-y-10', 'opacity-0'); }, 3000);
    setTimeout(() => { toast.remove(); }, 3600);
}

function saveCart() {
    localStorage.setItem('gl_cart', JSON.stringify(cart));
}

// Hero Carousel Logic
function initHeroCarousel() {
    const slides = document.querySelectorAll('.carousel-slide');
    if (slides.length <= 1) return;

    let currentSlide = 0;
    setInterval(() => {
        slides[currentSlide].classList.replace('opacity-100', 'opacity-0');
        slides[currentSlide].classList.replace('z-10', 'z-0');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.replace('opacity-0', 'opacity-100');
        slides[currentSlide].classList.replace('z-0', 'z-10');
    }, 5000);
}

// Run on window load
window.addEventListener('load', () => {
    updateCartUI();
    initHeroCarousel();
});
