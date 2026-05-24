<?php get_header(); ?>
<!-- Dynamic Background Shapes -->
<div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
<div class="organic-blob bg-primary w-[600px] h-[600px] top-[-10%] right-[-10%]"></div>
<div class="organic-blob bg-secondary w-[500px] h-[500px] bottom-[10%] left-[-5%] [animation-delay:2s]"></div>
<div class="organic-blob bg-tertiary w-[400px] h-[400px] top-[30%] left-[20%] [animation-delay:4s]"></div>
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
<main class="max-w-[1280px] mx-auto px-margin-desktop py-stack-lg relative">
<!-- Hero Section -->
<section class="mb-stack-lg">
<h1 class="font-display text-display uppercase tracking-tighter mb-stack-sm">
                Hubungi <span class="text-primary italic">Kami</span>
</h1>
<p class="font-body-lg text-body-lg max-w-2xl border-l-4 border-tertiary-container pl-stack-md">
                Punya masalah sistem yang kompleks? Ingin membangun infrastruktur digital yang kokoh? Kami siap membantu mewujudkan visi teknis Anda.
            </p>
</section>
<!-- Main Layout: Bento Style -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<!-- Contact Form Card -->
<div class="lg:col-span-7 bg-white border-4 border-on-surface p-stack-lg neo-shadow rounded-tr-[40px] rounded-bl-[40px]">
<div class="mb-stack-lg border-b-4 border-on-surface pb-stack-sm flex items-center gap-stack-sm">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">send</span>
<h2 class="font-display text-headline-md uppercase">Kirim Pesan</h2>
</div>
<form class="space-y-stack-md">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
<div class="space-y-unit">
<label class="font-label-sm uppercase text-on-surface-variant">Nama Lengkap</label>
<input class="w-full bg-white border-2 border-on-surface p-stack-sm font-body-md input-neo transition-all rounded-lg" placeholder="Budi Santoso" type="text"/>
</div>
<div class="space-y-unit">
<label class="font-label-sm uppercase text-on-surface-variant">Alamat Email</label>
<input class="w-full bg-white border-2 border-on-surface p-stack-sm font-body-md input-neo transition-all rounded-lg" placeholder="budi@example.com" type="email"/>
</div>
</div>
<div class="space-y-unit">
<label class="font-label-sm uppercase text-on-surface-variant">Subjek Layanan</label>
<select class="w-full bg-white border-2 border-on-surface p-stack-sm font-body-md input-neo transition-all appearance-none rounded-lg">
<option>Systems Architecture</option>
<option>Web Development</option>
<option>Hardware Repair</option>
<option>Design &amp; Photo</option>
</select>
</div>
<div class="space-y-unit">
<label class="font-label-sm uppercase text-on-surface-variant">Pesan Anda</label>
<textarea class="w-full bg-white border-2 border-on-surface p-stack-sm font-body-md input-neo transition-all rounded-lg" placeholder="Jelaskan kebutuhan proyek Anda secara detail..." rows="5"></textarea>
</div>
<button class="w-full bg-primary-container text-on-primary-container border-4 border-on-surface py-stack-md font-display text-headline-md uppercase neo-shadow-sm btn-neo flex items-center justify-center gap-stack-sm rounded-xl" type="submit">
<span>Kirim Permintaan</span>
<span class="material-symbols-outlined">arrow_forward</span>
</button>
</form>
</div>
<!-- Sidebar Info Column -->
<div class="lg:col-span-5 space-y-gutter">
<!-- Contact Details Plinths -->
<div class="space-y-stack-md">
<!-- Phone -->
<div class="bg-surface-container-low border-4 border-on-surface p-stack-md flex items-center gap-stack-md neo-shadow-sm group hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all rounded-tr-3xl">
<div class="bg-secondary-container border-2 border-on-surface p-stack-sm flex items-center justify-center rounded-lg">
<span class="material-symbols-outlined text-on-secondary-container" style="font-variation-settings: 'FILL' 1;">phone_in_talk</span>
</div>
<div>
<p class="font-label-sm uppercase text-primary">Telepon / WhatsApp</p>
<p class="font-body-lg font-bold text-on-surface">+62 812 3456 7890</p>
</div>
</div>
<!-- Email -->
<div class="bg-surface-container-low border-4 border-on-surface p-stack-md flex items-center gap-stack-md neo-shadow-sm group hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
<div class="bg-tertiary-fixed-dim border-2 border-on-surface p-stack-sm flex items-center justify-center rounded-lg">
<span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">alternate_email</span>
</div>
<div>
<p class="font-label-sm uppercase text-primary">Email Support</p>
<p class="font-body-lg font-bold text-on-surface">hello@techsys.portfolio</p>
</div>
</div>
<!-- Address -->
<div class="bg-surface-container-low border-4 border-on-surface p-stack-md flex items-center gap-stack-md neo-shadow-sm group hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all rounded-bl-3xl">
<div class="bg-primary-fixed border-2 border-on-surface p-stack-sm flex items-center justify-center rounded-lg">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">location_on</span>
</div>
<div>
<p class="font-label-sm uppercase text-primary">Lokasi Kantor</p>
<p class="font-body-lg font-bold text-on-surface">Digital Hub, Jakarta, ID</p>
</div>
</div>
</div>
<!-- Console Diagnostic Block -->
<div class="bg-inverse-surface text-secondary-fixed-dim p-stack-md border-4 border-on-surface shadow-[4px_4px_0px_0px_#4cd7f6] font-body-md overflow-hidden relative rounded-xl">
<div class="flex justify-between items-center mb-unit border-b border-outline opacity-50 pb-unit">
<span class="text-[10px] uppercase font-bold tracking-widest">System_Diagnostic.sh</span>
<div class="flex gap-1">
<div class="w-2 h-2 rounded-full bg-error"></div>
<div class="w-2 h-2 rounded-full bg-secondary-container"></div>
</div>
</div>
<code class="block text-sm space-y-unit">
<p class="opacity-70">&gt; Initializing contact_protocol...</p>
<p class="text-white font-bold">&gt; STATUS: ONLINE</p>
<p class="opacity-70">&gt; Location: 6.2088° S, 106.8456° E</p>
<p class="text-secondary-fixed">&gt; Waiting for user input...</p>
<div class="animate-pulse inline-block w-2 h-4 bg-secondary-fixed-dim align-middle"></div>
</code>
</div>
<!-- Map / Visual Placeholder -->
<div class="border-4 border-on-surface neo-shadow-sm h-48 overflow-hidden relative rounded-2xl">
<img alt="Jakarta Cityscape" class="w-full h-full object-cover grayscale contrast-125 hover:grayscale-0 transition-all duration-500" data-alt="A stylized aerial view of a futuristic Jakarta cityscape with vibrant neon blue highlights tracing the roads and infrastructure. The visual style follows a tactile neo-brutalist aesthetic with high contrast, sharp edges, and deep shadows. The lighting is early twilight with a cold blue color palette that conveys professional reliability and technological advancement." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0Alx_9Rh4dYWB49twV7zsDWGAiZNjymo5jH1Xc48drqHkBKppU8HhM3-8t16LVX1Q8fF-q2JZeN_w880f45mUJxZB2yqx25SH_FCBhoBe9eCdpIz0zstL02AKj2_S1qIkO8sHdbxwb0dSdP8srQkpw8bTZG0Kt1w1JxmuPSIluzk1Ysb-axog0Tub8FIkKgw-qSNzO_xu-hhLHPvdPHmVk4vJjlfnxjINLxgL-fCPdhzgQeeeofBIBgbnQ7YkECMUVR-zXi9bMnU"/>
<div class="absolute inset-0 bg-primary/20 pointer-events-none"></div>
<div class="absolute bottom-4 left-4 bg-white border-2 border-on-surface px-stack-sm py-unit font-bold text-sm">
                        HQ_VIEW_01.JPG
                    </div>
</div>
</div>
</div>
<!-- Social Proof / CTA Section -->
<section class="mt-stack-lg grid grid-cols-2 md:grid-cols-4 gap-gutter">
<div class="border-4 border-on-surface p-stack-sm text-center bg-surface-container neo-shadow-sm rounded-xl hover:-rotate-1 transition-transform">
<p class="font-display text-headline-md font-bold">24/7</p>
<p class="font-label-sm uppercase">Uptime Support</p>
</div>
<div class="border-4 border-on-surface p-stack-sm text-center bg-secondary-fixed neo-shadow-sm rounded-xl hover:rotate-1 transition-transform">
<p class="font-display text-headline-md font-bold">15m</p>
<p class="font-label-sm uppercase">Response Time</p>
</div>
<div class="border-4 border-on-surface p-stack-sm text-center bg-tertiary-fixed neo-shadow-sm rounded-xl hover:-rotate-1 transition-transform">
<p class="font-display text-headline-md font-bold">500+</p>
<p class="font-label-sm uppercase">Clients Served</p>
</div>
<div class="border-4 border-on-surface p-stack-sm text-center bg-primary-fixed neo-shadow-sm rounded-xl hover:rotate-1 transition-transform">
<p class="font-display text-headline-md font-bold">99%</p>
<p class="font-label-sm uppercase">Success Rate</p>
</div>
</section>
</main>
<?php get_footer(); ?>