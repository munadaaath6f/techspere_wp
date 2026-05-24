<?php get_header(); ?>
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
    <main class="relative">
        <!-- Background Blobs -->
        <div class="blob w-96 h-96 bg-primary top-20 -left-20"></div>
        <div class="blob w-[500px] h-[500px] bg-secondary-container top-1/2 -right-40" style="animation-delay: -5s;"></div>
        <div class="blob w-80 h-80 bg-tertiary top-[80%] left-10" style="animation-delay: -10s;"></div>
        <!-- Hero Section -->
        <section class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg grid grid-cols-1 lg:grid-cols-2 gap-gutter items-center min-h-[819px] relative z-10">
            <div class="order-2 lg:order-1">
                <span class="bg-secondary-container/80 backdrop-blur-sm text-on-secondary-container font-body-md px-4 py-1 border-2 border-on-surface inline-block mb-stack-md rounded-lg shadow-[4px_4px_0px_0px_rgba(64,105,242,1)]">EST. 1998 // V.4.0</span>
                <h1 class="font-display text-headline-lg-mobile md:text-display text-on-surface mb-stack-md leading-none">
                    Solusi Teknologi <br /> <span class="text-primary underline decoration-8 underline-offset-[12px]">Terintegrasi</span>
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl mb-stack-lg border-l-4 border-tertiary-container pl-6 bg-white/30 backdrop-blur-md rounded-r-xl py-4">
                    Membangun masa depan digital dengan ketangguhan perangkat keras dan kecerdasan sistem yang teruji waktu. Profesional, Terukur, Terpercaya.
                </p>
                <div class="flex flex-wrap gap-gutter">
                    <button class="bg-white text-on-surface border-4 border-on-surface px-10 py-4 font-display font-bold text-headline-md shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] active:translate-x-2 active:translate-y-2 active:shadow-none transition-all rounded-xl">
                        Mulai Sekarang
                    </button>
                    <button class="flex items-center gap-stack-sm glass-card text-on-surface-variant border-2 border-on-surface px-10 py-4 font-display font-bold text-headline-md hover:bg-white/50 transition-colors rounded-xl">
                        <span class="material-symbols-outlined">play_circle</span> Lihat Demo
                    </button>
                </div>
            </div>
            <div class="order-1 lg:order-2 flex justify-center items-center relative">
                <div class="absolute -z-10 w-[120%] h-[120%] bg-gradient-to-tr from-primary/20 to-secondary-container/20 rounded-full blur-3xl animate-pulse"></div>
                <div class="relative w-full aspect-square max-w-lg">
                    <img alt="Retro 3D Computer" class="relative z-10 w-full h-auto drop-shadow-[20px_20px_0px_rgba(64,105,242,1)] transition-transform hover:scale-105 duration-700" data-alt="A high-fidelity 3D isometric illustration of a stylized retro-future workstation computer. The computer features a chunky beige chassis with glowing cyan interface elements and intricate mechanical details. It is presented in a bright, clean light-mode studio environment with sharp shadows and a vibrant blue accent palette. The overall aesthetic is Neo-brutalist tech-noir, blending 90s hardware nostalgia with modern high-contrast digital design." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCB90B0rJ-8lN8MEWHU85h0IaaU1k9SkrPbpprZ_ltpzxm7hDejmD_TjfuTbDSsLD77AHmFVc6yqD0srmrh5au8XynFvPRe5Zlv18RNY7KVD5HIfpsaAQ27ZTPPwuUkYKvYFH3lEUQsGHO-lFlsjZF2c_B6uw0Ckww1MsWnrXMQlf3AaEx5QDrUehkTMD6kRMcZ_hn7cRZZkWVsKVELVv8CAGxPHZ_C4OzT90bsOEDf4R1lrVX8tT7eyJi9NKczq3fQ63y33mkB24A" />
                </div>
            </div>
        </section>
        <!-- Services Section -->
        <section class="relative py-stack-lg border-y-4 border-on-surface overflow-hidden">
            <!-- Floating Glass Orbs -->
            <div class="absolute top-20 right-10 w-32 h-32 glass-card rounded-full blur-[2px] border-white/40 shadow-xl animate-bounce" style="animation-duration: 8s"></div>
            <div class="absolute bottom-10 left-20 w-48 h-48 glass-card rounded-full blur-[1px] border-white/20 shadow-2xl animate-pulse"></div>
            <div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop relative z-10">
                <div class="flex justify-between items-end mb-stack-lg">
                    <div class="bg-white/40 backdrop-blur-md p-6 rounded-2xl border border-white/30">
                        <h2 class="font-display text-headline-lg text-on-surface">Layanan Kami</h2>
                        <p class="font-body-md text-on-surface-variant">Keahlian teknis yang melampaui batas standar.</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="flex gap-stack-sm">
                            <button class="p-2 border-2 border-on-surface bg-white neo-brutal-shadow-sm hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all rounded-lg"><span class="material-symbols-outlined">arrow_back</span></button>
                            <button class="p-2 border-2 border-on-surface bg-white neo-brutal-shadow-sm hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all rounded-lg"><span class="material-symbols-outlined">arrow_forward</span></button>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <!-- Web Dev Card -->
                    <div class="group glass-card border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] transition-all overflow-hidden rounded-2xl">
                        <div class="h-48 bg-gradient-to-br from-primary to-primary-container border-b-4 border-on-surface flex items-center justify-center">
                            <span class="material-symbols-outlined text-[64px] text-white" style="font-variation-settings: 'FILL' 1;">terminal</span>
                        </div>
                        <div class="p-stack-md">
                            <div class="flex justify-between items-start mb-stack-sm">
                                <h3 class="font-display text-headline-md text-on-surface">Web Development</h3>
                                <span class="font-label-sm px-2 py-1 bg-secondary-container border-2 border-on-surface rounded">ACTIVE</span>
                            </div>
                            <p class="font-body-md text-on-surface-variant mb-stack-md">Arsitektur web modern dengan performa tinggi dan skalabilitas sistem yang optimal.</p>
                            <a class="font-display font-bold text-primary flex items-center gap-2 group-hover:gap-4 transition-all" href="#">
                                PELAJARI LEBIH LANJUT <span class="material-symbols-outlined">trending_flat</span>
                            </a>
                        </div>
                    </div>
                    <!-- Design Card -->
                    <div class="group glass-card border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] transition-all overflow-hidden rounded-2xl">
                        <div class="h-48 bg-gradient-to-br from-secondary-container to-secondary-fixed border-b-4 border-on-surface flex items-center justify-center">
                            <span class="material-symbols-outlined text-[64px] text-on-secondary-container" style="font-variation-settings: 'FILL' 1;">draw</span>
                        </div>
                        <div class="p-stack-md">
                            <div class="flex justify-between items-start mb-stack-sm">
                                <h3 class="font-display text-headline-md text-on-surface">System Design</h3>
                                <span class="font-label-sm px-2 py-1 bg-primary-fixed border-2 border-on-surface rounded">UI/UX</span>
                            </div>
                            <p class="font-body-md text-on-surface-variant mb-stack-md">Antarmuka pengguna yang intuitif dengan estetika fungsional yang berfokus pada pengalaman.</p>
                            <a class="font-display font-bold text-primary flex items-center gap-2 group-hover:gap-4 transition-all" href="#">
                                LIHAT PORTFOLIO <span class="material-symbols-outlined">trending_flat</span>
                            </a>
                        </div>
                    </div>
                    <!-- Hardware Card -->
                    <div class="group glass-card border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] transition-all overflow-hidden rounded-2xl">
                        <div class="h-48 bg-gradient-to-br from-tertiary-container to-tertiary border-b-4 border-on-surface flex items-center justify-center">
                            <span class="material-symbols-outlined text-[64px] text-white" style="font-variation-settings: 'FILL' 1;">build</span>
                        </div>
                        <div class="p-stack-md">
                            <div class="flex justify-between items-start mb-stack-sm">
                                <h3 class="font-display text-headline-md text-on-surface">Hardware Repair</h3>
                                <span class="font-label-sm px-2 py-1 bg-surface-dim border-2 border-on-surface rounded">DIAGNOSTIC</span>
                            </div>
                            <p class="font-body-md text-on-surface-variant mb-stack-md">Pemulihan dan pemeliharaan perangkat keras tingkat lanjut untuk menjaga kelangsungan bisnis.</p>
                            <a class="font-display font-bold text-primary flex items-center gap-2 group-hover:gap-4 transition-all" href="#">
                                HUBUNGI TEKNISI <span class="material-symbols-outlined">trending_flat</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Console Section -->
        <section class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg relative">
            <div class="absolute -inset-10 bg-gradient-to-r from-transparent via-primary/5 to-transparent skew-y-3 blur-3xl -z-10"></div>
            <div class="bg-[#0f172a]/95 backdrop-blur-xl border-4 border-on-surface p-stack-md shadow-[12px_12px_0px_0px_rgba(76,215,246,0.3)] rounded-2xl overflow-hidden">
                <div class="flex items-center gap-2 mb-stack-md border-b border-surface-variant pb-2">
                    <div class="w-3 h-3 rounded-full bg-error"></div>
                    <div class="w-3 h-3 rounded-full bg-secondary-container"></div>
                    <div class="w-3 h-3 rounded-full bg-secondary"></div>
                    <span class="ml-4 font-body-md text-secondary-fixed-dim text-label-sm uppercase tracking-widest opacity-70">SYSTEM_DIAGNOSTICS_V4.2.exe</span>
                </div>
                <div class="font-body-md text-secondary-fixed-dim space-y-1">
                    <p class="flex gap-4"><span class="text-outline">[OK]</span> <span>Initializing kernel modules...</span></p>
                    <p class="flex gap-4"><span class="text-outline">[OK]</span> <span>Syncing local database with global servers...</span></p>
                    <p class="flex gap-4"><span class="text-outline">[INFO]</span> <span class="text-white">New Project: TECH_SYS Portfolio v4.2 Deployment.</span></p>
                    <p class="flex gap-4"><span class="text-secondary">[BOOT]</span> <span class="animate-pulse">Loading organic UI shaders... _</span></p>
                    <p class="pt-stack-md text-headline-md font-display text-white border-t border-white/10 mt-4 pt-4">READY FOR NEXT MISSION.</p>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <?php get_footer(); ?>
