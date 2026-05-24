<footer class="w-full mt-stack-lg bg-on-surface dark:bg-surface-container-lowest border-t border-outline-variant/10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter px-margin-mobile md:px-margin-desktop py-stack-lg max-w-[1280px] mx-auto">
        <div class="space-y-stack-md">
            <div class="font-display text-headline-md text-secondary-fixed dark:text-secondary flex items-center gap-2">
                <div class="w-6 h-6 bg-secondary-fixed rounded-full organic-blob"></div>
                TECH_SYS_SERVICES
            </div>
            <p class="text-surface-variant/60 dark:text-on-surface-variant font-body-md text-sm">
                Membangun masa depan digital dan fisik dengan presisi teknis dan transparansi penuh.
            </p>
            <p class="text-secondary-fixed/40 dark:text-secondary/40 text-xs font-bold">© 2024 TECH_SYS_SERVICES. BUILT TO LAST.</p>
        </div>
        <div class="space-y-stack-md">
            <h4 class="font-display text-headline-md text-secondary-fixed dark:text-secondary">LAYANAN</h4>
            <ul class="space-y-3">
                <li><a class="text-surface-variant/60 dark:text-on-surface-variant hover:text-secondary-fixed-dim transition-colors text-sm" href="#">Web Development</a></li>
                <li><a class="text-surface-variant/60 dark:text-on-surface-variant hover:text-secondary-fixed-dim transition-colors text-sm" href="#">Systems Architecture</a></li>
                <li><a class="text-surface-variant/60 dark:text-on-surface-variant hover:text-secondary-fixed-dim transition-colors text-sm" href="#">Design &amp; Photo</a></li>
                <li><a class="text-surface-variant/60 dark:text-on-surface-variant hover:text-secondary-fixed-dim transition-colors text-sm" href="#">Hardware Repair</a></li>
            </ul>
        </div>
        <div class="space-y-stack-md">
            <h4 class="font-display text-headline-md text-secondary-fixed dark:text-secondary">KONTAK</h4>
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full border border-secondary-fixed/30 flex items-center justify-center text-secondary-fixed hover:bg-secondary-fixed hover:text-on-surface transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-sm">mail</span>
                </div>
                <div class="w-10 h-10 rounded-full border border-secondary-fixed/30 flex items-center justify-center text-secondary-fixed hover:bg-secondary-fixed hover:text-on-surface transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-sm">share</span>
                </div>
                <div class="w-10 h-10 rounded-full border border-secondary-fixed/30 flex items-center justify-center text-secondary-fixed hover:bg-secondary-fixed hover:text-on-surface transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-sm">hub</span>
                </div>
            </div>
            <ul class="space-y-3 mt-4">
                <li><a class="text-surface-variant/60 dark:text-on-surface-variant hover:text-secondary-fixed-dim transition-colors text-sm" href="#">Contact Support</a></li>
                <li><a class="text-surface-variant/60 dark:text-on-surface-variant hover:text-secondary-fixed-dim transition-colors text-sm" href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </div>
</footer>
<script>
    // Subtle animations for interaction
    document.querySelectorAll('.organic-blob').forEach(blob => {
        blob.addEventListener('mousemove', (e) => {
            const rect = blob.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            blob.style.transform = `translate(${(x - rect.width/2)/20}px, ${(y - rect.height/2)/20}px)`;
        });
        blob.addEventListener('mouseleave', () => {
            blob.style.transform = `translate(0, 0)`;
        });
    });
</script>
<script>
        function filterProjects(category) {
            const cards = document.querySelectorAll('.project-card');
            const buttons = document.querySelectorAll('.filter-btn');

            // Update button styles
            buttons.forEach(btn => {
                btn.classList.remove('active', 'bg-primary', 'text-white', 'shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]');
                btn.classList.add('bg-white', 'text-on-surface', 'shadow-[4px_4px_0px_0px_rgba(64,105,242,1)]');
            });

            // Set clicked button to active
            const activeBtn = Array.from(buttons).find(btn =>
                (category === 'all' && btn.innerText.includes('Semua')) ||
                btn.innerText.toLowerCase().includes(category)
            );

            if (activeBtn) {
                activeBtn.classList.add('active', 'bg-primary', 'text-white', 'shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]');
                activeBtn.classList.remove('bg-white', 'text-on-surface', 'shadow-[4px_4px_0px_0px_rgba(64,105,242,1)]');
            }

            // Filter cards with scale animation
            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.classList.remove('hidden');
                    // Small delay to allow layout calculation for hidden
                    requestAnimationFrame(() => {
                        card.style.opacity = '1';
                        card.style.transform = '';
                    });
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.9) translateY(20px)';
                    setTimeout(() => {
                        card.classList.add('hidden');
                    }, 400);
                }
            });
        }
    </script>
</body>

</html>