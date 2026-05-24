<?php get_header(); ?>

    <!-- Background Elements -->
    <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden">
        <div class="organic-shape absolute -top-20 -left-20 w-[600px] h-[600px] bg-primary/5"></div>
        <div class="organic-shape absolute top-1/2 -right-40 w-[500px] h-[500px] bg-secondary/5" style="animation-delay: -2s;"></div>
        <div class="organic-shape absolute -bottom-20 left-1/4 w-[700px] h-[700px] bg-tertiary/5" style="animation-delay: -4s;"></div>
        <!-- Decorative Grid dots -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, currentColor 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>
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
    <main class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg relative">
        <!-- Hero Section -->
        <section class="mb-stack-lg space-y-stack-sm relative z-10">
            <h1 class="font-display text-headline-lg-mobile md:text-display leading-none">HASIL KARYA KAMI.</h1>
            <p class="font-body-lg text-body-lg max-w-2xl text-on-surface-variant">
                Menjelajahi persimpangan antara perangkat keras klasik dan solusi digital masa depan. Setiap proyek dibangun untuk daya tahan maksimal.
            </p>
        </section>
        <!-- Filters Section -->
        <section class="flex flex-wrap gap-stack-md mb-stack-lg relative z-10" id="filter-container">
            <button class="filter-btn active bg-primary text-white border-4 border-on-surface px-6 py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-all" onclick="filterProjects('all')">
                Semua
            </button>
            <button class="filter-btn bg-white text-on-surface border-4 border-on-surface px-6 py-2 font-bold shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all" onclick="filterProjects('web')">
                Web
            </button>
            <button class="filter-btn bg-white text-on-surface border-4 border-on-surface px-6 py-2 font-bold shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all" onclick="filterProjects('design')">
                Design
            </button>
            <button class="filter-btn bg-white text-on-surface border-4 border-on-surface px-6 py-2 font-bold shadow-[4px_4px_0px_0px_rgba(64,105,242,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all" onclick="filterProjects('systems')">
                Systems
            </button>
        </section>
        <!-- Project Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter md:gap-x-12 md:gap-y-16 items-start" id="project-grid">
            <!-- Card 1: Systems -->
            <article class="project-card bg-white border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] flex flex-col group hover:-translate-y-4 hover:rotate-1 hover:shadow-[12px_12px_0px_0px_rgba(64,105,242,1)]" data-category="systems">
                <div class="bg-primary p-4 border-b-4 border-on-surface flex justify-between items-center">
                    <span class="font-display font-bold text-white uppercase tracking-wider">Project_ID: 001</span>
                    <span class="material-symbols-outlined text-white" data-icon="settings_ethernet">settings_ethernet</span>
                </div>
                <div class="aspect-video w-full overflow-hidden border-b-4 border-on-surface bg-surface-container">
                    <img alt="Server Architecture" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAaEtL2X0H3zglGu-0D0pytmZAxj3dqnPT90BbASZiNt5ucwkZ_X6RJyJd5Iq-SCPINHwBEB5j82qGhlV_jybiZRd783XPMPQ-OI2gpVUR-02IjvjfPs8URHfMPx2Lu9immAbbumv_0uk5YCf_aaEOUDd-Q4Q7sxrSWWYv_IsYNJ2c6emR9KDHjOeE9sFX2Z45fWDITjW-YXQIvI2YyceFKIi1eU6CUMG7rySNWdhdQx1P3Skk4OQqGZRTtyz3qTI5IJvbNzvTEGds" />
                </div>
                <div class="p-stack-md flex-grow">
                    <div class="flex gap-2 mb-2">
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-secondary-container">SYSTEMS</span>
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-surface-variant">V.2.4</span>
                    </div>
                    <h3 class="font-display text-headline-md mb-2">Sistem Manajemen Data</h3>
                    <p class="font-body-md text-on-surface-variant mb-4">Arsitektur penyimpanan data tingkat enterprise dengan redundansi tinggi dan keamanan lapis ganda.</p>
                </div>
                <div class="p-stack-md border-t-4 border-on-surface bg-surface-container-low">
                    <button class="w-full bg-white border-4 border-on-surface py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all">
                        LIHAT DETAIL
                    </button>
                </div>
            </article>
            <!-- Card 2: Web -->
            <article class="project-card bg-white border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] flex flex-col group md:mt-12 hover:-translate-y-4 hover:-rotate-1 hover:shadow-[12px_12px_0px_0px_rgba(64,105,242,1)]" data-category="web">
                <div class="bg-primary p-4 border-b-4 border-on-surface flex justify-between items-center">
                    <span class="font-display font-bold text-white uppercase tracking-wider">Project_ID: 002</span>
                    <span class="material-symbols-outlined text-white" data-icon="web">web</span>
                </div>
                <div class="aspect-video w-full overflow-hidden border-b-4 border-on-surface bg-surface-container">
                    <img alt="Web Application" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYebp-t0WIxcoW40b1MkzeOwWLxmmDtY4wRN-qqfWC-T5oTHlQf4nCplR0S8j016yo_HZm7w7hFT3pUfEFp35LoqHUfKLeKu_oajS1J3azaL3Z0Fk_c3SsKN3ty0fZ_DREzt1uF8Hvk3gjlO7QvobkAfq-NdB-1yX64hnYkFLWMdjesAdGEesLnyp_e65XFOTc0OioMyz1YXn1jhpe1vExWmfM55-ZVwlzf1dQCR6yLWId2PJnscY4JeepMRoDC-cgeNEG_ubopcU" />
                </div>
                <div class="p-stack-md flex-grow">
                    <div class="flex gap-2 mb-2">
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-secondary-container">WEB</span>
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-surface-variant">REACT</span>
                    </div>
                    <h3 class="font-display text-headline-md mb-2">Aplikasi Web Enterprise</h3>
                    <p class="font-body-md text-on-surface-variant mb-4">Dashboard manajemen inventaris dengan sinkronisasi real-time dan UI yang sangat intuitif.</p>
                </div>
                <div class="p-stack-md border-t-4 border-on-surface bg-surface-container-low">
                    <button class="w-full bg-white border-4 border-on-surface py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all">
                        LIHAT DETAIL
                    </button>
                </div>
            </article>
            <!-- Card 3: Design -->
            <article class="project-card bg-white border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] flex flex-col group hover:-translate-y-4 hover:rotate-1 hover:shadow-[12px_12px_0px_0px_rgba(64,105,242,1)]" data-category="design">
                <div class="bg-primary p-4 border-b-4 border-on-surface flex justify-between items-center">
                    <span class="font-display font-bold text-white uppercase tracking-wider">Project_ID: 003</span>
                    <span class="material-symbols-outlined text-white" data-icon="palette">palette</span>
                </div>
                <div class="aspect-video w-full overflow-hidden border-b-4 border-on-surface bg-surface-container">
                    <img alt="Brand Identity" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_SK9PsOfnWfpPMAbKrxiZqUwhMbEiM1vJrUlCCBJslV4Tb3UmmGyI8X_DwQj9AjBiOLptcY4WTAO7slzpH63kaw6ietgJ-OtKzExe8A4wmx132bqQ6ewo4OQf4xKNrPXqpQbkHO8DSyIXSHz7RvCl78rk_EMJ-IAlME4wosroHcbUnbf5ZgMG2cF5ruR5n-FNTBs2rznKZ-0BZjs3ClhGro_E2sy_zp9g8jlmUbP5EVdvSjjYGZhF6rPEw2dZjVuMVnsB1oONzfc" />
                </div>
                <div class="p-stack-md flex-grow">
                    <div class="flex gap-2 mb-2">
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-secondary-container">DESIGN</span>
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-surface-variant">BRANDING</span>
                    </div>
                    <h3 class="font-display text-headline-md mb-2">Desain Identitas Brand</h3>
                    <p class="font-body-md text-on-surface-variant mb-4">Pengembangan identitas visual yang menggabungkan estetika retro-tech dengan modernitas.</p>
                </div>
                <div class="p-stack-md border-t-4 border-on-surface bg-surface-container-low">
                    <button class="w-full bg-white border-4 border-on-surface py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all">
                        LIHAT DETAIL
                    </button>
                </div>
            </article>
            <!-- Card 4: Systems -->
            <article class="project-card bg-white border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] flex flex-col group md:-mt-8 hover:-translate-y-4 hover:-rotate-1 hover:shadow-[12px_12px_0px_0px_rgba(64,105,242,1)]" data-category="systems">
                <div class="bg-primary p-4 border-b-4 border-on-surface flex justify-between items-center">
                    <span class="font-display font-bold text-white uppercase tracking-wider">Project_ID: 004</span>
                    <span class="material-symbols-outlined text-white" data-icon="terminal">terminal</span>
                </div>
                <div class="aspect-video w-full overflow-hidden border-b-4 border-on-surface bg-surface-container">
                    <img alt="Hardware Repair" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEtekICypS49eG7jRXHkKuGUdwzMA_EsQ3xs4HkkarmsE6JLRq0T7tJ3eU_e1lHEzQrsdwNwUKRpgXymPNO2V0Evyvt5XeW8D56wnJvKmK2ff7dZc3rFc2UJ5SFLGgF25kOTKWhNUFOQqWkt1hHOb9Xugd7KEh7GtY8Ptt2maPZnmBvdSveBFbxekeol8RDWYoJSsEfGjZq-1PcvyneHxEFxdgN62zojj0Kp8_0f3ku4RRnrTWKT6qXXyR2S50YROOF6tMRx_P1vA" />
                </div>
                <div class="p-stack-md flex-grow">
                    <div class="flex gap-2 mb-2">
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-secondary-container">SYSTEMS</span>
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-surface-variant">HARDWARE</span>
                    </div>
                    <h3 class="font-display text-headline-md mb-2">Optimasi Server Hardware</h3>
                    <p class="font-body-md text-on-surface-variant mb-4">Rekonstruksi sistem pendinginan dan overclocking untuk performa komputasi maksimal.</p>
                </div>
                <div class="p-stack-md border-t-4 border-on-surface bg-surface-container-low">
                    <button class="w-full bg-white border-4 border-on-surface py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all">
                        LIHAT DETAIL
                    </button>
                </div>
            </article>
            <!-- Card 5: Design -->
            <article class="project-card bg-white border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] flex flex-col group md:mt-4 hover:-translate-y-4 hover:rotate-1 hover:shadow-[12px_12px_0px_0px_rgba(64,105,242,1)]" data-category="design">
                <div class="bg-primary p-4 border-b-4 border-on-surface flex justify-between items-center">
                    <span class="font-display font-bold text-white uppercase tracking-wider">Project_ID: 005</span>
                    <span class="material-symbols-outlined text-white" data-icon="photo_camera">photo_camera</span>
                </div>
                <div class="aspect-video w-full overflow-hidden border-b-4 border-on-surface bg-surface-container">
                    <img alt="Technical Photography" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdAFgYkPcv9WIST6v2B3n1mY_nyy_XhvFHpi0UFIC08wFo2eCqRSP0fgvMIG7u8xB9HL8q8AvKyebySqckuzWdNaol7spynX-4PNYCJrAxh5rxLHXJrbY6chaFb1iieaempB-wCVXe0uvPXmj_FW7EF7HEQZTyGBvG-XXpn3YgTzS4SEMHO2KVlDr8nzGDK1zaH5FOQAk6368l9XOdDvzI15x5mTj2zsJe3m9Ejih6AZRX2Ir2cjF4_5qMF1itKfYNq9oBASKtIQI" />
                </div>
                <div class="p-stack-md flex-grow">
                    <div class="flex gap-2 mb-2">
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-secondary-container">DESIGN</span>
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-surface-variant">PHOTO</span>
                    </div>
                    <h3 class="font-display text-headline-md mb-2">Fotografi Produk Teknik</h3>
                    <p class="font-body-md text-on-surface-variant mb-4">Sesi foto katalog untuk komponen industri dengan pencahayaan dramatis dan presisi tinggi.</p>
                </div>
                <div class="p-stack-md border-t-4 border-on-surface bg-surface-container-low">
                    <button class="w-full bg-white border-4 border-on-surface py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all">
                        LIHAT DETAIL
                    </button>
                </div>
            </article>
            <!-- Card 6: Web -->
            <article class="project-card bg-white border-4 border-on-surface shadow-[8px_8px_0px_0px_rgba(64,105,242,1)] flex flex-col group md:-mt-4 hover:-translate-y-4 hover:-rotate-1 hover:shadow-[12px_12px_0px_0px_rgba(64,105,242,1)]" data-category="web">
                <div class="bg-primary p-4 border-b-4 border-on-surface flex justify-between items-center">
                    <span class="font-display font-bold text-white uppercase tracking-wider">Project_ID: 006</span>
                    <span class="material-symbols-outlined text-white" data-icon="shopping_cart">shopping_cart</span>
                </div>
                <div class="aspect-video w-full overflow-hidden border-b-4 border-on-surface bg-surface-container">
                    <img alt="E-commerce Project" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCb51qgSJXOrbdPdezU4FKh64jM2mhn6POiPHWaqBEMzs2L0jLIkjT3nX1H3qTt2TJuLwJLJwSA3zncjo0Gy3mx2j0ofX6iedh2KA_GbaZr1ZxbT5p4RI8Fk_c0MuwX5jb4zeUwVDUroKX2SqG_q-IGAMy9Gd7iJNheQ_f-ac9iViXsppjlXH8fCUNDKdIFRLipo0bZgaZ2T5O2OFJ25feQpYE5j7DcaFm-OiTaYwnK4Ie7Lql0RdFiyO3kWLZAmu3DE5cg3BxpC18" />
                </div>
                <div class="p-stack-md flex-grow">
                    <div class="flex gap-2 mb-2">
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-secondary-container">WEB</span>
                        <span class="border-2 border-on-surface px-2 py-0.5 text-label-sm font-label-sm bg-surface-variant">E-COMMERCE</span>
                    </div>
                    <h3 class="font-display text-headline-md mb-2">E-commerce Perangkat Keras</h3>
                    <p class="font-body-md text-on-surface-variant mb-4">Platform belanja khusus komponen PC langka dengan sistem tracking logistik terintegrasi.</p>
                </div>
                <div class="p-stack-md border-t-4 border-on-surface bg-surface-container-low">
                    <button class="w-full bg-white border-4 border-on-surface py-2 font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all">
                        LIHAT DETAIL
                    </button>
                </div>
            </article>
        </div>
    </main>
<?php get_footer(); ?>