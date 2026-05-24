<?php get_header(); ?>
    <!-- TopNavBar -->
    <!-- TopNavBar -->
    <header class="w-full sticky top-0 z-50 bg-background/80 backdrop-blur-md border-b-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)]">
        <nav class="flex justify-between items-center h-20 px-margin-mobile md:px-margin-desktop max-w-[1280px] mx-auto">
            <div class="font-display text-headline-md font-bold text-on-surface">TECH_SYS_PORTFOLIO</div>
            <div class="hidden md:flex items-center gap-gutter">
                <a class="font-body-md text-body-md text-primary font-bold underline decoration-4 underline-offset-8" href="<?php echo home_url('/'); ?>">Home</a>
                <a class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors" href="<?php echo home_url('/services'); ?>">Services</a>
                <a class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors" href="<?php echo home_url('/portofolio'); ?>">Portfolio</a>
                <a class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors" href="<?php echo home_url('/contact'); ?>">Contact</a>
                <button class="bg-on-primary-container text-on-surface border-4 border-on-surface px-6 py-2 font-display font-bold shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none active:translate-x-2 active:translate-y-2 transition-all">
                    Get Quote
                </button>
            </div>
            <button class="md:hidden p-2 border-2 border-on-surface">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </nav>
    </header>
    <main class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg relative overflow-hidden">
        <!-- Background Blobs -->
        <div class="absolute -top-20 -left-20 w-96 h-96 bg-primary/5 organic-blob blur-3xl -z-10 animate-pulse"></div>
        <div class="absolute top-1/2 -right-20 w-[500px] h-[500px] bg-secondary/5 organic-blob-alt blur-3xl -z-10 animate-pulse" style="animation-delay: 2s"></div>
        <!-- Hero Section -->
        <section class="mb-20 text-center md:text-left relative">
            <div class="inline-block px-4 py-1 bg-primary/10 text-primary rounded-full font-label-sm text-label-sm mb-4">LAYANAN EKOSISTEM</div>
            <h1 class="font-display text-display text-on-surface mb-stack-md leading-tight">SOLUSI_TEKNOLOGI</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
                Solusi teknologi terintegrasi. Dari baris kode hingga sirkuit perangkat keras, kami membangun sistem yang tahan lama dan berperforma tinggi dengan pendekatan desain yang humanis.
            </p>
        </section>
        <!-- Services Section -->
        <div class="space-y-24">
            <!-- 1. Web & System Development -->
            <section class="relative">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="w-full md:w-1/2 relative">
                        <div class="aspect-square bg-primary/10 organic-blob flex items-center justify-center relative overflow-hidden group">
                            <div class="absolute inset-0 bg-primary/5 organic-blob scale-110 rotate-12 group-hover:rotate-45 transition-transform duration-1000"></div>
                            <span class="material-symbols-outlined text-[160px] text-primary relative z-10" style="font-variation-settings: 'FILL' 1;">code</span>
                        </div>
                        <!-- Decorative floating element -->
                        <div class="absolute -bottom-4 -right-4 bg-white p-4 rounded-2xl soft-shadow border border-outline-variant/20 flex gap-3 items-center">
                            <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-secondary-container text-sm">terminal</span>
                            </div>
                            <div>
                                <div class="text-xs font-bold">Uptime Status</div>
                                <div class="text-[10px] text-green-500 font-bold">99.9% OPTIMAL</div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <div class="flex flex-wrap gap-2 mb-stack-md">
                            <span class="bg-secondary-container/30 text-on-secondary-container px-4 py-1.5 rounded-full font-label-sm text-label-sm">ARCHITECTURE</span>
                            <span class="bg-secondary-container/30 text-on-secondary-container px-4 py-1.5 rounded-full font-label-sm text-label-sm">BACKEND</span>
                        </div>
                        <h2 class="font-display text-headline-lg mb-4">WEB &amp; SYSTEM DEVELOPMENT</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-8">
                            Kami mengembangkan sistem perangkat lunak yang skalabel dengan fokus pada arsitektur bersih dan performa optimal. Menggunakan stack teknologi modern untuk memastikan bisnis Anda berjalan tanpa hambatan.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                            <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-outline-variant/30 soft-shadow">
                                <span class="material-symbols-outlined text-primary">verified</span>
                                <span class="text-sm font-bold">Custom ERP/CRM</span>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-outline-variant/30 soft-shadow">
                                <span class="material-symbols-outlined text-primary">verified</span>
                                <span class="text-sm font-bold">Progressive Web Apps</span>
                            </div>
                        </div>
                        <button class="bg-primary text-on-primary px-8 py-3 rounded-full font-bold flex items-center gap-2 hover:translate-x-2 transition-all">
                            PELAJARI LEBIH LANJUT <span class="material-symbols-outlined">arrow_right_alt</span>
                        </button>
                    </div>
                </div>
            </section>
            <!-- 2. Design & Photography -->
            <section class="relative">
                <div class="flex flex-col md:flex-row-reverse items-center gap-12">
                    <div class="w-full md:w-1/2 relative">
                        <div class="aspect-square bg-tertiary-container/10 organic-blob-alt flex items-center justify-center relative overflow-hidden group">
                            <div class="absolute inset-0 bg-tertiary-container/5 organic-blob-alt scale-110 -rotate-12 group-hover:-rotate-45 transition-transform duration-1000"></div>
                            <span class="material-symbols-outlined text-[160px] text-tertiary relative z-10" style="font-variation-settings: 'FILL' 1;">palette</span>
                        </div>
                        <!-- Decorative element -->
                        <div class="absolute -top-4 -left-4 bg-white p-4 rounded-2xl soft-shadow border border-outline-variant/20 flex flex-col gap-2">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-primary ring-2 ring-white"></div>
                                <div class="w-8 h-8 rounded-full bg-secondary ring-2 ring-white"></div>
                                <div class="w-8 h-8 rounded-full bg-tertiary ring-2 ring-white"></div>
                            </div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Active Palette</div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <div class="flex flex-wrap gap-2 mb-stack-md">
                            <span class="bg-tertiary-fixed-dim/30 text-on-tertiary-fixed px-4 py-1.5 rounded-full font-label-sm text-label-sm">UI/UX DESIGN</span>
                            <span class="bg-tertiary-fixed-dim/30 text-on-tertiary-fixed px-4 py-1.5 rounded-full font-label-sm text-label-sm">BRANDING</span>
                        </div>
                        <h2 class="font-display text-headline-lg mb-4">DESIGN &amp; PHOTO</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-8">
                            Estetika bertemu fungsionalitas. Kami menciptakan identitas visual yang kuat dan antarmuka pengguna yang intuitif, didukung oleh dokumentasi fotografi profesional.
                        </p>
                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="p-6 bg-surface-container-low rounded-2xl border border-outline-variant/30">
                                <h4 class="font-bold text-primary mb-2">DESIGN</h4>
                                <p class="text-xs leading-relaxed text-on-surface-variant">UI/UX, Branding &amp; Design Systems.</p>
                            </div>
                            <div class="p-6 bg-surface-container-low rounded-2xl border border-outline-variant/30">
                                <h4 class="font-bold text-secondary mb-2">PHOTO</h4>
                                <p class="text-xs leading-relaxed text-on-surface-variant">Product &amp; Company Profile Photography.</p>
                            </div>
                        </div>
                        <button class="bg-on-surface text-surface px-8 py-3 rounded-full font-bold flex items-center gap-2 hover:translate-x-2 transition-all">
                            LIHAT PORTFOLIO <span class="material-symbols-outlined">auto_awesome</span>
                        </button>
                    </div>
                </div>
            </section>
            <!-- 3. Hardware Repair -->
            <section class="relative">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="w-full md:w-1/2 relative">
                        <div class="aspect-square bg-on-surface/5 organic-blob flex items-center justify-center relative overflow-hidden group">
                            <div class="absolute inset-0 bg-on-surface/5 organic-blob scale-110 rotate-6 group-hover:rotate-12 transition-transform duration-1000"></div>
                            <span class="material-symbols-outlined text-[160px] text-on-surface relative z-10" style="font-variation-settings: 'FILL' 1;">memory</span>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <div class="flex flex-wrap gap-2 mb-stack-md">
                            <span class="bg-surface-container-highest text-on-surface px-4 py-1.5 rounded-full font-label-sm text-label-sm">PRECISION REPAIR</span>
                        </div>
                        <h2 class="font-display text-headline-lg mb-4">HARDWARE REPAIR</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-8">
                            Layanan perbaikan laptop dan sistem perangkat keras dengan diagnosa mendalam. Dari penggantian komponen hingga optimalisasi termal.
                        </p>
                        <!-- Console UI -->
                        <div class="bg-on-surface p-6 rounded-2xl soft-shadow font-mono text-xs overflow-hidden mb-8 border border-white/10">
                            <div class="flex gap-1.5 mb-4">
                                <div class="w-2.5 h-2.5 rounded-full bg-error"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-yellow-500"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>
                            </div>
                            <div class="space-y-1">
                                <p class="text-secondary-fixed-dim"># system_status --check</p>
                                <p class="text-surface-variant/60">&gt; Scanning hardware architecture...</p>
                                <p class="text-green-400">&gt; CPU_THERMAL: 38°C (Cool)</p>
                                <p class="text-secondary-container">&gt; MEMORY_INTEGRITY: 100%</p>
                            </div>
                        </div>
                        <button class="bg-primary text-on-primary px-8 py-3 rounded-full font-bold flex items-center gap-2 hover:translate-x-2 transition-all">
                            BOOK REPAIR <span class="material-symbols-outlined">precision_manufacturing</span>
                        </button>
                    </div>
                </div>
            </section>
        </div>
        <!-- Contact CTA -->
        <section class="mt-32 mb-16">
            <div class="bg-primary p-12 rounded-[2.5rem] relative overflow-hidden text-center md:text-left">
                <!-- Background Decoration -->
                <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/10 organic-blob blur-3xl"></div>
                <div class="absolute -left-20 top-0 w-64 h-64 bg-secondary/10 organic-blob-alt blur-2xl"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="max-w-xl">
                        <h3 class="font-display text-headline-lg text-on-primary mb-4 leading-tight">Punya Proyek Khusus?</h3>
                        <p class="font-body-lg text-on-primary/80">
                            Konsultasikan kebutuhan teknologi Anda dengan tim ahli kami secara gratis hari ini. Kami siap mewujudkan visi digital Anda.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                        <button class="bg-white text-primary px-8 py-4 rounded-full font-bold hover:shadow-xl hover:scale-105 transition-all">
                            HUBUNGI WHATSAPP
                        </button>
                        <button class="bg-primary-container text-on-primary px-8 py-4 rounded-full font-bold border border-white/20 hover:bg-primary-container/80 transition-all">
                            KIRIM EMAIL
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php get_footer(); ?>