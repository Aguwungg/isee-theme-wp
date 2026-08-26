<?php get_header(); ?>
    <main>
        <!-- 3. HERO SECTION -->
        <section class="bg-white pt-40 lg:pb-24 relative overflow-hidden">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-brand-navy leading-tight mb-6 tracking-tight">
                    Siapkan Bisnismu Agar <span class="text-brand-blue">Omset Terus Berdatangan!</span>
                </h1>
                <p class="mt-4 text-base md:text-lg text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Jasa Digital Marketing Terbaik Untuk Bisnismu. Kami membantu merancang, mengeksekusi, dan mengoptimalkan strategi digital untuk pertumbuhan eksponensial.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="<?php echo home_url('/layanan'); ?>" class="bg-brand-blue text-white px-8 py-3.5 rounded-full font-bold hover:bg-blue-700 hover:shadow-lg transition-all">Mulai Sekarang</a>
                    <a href="https://wa.me/6289508029834?text=Halo%20Admin%20Isee%20Digital,%20saya%20ingin%20berkonsultasi" target="_blank" class="bg-transparent text-brand-navy border border-brand-navy px-8 py-3.5 rounded-full font-bold hover:bg-brand-navy hover:text-white transition-all">Informasi & Pendaftaran</a>
                </div>

                <!-- Trust Badges moved to footer.php -->
            </div>
        </section>

        <!-- 4. KENAPA HARUS KAMI SECTION -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy mb-4">Kenapa Harus Kami</h2>
                    <p class="text-slate-500">Pendekatan berbasis data yang fokus pada hasil nyata untuk bisnis Anda.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-slate-50 p-8 rounded-3xl hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 bg-blue-100 text-brand-blue rounded-xl flex items-center justify-center mb-6 text-xl">★</div>
                        <h3 class="text-xl font-bold text-brand-navy mb-3">Kenapa Harus Kami</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">Tim ahli tersertifikasi dengan pengalaman bertahun-tahun menangani berbagai industri, memastikan kampanye Anda ditangani yang tepat.</p>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-slate-50 p-8 rounded-3xl hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-xl flex items-center justify-center mb-6 text-xl"><svg class="w-7 h-7 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg></div>
                        <h3 class="text-xl font-bold text-brand-navy mb-3">Misi Utama Kami</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">Kami tidak hanya mengejar traffic, tetapi konversi dan ROI yang terukur. Setiap strategi dirancang untuk berdampak langsung pada omset.</p>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-slate-50 p-8 rounded-3xl hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 bg-green-100 text-green-500 rounded-xl flex items-center justify-center mb-6 text-xl"><svg class="w-7 h-7 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                        <h3 class="text-xl font-bold text-brand-navy mb-3">Pola Kerja Kami</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">Transparan, kolaboratif, dan adaptif. Kami memantau data secara real-time dan menyesuaikan strategi untuk hasil maksimal.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. TENTANG KAMI SECTION (RINGKASAN) -->
        <section class="py-24 bg-brand-light relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="relative order-2 lg:order-1">
                        <div class="absolute inset-0 bg-brand-blue rounded-3xl transform rotate-3 opacity-10"></div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/about-preview.jpg" alt="Tentang Isee Digital" class="relative rounded-3xl shadow-2xl object-cover w-full h-[400px]">
                    </div>
                    <div class="order-1 lg:order-2">
                        <span class="text-brand-blue font-extrabold tracking-wider text-sm uppercase mb-3 block">Tentang Kami</span>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy mb-6 leading-tight">Partner Digital Anda yang Paling Dedikatif</h2>
                        <p class="text-slate-500 mb-6 leading-relaxed text-lg">
                            Isee Digital Marketing lahir dari semangat untuk membantu UMKM dan perusahaan skala menengah untuk bisa bersaing di era digital.
                        </p>
                        <p class="text-slate-500 mb-8 leading-relaxed">
                            Kami menggabungkan kreativitas, data analitik, dan teknologi terbaru untuk menciptakan ekosistem pemasaran digital yang *profitable* dan berkelanjutan.
                        </p>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center gap-3 text-slate-700 font-semibold"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> 500+ Klien Terbantu</li>
                            <li class="flex items-center gap-3 text-slate-700 font-semibold"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Manajemen Budget Efisien</li>
                            <li class="flex items-center gap-3 text-slate-700 font-semibold"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Reporting Transparan Tiap Bulan</li>
                        </ul>
                        <a href="<?php echo home_url('/tentang-kami'); ?>" class="inline-flex items-center gap-2 bg-brand-navy text-white px-8 py-3.5 rounded-full font-bold hover:bg-brand-blue shadow-lg transition-all transform hover:-translate-y-1">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. LAYANAN UNGGULAN SECTION (RINGKASAN) -->
        <section class="py-24 bg-white relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy mb-2">Layanan Unggulan Kami</h2>
                        <p class="text-slate-500">Solusi end-to-end untuk mendominasi pasar digital.</p>
                    </div>
                    <a href="<?php echo home_url('/layanan'); ?>" class="text-brand-blue font-semibold hover:underline mt-4 md:mt-0 flex items-center gap-1 text-sm">Lihat Semua Layanan &rarr;</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Layanan 1 -->
                    <div class="group border border-slate-100 rounded-3xl overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="h-40 bg-blue-100 flex items-start justify-start p-6 text-3xl text-brand-blue"><svg class="w-7 h-7 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg></div>
                        <div class="p-8 pt-6">
                            <h3 class="text-xl font-bold text-brand-navy mb-3">Sosial Media</h3>
                            <p class="text-slate-500 mb-6 text-sm">Manajemen konten, iklan tertarget, dan interaksi audiens untuk membangun brand awareness yang kuat.</p>
                            <a href="<?php echo home_url('/layanan'); ?>" class="text-brand-blue font-semibold text-sm group-hover:underline">Pelajari Lebih Lanjut &nearr;</a>
                        </div>
                    </div>
                    <!-- Layanan 2 -->
                    <div class="group border border-slate-100 rounded-3xl overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="h-40 bg-indigo-100 flex items-start justify-start p-6 text-3xl text-indigo-500"><svg class="w-7 h-7 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div>
                        <div class="p-8 pt-6">
                            <h3 class="text-xl font-bold text-brand-navy mb-3">Marketplace</h3>
                            <p class="text-slate-500 mb-6 text-sm">Optimasi toko online, SEO produk, dan strategi promosi untuk mendominasi penjualan di e-commerce.</p>
                            <a href="<?php echo home_url('/layanan'); ?>" class="text-brand-blue font-semibold text-sm group-hover:underline">Pelajari Lebih Lanjut &nearr;</a>
                        </div>
                    </div>
                    <!-- Layanan 3 -->
                    <div class="group border border-slate-100 rounded-3xl overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="h-40 bg-orange-100 flex items-start justify-start p-6 text-3xl text-orange-500"><svg class="w-7 h-7 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg></div>
                        <div class="p-8 pt-6">
                            <h3 class="text-xl font-bold text-brand-navy mb-3">Mentoring Bisnis</h3>
                            <p class="text-slate-500 mb-6 text-sm">Bimbingan eksklusif 1-on-1 untuk merancang model bisnis dan strategi growth hacking yang teruji.</p>
                            <a href="<?php echo home_url('/layanan'); ?>" class="text-brand-blue font-semibold text-sm group-hover:underline">Pelajari Lebih Lanjut &nearr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php get_footer(); ?>
