<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Beranda Isee Digital Marketing - Partner Strategi Digital Anda untuk mendominasi pasar.">
    <title><?php wp_title(); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <style>
        /* Typography styling for WordPress HTML content */
        .wp-article-content h1 { font-size: 2rem; font-weight: 800; color: #070C35; margin-top: 2rem; margin-bottom: 1rem; line-height: 1.3; }
        .wp-article-content h2 { font-size: 1.65rem; font-weight: 800; color: #070C35; margin-top: 2.25rem; margin-bottom: 1rem; line-height: 1.35; letter-spacing: -0.02em; }
        .wp-article-content h3 { font-size: 1.35rem; font-weight: 700; color: #070C35; margin-top: 1.75rem; margin-bottom: 0.75rem; }
        .wp-article-content p { font-size: 1.05rem; line-height: 1.8; color: #334155; margin-bottom: 1.5rem; }
        .wp-article-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.5rem; color: #334155; }
        .wp-article-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.5rem; color: #334155; }
        .wp-article-content li { margin-bottom: 0.5rem; line-height: 1.7; }
        .wp-article-content img { width: 100%; height: auto; border-radius: 1.5rem; margin-top: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08); object-fit: cover; }
        .wp-article-content blockquote { border-left: 4px solid #046BD2; background-color: #F8FAFC; padding: 1.25rem 1.5rem; border-radius: 0 1rem 1rem 0; margin-top: 1.5rem; margin-bottom: 1.5rem; font-style: italic; color: #070C35; }
        .wp-article-content a { color: #046BD2; font-weight: 600; text-decoration: underline; }
        .wp-article-content a:hover { color: #034b94; }
        .wp-article-content table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; margin-bottom: 1.5rem; border-radius: 1rem; overflow: hidden; border: 1px solid #E2E8F0; }
        .wp-article-content th, .wp-article-content td { padding: 0.75rem 1rem; border: 1px solid #E2E8F0; text-align: left; }
        .wp-article-content th { background-color: #046BD2; color: white; font-weight: 700; }
    </style>

    <!-- 1. Biarkan WordPress memuat script bawaannya lebih dulu -->
    <?php wp_head(); ?>

    <!-- 2. KITA TIMPA SECARA PAKSA DI BARIS PALING AKHIR -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#046BD2',
                            navy: '#070C35',
                            yellow: '#FFB600',
                            light: '#F8FAFC'
                        }
                    }
                }
            }
        };
    </script>
</head>

<body <?php body_class("font-sans antialiased text-slate-800 bg-white"); ?>>
    <div id="page-transition" class="fixed inset-0 bg-white z-[9999] transition-opacity duration-500 pointer-events-none opacity-100"></div>



    <!-- 2. NAVIGATION BAR (FLOATING GLASSMORPHISM) -->
    <div class="w-full flex justify-center fixed top-6 z-[100] px-4 pointer-events-none">
        <nav id="navbar" class="pointer-events-auto w-full max-w-6xl bg-white/90 backdrop-blur-md shadow-[0_8px_30px_rgb(0,0,0,0.12)] border border-slate-100 rounded-full px-4 sm:px-8 py-3 flex justify-between items-center transition-all duration-300">
            <!-- Logo -->
            <a href="<?php echo home_url('/'); ?>" class="flex-shrink-0 flex items-center gap-3 cursor-pointer group">
                <div class="bg-white p-1.5 rounded-full shadow-sm group-hover:shadow-md transition-all">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="<?php bloginfo('name'); ?>" class="h-8 w-auto">
                </div>
                <span class="font-extrabold text-lg md:text-xl text-brand-navy tracking-tight group-hover:text-brand-blue transition-colors">Isee Digital</span>
            </a>
            
            <!-- Menu Links (Desktop) -->
            <div class="hidden lg:flex space-x-1 items-center text-sm font-medium relative" id="nav-links-container">
                <div id="nav-indicator" class="absolute bg-brand-blue rounded-full transition-all duration-300 ease-out z-[0] opacity-0"></div>
                <a href="<?php echo home_url('/'); ?>" class="nav-item relative z-10 <?php echo is_front_page() ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo is_front_page() ? 'true' : 'false'; ?>">Beranda</a>
                <a href="<?php echo home_url('/tentang-kami'); ?>" class="nav-item relative z-10 <?php echo is_page('tentang-kami') ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo is_page('tentang-kami') ? 'true' : 'false'; ?>">Tentang Kami</a>
                <a href="<?php echo home_url('/layanan'); ?>" class="nav-item relative z-10 <?php echo is_page('layanan') ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo is_page('layanan') ? 'true' : 'false'; ?>">Layanan</a>
                <a href="<?php echo home_url('/lowongan'); ?>" class="nav-item relative z-10 <?php echo is_page('lowongan') ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo is_page('lowongan') ? 'true' : 'false'; ?>">Lowongan</a>
                <a href="<?php echo home_url('/testimoni'); ?>" class="nav-item relative z-10 <?php echo is_page('testimoni') ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo is_page('testimoni') ? 'true' : 'false'; ?>">Testimoni</a>
                <a href="<?php echo home_url('/artikel'); ?>" class="nav-item relative z-10 <?php echo (is_home() || is_single()) ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo (is_home() || is_single()) ? 'true' : 'false'; ?>">Artikel</a>
                <a href="<?php echo home_url('/kontak'); ?>" class="nav-item relative z-10 <?php echo is_page('kontak') ? 'text-white' : 'text-slate-600 hover:text-brand-navy'; ?> px-4 py-2 rounded-full font-bold transition-all duration-300 ease-in-out" data-active="<?php echo is_page('kontak') ? 'true' : 'false'; ?>">Kontak</a>
            </div>

            <!-- CTA Button -->
            <div class="hidden lg:block ml-2">
                <a href="https://wa.me/6289508029834?text=Halo%20Admin%20Isee%20Digital,%20saya%20ingin%20berkonsultasi" target="_blank" class="group flex items-center bg-brand-navy text-white px-6 py-2.5 rounded-full font-bold hover:bg-[#25D366] shadow-[0_4px_15px_rgba(7,12,53,0.2)] hover:shadow-[0_4px_20px_rgba(37,211,102,0.4)] transition-all duration-300 transform hover:-translate-y-0.5">
                <span>Hubungi Kami</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-0 opacity-0 group-hover:w-5 group-hover:opacity-100 group-hover:ml-2 transition-all duration-300 ease-in-out">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
            </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="lg:hidden text-brand-navy p-2 hover:bg-white/50 rounded-full transition-colors mobile-menu-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </nav>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('nav-links-container');
            const indicator = document.getElementById('nav-indicator');
            const items = document.querySelectorAll('.nav-item');
            
            // Cari elemen yang sedang aktif, jika tidak ada, sembunyikan indikator
            let activeItem = document.querySelector('.nav-item[data-active="true"]');

            function moveIndicator(element) {
                if (!element || !indicator) return;
                indicator.style.width = `${element.offsetWidth}px`;
                indicator.style.left = `${element.offsetLeft}px`;
                indicator.style.height = `${element.offsetHeight}px`;
                indicator.style.top = `${element.offsetTop}px`;
                indicator.style.opacity = '1';
            }

            // 1. Set posisi awal saat halaman dimuat
            if (activeItem) {
                // Beri jeda sedikit agar font termuat sempurna dan ukurannya akurat
                setTimeout(() => moveIndicator(activeItem), 100); 
            }

            // 2. Efek mengikuti kursor (Hover)
            items.forEach(item => {
                item.addEventListener('mouseenter', (e) => {
                    moveIndicator(e.target);
                    // Ubah warna teks item yang di-hover menjadi putih agar kontras dengan pill biru
                    e.target.classList.add('text-white');
                    e.target.classList.remove('text-slate-600', 'hover:text-brand-navy');
                });
                
                item.addEventListener('mouseleave', (e) => {
                    // Kembalikan warna teks jika bukan item aktif
                    if (e.target !== activeItem) {
                        e.target.classList.remove('text-white');
                        e.target.classList.add('text-slate-600', 'hover:text-brand-navy');
                    }
                });
            });

            // 3. Efek kembali ke asal (Mouse Leave Container)
            if (container) {
                container.addEventListener('mouseleave', () => {
                    if (activeItem) {
                        moveIndicator(activeItem);
                    } else {
                        indicator.style.opacity = '0'; // Sembunyikan jika tidak ada menu aktif
                    }
                });
            }
        });
        </script>

        <!-- Mobile Menu Container -->
        <div id="mobile-menu-container" class="hidden absolute top-full left-0 mt-4 w-full bg-white/95 backdrop-blur-xl border border-slate-100 rounded-3xl p-6 shadow-2xl flex-col gap-4 pointer-events-auto origin-top transition-all duration-300">
            <a href="<?php echo home_url('/'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Beranda</a>
            <a href="<?php echo home_url('/tentang-kami'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Tentang Kami</a>
            <a href="<?php echo home_url('/layanan'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Layanan</a>
            <a href="<?php echo home_url('/lowongan'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Lowongan</a>
            <a href="<?php echo home_url('/testimoni'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Testimoni</a>
            <a href="<?php echo home_url('/artikel'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Artikel</a>
            <a href="<?php echo home_url('/kontak'); ?>" class="text-slate-600 font-semibold text-lg hover:text-brand-blue transition-colors">Kontak</a>
            <hr class="border-slate-100 my-2">
            <a href="https://wa.me/6289508029834?text=Halo%20Admin%20Isee%20Digital,%20saya%20ingin%20berkonsultasi" target="_blank" class="bg-brand-navy text-white text-center py-3 rounded-xl font-bold hover:bg-brand-blue transition-colors">Hubungi Kami</a>
        </div>
    </div>

    <!-- FLOATING PROMO WIDGET (KIRI BAWAH) -->
    <div id="floating-promo" class="fixed bottom-8 left-4 sm:left-8 z-50 w-[280px] bg-white rounded-2xl shadow-[0_10px_40px_rgba(4,107,210,0.15)] border border-slate-100 p-4 transition-all duration-500 transform translate-y-0 opacity-100">
        <!-- Tombol Close -->
        <button onclick="document.getElementById('floating-promo').style.display='none'" class="absolute top-2 right-2 text-slate-400 hover:text-brand-navy bg-slate-50 hover:bg-slate-100 rounded-full p-1 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
        
        <div class="flex items-start gap-3">
            <!-- Ikon Api Animasi -->
            <div class="bg-brand-yellow/20 text-brand-yellow p-2 rounded-xl text-xl animate-pulse">
                <svg class="w-5 h-5 inline-block text-brand-yellow ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" /></svg>
            </div>
            <!-- Konten -->
            <div>
                <span class="inline-block bg-brand-yellow text-brand-navy text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider mb-1">Diskon 15%</span>
                <h4 class="font-bold text-brand-navy text-sm mb-1 leading-tight">Promo Berakhir Dalam:</h4>
                
                <!-- COUNTDOWN TIMER SECTION -->
                <div class="flex gap-1.5 mb-3 mt-2">
                    <div class="bg-red-50 text-red-600 font-bold px-2 py-1 rounded-lg text-xs text-center border border-red-100 w-10 shadow-inner">
                        <span id="promo-hours">23</span><span class="block text-[8px] font-semibold text-red-400 mt-0.5 uppercase tracking-wide">JAM</span>
                    </div>
                    <div class="text-slate-300 font-bold self-center text-xs -mt-3">:</div>
                    <div class="bg-red-50 text-red-600 font-bold px-2 py-1 rounded-lg text-xs text-center border border-red-100 w-10 shadow-inner">
                        <span id="promo-minutes">59</span><span class="block text-[8px] font-semibold text-red-400 mt-0.5 uppercase tracking-wide">MNT</span>
                    </div>
                    <div class="text-slate-300 font-bold self-center text-xs -mt-3">:</div>
                    <div class="bg-red-50 text-red-600 font-bold px-2 py-1 rounded-lg text-xs text-center border border-red-100 w-10 shadow-inner">
                        <span id="promo-seconds">59</span><span class="block text-[8px] font-semibold text-red-400 mt-0.5 uppercase tracking-wide">DTK</span>
                    </div>
                </div>

                <a href="https://wa.me/6289508029834?text=Halo%20Admin%20Isee%20Digital,%20saya%20ingin%20mengklaim%20Promo%20Diskon%2015%25!" target="_blank" class="inline-flex items-center justify-center gap-1.5 w-full bg-brand-blue hover:bg-blue-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    Klaim Sekarang <span class="text-sm">→</span>
                </a>
            </div>
        </div>
    </div>
