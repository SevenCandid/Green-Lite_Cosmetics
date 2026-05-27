<footer
    class="mt-12 py-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 text-gray-400">
    <p class="text-[10px] font-bold uppercase tracking-widest">&copy;
        <?= date('Y') ?>
        <?= e($shop['name'] ?? 'Admin') ?> CMS
    </p>
    <div class="flex items-center gap-2">
        <span class="text-[9px] font-medium opacity-50">Handcrafted with ❤️ by</span>
        <span class="text-[10px] font-bold text-gray-900 tracking-tighter">SEVEN IX</span>
    </div>
</footer>
</main>
</body>

</html>