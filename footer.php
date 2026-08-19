    <!-- 7. FOOTER (MASTER TEMPLATE) -->
    <footer class="bg-brand-navy text-slate-400 py-16 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 relative z-10">
            <!-- Footer Col 1 -->
            <div class="col-span-1 md:col-span-2 lg:col-span-1">
                <a href="<?php echo home_url('/'); ?>" class="inline-block mb-6">
                    <h4 class="text-white text-2xl font-extrabold tracking-tight">Isee Digital</h4>
                </a>
                <p class="mb-6 text-sm leading-relaxed">Mitra strategis Anda dalam merancang, mengeksekusi, dan mengoptimalkan kampanye digital marketing yang berorientasi pada hasil nyata.</p>
                <div class="space-y-2">
                    <p class="flex items-center gap-3 text-sm"><span class="text-brand-blue"><svg class="w-5 h-5 inline-block hover:text-[#4285F4] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C7.58 0 4 3.58 4 8c0 5.25 7 13 8 13s8-7.75 8-13c0-4.42-3.58-8-8-8zm0 11c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/></svg></span> Sleman, Yogyakarta</p>
                    <p class="flex items-center gap-3 text-sm"><span class="text-brand-blue"><svg class="w-5 h-5 inline-block hover:text-[#25D366] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M11.42 21.815a10.024 10.024 0 0 1-4.908-1.285l-.351-.208-3.641.954.97-3.548-.228-.363a10.027 10.027 0 0 1-1.47-5.228C1.792 6.586 6.326 2.05 11.87 2.05a10.027 10.027 0 0 1 7.11 2.942 10.02 10.02 0 0 1 2.936 7.1 10.01 10.01 0 0 1-10.495 9.723M11.87 0a11.907 11.907 0 0 0-11.87 11.91 11.9 11.9 0 0 0 1.594 5.96L0 24l6.324-1.657a11.884 11.884 0 0 0 5.546 1.365c6.568 0 11.9-5.342 11.9-11.911a11.9 11.9 0 0 0-3.486-8.435A11.905 11.905 0 0 0 11.87 0m6.262 16.326c-.27-.135-1.597-.788-1.844-.88-.247-.09-.427-.134-.607.135-.181.27-.698.88-.855 1.06-.157.18-.315.203-.585.068-.27-.135-1.14-.42-2.17-1.336-.803-.711-1.345-1.59-1.503-1.86-.157-.27-.017-.417.118-.551.121-.122.27-.316.405-.473.135-.157.18-.27.27-.45.09-.18.045-.338-.022-.473-.067-.135-.607-1.464-.832-2.003-.22-.525-.441-.453-.607-.461-.157-.008-.337-.008-.517-.008s-.472.067-.719.337c-.248.27-.945.923-.945 2.25 0 1.328.967 2.611 1.102 2.791.135.18 1.906 2.909 4.619 4.081.647.28 1.15.447 1.542.573.65.207 1.242.178 1.708.107.525-.078 1.597-.652 1.821-1.282.225-.63.225-1.171.157-1.282-.067-.113-.247-.18-.517-.315"/></svg></span> info@iseedigital.com</p>
                </div>
            </div>
            
            <!-- Footer Col 2 -->
            <div>
                <h5 class="text-white font-bold mb-6 tracking-wide text-sm uppercase">Perusahaan</h5>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="<?php echo home_url('/'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Beranda</a></li>
                    <li><a href="<?php echo home_url('/tentang-kami'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Tentang Kami</a></li>
                    <li><a href="<?php echo home_url('/layanan'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Layanan</a></li>
                    <li><a href="<?php echo home_url('/lowongan'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Karir</a></li>
                </ul>
            </div>
            
            <!-- Footer Col 3 -->
            <div>
                <h5 class="text-white font-bold mb-6 tracking-wide text-sm uppercase">Sumber Daya</h5>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="<?php echo home_url('/artikel'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Blog & Artikel</a></li>
                    <li><a href="<?php echo home_url('/testimoni'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Testimoni Klien</a></li>
                    <li><a href="<?php echo home_url('/kontak'); ?>" class="hover:text-brand-blue hover:translate-x-1 inline-block transition-all duration-300">Pusat Bantuan</a></li>
                </ul>
            </div>

            <!-- Footer Col 4 -->
            <div>
                <h5 class="text-white font-bold mb-6 tracking-wide text-sm uppercase">Sosial Media</h5>
                <div class="flex gap-4">
                    <a href="https://www.instagram.com/isee_digitalmarketing/" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:text-[#E1306C] transition-colors duration-300"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913a5.885 5.885 0 0 0 1.384 2.126A5.868 5.868 0 0 0 4.14 23.37c.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558a5.898 5.898 0 0 0 2.126-1.384 5.86 5.86 0 0 0 1.384-2.126c.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913a5.89 5.89 0 0 0-1.384-2.126A5.847 5.847 0 0 0 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227a3.81 3.81 0 0 1-.899 1.382 3.744 3.744 0 0 1-1.38.896c-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421a3.716 3.716 0 0 1-1.379-.899 3.644 3.644 0 0 1-.9-1.38c-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 1 0 0-12.324zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405a1.441 1.441 0 0 1-2.88 0 1.44 1.44 0 0 1 2.88 0z"/></svg></a>
                    <a href="https://www.tiktok.com/@iseedigitalmarketing?is_from_webapp=1&sender_device=pc" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:text-[#ff0050] transition-colors duration-300"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 3 15.68 6.34 6.34 0 0 0 9.34 22a6.34 6.34 0 0 0 6.33-6.33V9.05a8.28 8.28 0 0 0 4.77 1.48V7.1a4.79 4.79 0 0 1-0.85-.41z"/></svg></a>
                </div>
            </div>
        </div>
        
        <!-- Copyright Bottom -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-white/10 text-xs text-slate-500 flex flex-col md:flex-row justify-between items-center gap-4">
            <p>&copy; <?php echo date('Y'); ?> Isee Digital Marketing. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

    <script>
        // Navbar Dynamic Glassmorphism on Scroll
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 20) {
                navbar.classList.remove('bg-white', 'border-slate-100');
                navbar.classList.add('bg-white/10', 'backdrop-blur-md', 'border-white/20');
            } else {
                navbar.classList.add('bg-white', 'border-slate-100');
                navbar.classList.remove('bg-white/10', 'backdrop-blur-md', 'border-white/20');
            }
        });
    </script>
    <!-- Script Evergreen Countdown Timer -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            function startPromoTimer() {
                const timerDuration = 24 * 60 * 60 * 1000; // 24 Jam dalam milidetik
                let endTime = localStorage.getItem('isee_promo_end_time');

                // Jika belum ada waktu tersimpan, atau waktunya sudah lewat (kadaluarsa)
                if (!endTime || Date.now() > parseInt(endTime)) {
                    endTime = Date.now() + timerDuration;
                    localStorage.setItem('isee_promo_end_time', endTime);
                }

                function updateTimer() {
                    const now = Date.now();
                    const distance = endTime - now;

                    // Jika hitung mundur selesai (reset ulang)
                    if (distance <= 0) {
                        endTime = Date.now() + timerDuration;
                        localStorage.setItem('isee_promo_end_time', endTime);
                    }

                    // Perhitungan Jam, Menit, dan Detik
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    // Tampilkan ke dalam elemen HTML (tambahkan angka 0 di depan jika di bawah 10)
                    if (document.getElementById('promo-hours')) document.getElementById('promo-hours').innerText = hours.toString().padStart(2, '0');
                    if (document.getElementById('promo-minutes')) document.getElementById('promo-minutes').innerText = minutes.toString().padStart(2, '0');
                    if (document.getElementById('promo-seconds')) document.getElementById('promo-seconds').innerText = seconds.toString().padStart(2, '0');
                }

                // Jalankan fungsi update setiap 1 detik (1000ms)
                updateTimer(); // Pemanggilan pertama agar tidak delay
                setInterval(updateTimer, 1000);
            }

            // Inisialisasi Timer
            startPromoTimer();
        });
    </script>
    <script>
        // JS untuk Page Transition Smooth Overlay
        document.addEventListener("DOMContentLoaded", () => {
            const overlay = document.getElementById("page-transition");
            if (overlay) {
                // Fade out overlay saat dimuat
                setTimeout(() => {
                    overlay.classList.remove("opacity-100");
                    overlay.classList.add("opacity-0");
                }, 100);

                // Tambahkan delay saat klik link internal
                const links = document.querySelectorAll("a[href]");
                const currentDomain = window.location.hostname;
                
                links.forEach(link => {
                    link.addEventListener("click", (e) => {
                        const target = link.getAttribute("target");
                        const href = link.getAttribute("href");
                        
                        // Abaikan link blank, hash, atau eksternal
                        if (target === "_blank" || !href || href.startsWith("#") || href.startsWith("mailto:") || href.startsWith("tel:")) return;
                        
                        try {
                            const url = new URL(href, window.location.href);
                            if (url.hostname === currentDomain && url.pathname !== window.location.pathname) {
                                e.preventDefault();
                                overlay.classList.remove("opacity-0");
                                overlay.classList.add("opacity-100");
                                setTimeout(() => {
                                    window.location.href = href;
                                }, 400); // Sesuaikan dengan durasi animasi Tailwind
                            }
                        } catch(err) {
                            // URL tidak valid, biarkan perilaku default
                        }
                    });
                });
            }
        });
    </script>
    <?php wp_footer(); ?>
</body>
</html>
