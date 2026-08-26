<?php /* Template Name: Tentang Kami */ get_header(); ?>
<main>

        <!-- 3. HERO SECTION TENTANG KAMI -->
        <section class="bg-brand-navy pt-40 pb-28 text-center px-4 relative overflow-hidden">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-4 tracking-tight">Tentang Kami - Isee Digital Marketing</h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-sm md:text-base leading-relaxed">
                Mengenal lebih dekat partner digital Anda dalam meraih kesuksesan bisnis di era modern.
            </p>
            <!-- Dekorasi Latar Belakang (Dotted pattern) -->
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        </section>

        <!-- 4. KARTU PROFIL PERUSAHAAN (OVERLAPPING) -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-10 mb-20">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 md:p-12 flex flex-col lg:flex-row gap-10 items-center">
                <!-- Image Illustration -->
                <div class="w-full lg:w-1/2">
                    <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=800&q=80" alt="Tim Isee Digital Marketing bekerja secara profesional di kantor modern" class="w-full rounded-2xl object-cover shadow-sm">
                </div>
                
                <!-- Text Content -->
                <div class="w-full lg:w-1/2">
                    <div class="inline-flex items-center gap-2 bg-blue-50 text-brand-blue font-bold px-4 py-1.5 rounded-full text-xs uppercase mb-6 tracking-wide">
                        <span class="text-base"><svg class="w-5 h-5 inline-block text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg></span> Partner Pertumbuhan
                    </div>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-brand-navy mb-6">Fokus Pada Pertumbuhan Digital Anda</h2>
                    <p class="text-slate-500 mb-4 text-sm leading-relaxed">
                        Isee Digital Marketing adalah agensi digital yang berdedikasi untuk membantu bisnis Anda berkembang secara maksimal di dunia digital. Kami memahami bahwa lanskap digital terus berubah, dan kami hadir sebagai kompas Anda.
                    </p>
                    <p class="text-slate-500 mb-8 text-sm leading-relaxed">
                        Fokus utama kami terletak pada manajemen media sosial yang interaktif dan strategi digital marketing yang komprehensif, dirancang khusus untuk meningkatkan konversi dan membangun loyalitas brand Anda.
                    </p>
                    
                    <!-- Stats Grid -->
                    <div class="flex gap-8 border-t border-slate-100 pt-6">
                        <div>
                            <p class="text-2xl font-extrabold text-brand-navy">500+</p>
                            <p class="text-xs text-slate-500 font-medium">Klien Sukses</p>
                        </div>
                        <div class="w-px bg-slate-200"></div>
                        <div>
                            <p class="text-2xl font-extrabold text-brand-navy">5+</p>
                            <p class="text-xs text-slate-500 font-medium">Tahun Pengalaman</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trust Badges moved to footer.php -->
        </section>
        <!-- 5. VISI & MISI SECTION -->
        <section class="py-20 bg-brand-light">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold text-brand-navy mb-4">Arah & Tujuan Kami</h2>
                    <p class="text-slate-500 max-w-2xl mx-auto text-sm">Fondasi kuat yang mengarahkan setiap langkah kami dalam memberikan layanan terbaik untuk Anda.</p>
                </div>
                
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Visi Card -->
                    <div class="bg-white p-10 rounded-3xl shadow-lg border border-slate-100 flex-1 hover:-translate-y-2 transition-transform duration-300">
                        <div class="w-14 h-14 bg-blue-50 text-brand-blue rounded-2xl flex items-center justify-center mb-8 text-2xl">
                            <svg class="w-8 h-8 inline-block text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-brand-navy mb-4">Visi</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Membuka mata bisnis terhadap potensi dunia digital dengan strategi yang cerdas, efektif, dan berkelanjutan.
                        </p>
                    </div>

                    <!-- Misi Card -->
                    <div class="bg-white p-10 rounded-3xl shadow-lg border border-slate-100 flex-[1.5] hover:-translate-y-2 transition-transform duration-300">
                        <div class="w-14 h-14 bg-blue-50 text-brand-blue rounded-2xl flex items-center justify-center mb-8 text-2xl">
                            <svg class="w-8 h-8 inline-block text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-brand-navy mb-6">Misi</h3>
                        <ul class="space-y-5">
                            <li class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand-blue text-white flex items-center justify-center font-bold text-sm">1</div>
                                <p class="text-slate-500 text-sm leading-relaxed mt-1">Meningkatkan visibilitas brand di ranah digital.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand-blue text-white flex items-center justify-center font-bold text-sm">2</div>
                                <p class="text-slate-500 text-sm leading-relaxed mt-1">Menyediakan solusi digital yang terukur dan berorientasi hasil.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand-blue text-white flex items-center justify-center font-bold text-sm">3</div>
                                <p class="text-slate-500 text-sm leading-relaxed mt-1">Mendampingi UMKM dan perusahaan besar dalam transformasi digital.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand-blue text-white flex items-center justify-center font-bold text-sm">4</div>
                                <p class="text-slate-500 text-sm leading-relaxed mt-1">Terus berinovasi mengikuti perkembangan tren teknologi pemasaran.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand-blue text-white flex items-center justify-center font-bold text-sm">5</div>
                                <p class="text-slate-500 text-sm leading-relaxed mt-1">Membangun kemitraan jangka panjang yang saling menguntungkan.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. MENGAPA MEMILIH KAMI SECTION -->
        <section class="bg-brand-blue py-24 text-center px-4 relative overflow-hidden">
            <div class="max-w-4xl mx-auto relative z-10">
                <h2 class="text-3xl font-extrabold text-white mb-8">Mengapa Memilih Isee Digital Marketing?</h2>
                <p class="text-blue-50 text-sm md:text-base leading-relaxed max-w-3xl mx-auto">
                    Kami bukan sekadar agensi; kami adalah mitra strategis Anda. Dengan tim profesional yang berpengalaman, kami menawarkan layanan lengkap mulai dari manajemen media sosial hingga SEO dan periklanan digital. Setiap kampanye didukung oleh data akurat dan laporan terukur, memastikan investasi pemasaran Anda memberikan ROI (Return on Investment) yang optimal. Keberhasilan Anda adalah tolak ukur kesuksesan kami.
                </p>
            </div>
        </section>

    
</main>
<?php get_footer(); ?>