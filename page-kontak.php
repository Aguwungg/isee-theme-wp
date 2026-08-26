<?php /* Template Name: Kontak */ get_header(); ?>
<main>
<!-- 3. HERO SECTION (Latar Belakang Gelap) -->
        <section class="bg-brand-navy pt-40 pb-40 text-center px-4 relative overflow-hidden">
            <!-- Breadcrumb -->
            <p class="text-slate-400 font-semibold text-xs tracking-widest uppercase mb-4">Beranda <span class="mx-2">/</span> Kontak</p>
            <!-- Judul -->
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 tracking-tight">Kontak Kami</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
                Kami siap membantu bisnis Anda berkembang melalui strategi digital yang tepat dan efektif. Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami.
            </p>
            <!-- Dekorasi Latar Belakang -->
            <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;"></div>
        </section>

        <!-- 4. KARTU INFORMASI KONTAK (Overlapping & Fully Clickable) -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <!-- Kartu 1: Kantor Kami (Google Maps Link) -->
                <a href="https://maps.google.com/?q=Jl.+Agus+Salim+No.+07,+Serut,+Prambanan,+Kec.+Prambanan,+Kabupaten+Sleman,+Daerah+Istimewa+Yogyakarta+55572" target="_blank" class="group bg-white p-8 rounded-3xl shadow-xl border border-slate-100 text-center hover:-translate-y-2.5 hover:shadow-[0_20px_40px_rgba(4,107,210,0.16)] hover:border-blue-200 transition-all duration-300 cursor-pointer flex flex-col items-center justify-between">
                    <div class="w-full flex flex-col items-center">
                        <div class="w-14 h-14 rounded-2xl bg-red-50/80 border border-red-100 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-red-100/80 transition-all duration-300 shadow-sm">
                            <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-navy mb-3 group-hover:text-brand-blue transition-colors">Kantor Kami</h3>
                        <p class="text-slate-500 text-sm leading-relaxed px-2 mb-4">Jl. Agus Salim No. 07, Serut, Prambanan, Kec. Prambanan, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55572</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-blue group-hover:translate-x-1 transition-transform">Buka di Google Maps →</span>
                </a>
                
                <!-- Kartu 2: Telephone/Whatsapp (WA Link) -->
                <a href="https://wa.me/6289508029834?text=Halo%20Admin%20Isee%20Digital,%20saya%20ingin%20berkonsultasi" target="_blank" class="group bg-white p-8 rounded-3xl shadow-xl border border-slate-100 text-center hover:-translate-y-2.5 hover:shadow-[0_20px_40px_rgba(37,211,102,0.16)] hover:border-emerald-200 transition-all duration-300 cursor-pointer flex flex-col items-center justify-between">
                    <div class="w-full flex flex-col items-center">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50/80 border border-emerald-100 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-emerald-100/80 transition-all duration-300 shadow-sm">
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" fill="#25D366"/>
                                <path d="M17.472 14.382c-.301-.15-1.78-.878-2.056-.979-.276-.1-.476-.15-.676.15-.2.3-.776.978-.952 1.178-.175.2-.35.225-.65.075-.3-.15-1.268-.467-2.417-1.493-.893-.797-1.496-1.782-1.672-2.083-.175-.301-.018-.464.132-.613.135-.134.3-.35.45-.525.15-.175.2-.301.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.63-.926-2.23-.243-.585-.49-.505-.676-.514-.175-.008-.375-.008-.575-.008-.2 0-.525.075-.8.375-.275.3-1.05 1.027-1.05 2.504 0 1.477 1.075 2.903 1.225 3.103.15.2 2.113 3.226 5.118 4.524.714.309 1.272.493 1.706.63.717.228 1.37.196 1.886.119.576-.086 1.78-.727 2.03-1.428.25-.701.25-1.302.175-1.428-.075-.125-.275-.2-.576-.35z" fill="#FFFFFF"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-navy mb-3 group-hover:text-emerald-600 transition-colors">Telephone/Whatsapp</h3>
                        <p class="text-brand-blue font-bold text-base mb-4">+62-895-0802-9834</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 group-hover:translate-x-1 transition-transform">Hubungi via WhatsApp →</span>
                </a>

                <!-- Kartu 3: Gmail (Mailto Link) -->
                <a href="mailto:iseedigitalmarketing@gmail.com" target="_blank" class="group bg-white p-8 rounded-3xl shadow-xl border border-slate-100 text-center hover:-translate-y-2.5 hover:shadow-[0_20px_40px_rgba(234,67,53,0.16)] hover:border-rose-200 transition-all duration-300 cursor-pointer flex flex-col items-center justify-between">
                    <div class="w-full flex flex-col items-center">
                        <div class="w-14 h-14 rounded-2xl bg-rose-50/80 border border-rose-100 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-rose-100/80 transition-all duration-300 shadow-sm">
                            <svg class="w-8 h-8 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-navy mb-3 group-hover:text-rose-600 transition-colors">Gmail</h3>
                        <p class="text-brand-blue font-bold text-sm sm:text-base break-all mb-4">iseedigitalmarketing@gmail.com</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 group-hover:translate-x-1 transition-transform">Kirim Email Sekarang →</span>
                </a>
            </div>
        </section>

        <!-- FORM KONTAK INTERAKTIF (DENGAN VALIDASI VANILLA JS) -->
        <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-8 sm:p-12 rounded-3xl shadow-xl border border-slate-100">
                <div class="text-center mb-8">
                    <span class="inline-block bg-blue-50 text-brand-blue text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">Form Konsultasi</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">Kirim Pesan Langsung</h2>
                    <p class="text-slate-500 text-sm mt-2">Isi formulir di bawah ini dan tim kami akan segera menghubungi Anda via WhatsApp.</p>
                </div>

                <div id="contact-form-error" class="hidden mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-600 text-sm font-semibold"></div>

                <form id="contact-form" class="space-y-6" novalidate>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="contact-name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="contact-name" placeholder="Masukkan nama Anda..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label for="contact-email-wa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp / Email <span class="text-red-500">*</span></label>
                            <input type="text" id="contact-email-wa" placeholder="Contoh: 081234567890 atau email@domain.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="contact-service" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Layanan Yang Diminati</label>
                        <select id="contact-service" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all text-slate-700 font-medium">
                            <option value="Konsultasi Umum">Konsultasi Umum</option>
                            <option value="Manajemen Media Sosial">Manajemen Media Sosial</option>
                            <option value="Advertiser Google & Meta Ads">Advertiser Google & Meta Ads</option>
                            <option value="Jasa Pembuatan Website">Jasa Pembuatan Website</option>
                            <option value="Jasa Kelola Marketplace">Jasa Kelola Marketplace</option>
                            <option value="Host Live Streaming">Host Live Streaming</option>
                            <option value="Desain Grafis & Branding">Desain Grafis & Branding</option>
                        </select>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pesan Anda <span class="text-red-500">*</span></label>
                        <textarea id="contact-message" rows="4" placeholder="Tuliskan kebutuhan atau pertanyaan Anda..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all"></textarea>
                    </div>

                    <button type="submit" class="group w-full bg-brand-blue hover:bg-blue-700 text-white font-extrabold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                        <span>Kirim Pesan via WhatsApp</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-0 opacity-0 group-hover:w-5 group-hover:opacity-100 group-hover:ml-2 transition-all duration-300 ease-in-out">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </section>

        <!-- 5. SOSIAL MEDIA -->
        <section class="py-24 bg-brand-light">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy mb-12">Sosial Media</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Instagram -->
                    <a href="https://instagram.com/isee_digitalmarketing" target="_blank" class="group bg-white border border-slate-200 p-8 rounded-3xl flex flex-col items-center justify-center hover:border-pink-300 hover:shadow-[0_20px_40px_rgba(253,29,29,0.15)] hover:-translate-y-2 transition-all duration-300 cursor-pointer">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-amber-500 via-rose-500 to-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300 shadow-md">
                            <svg class="w-8 h-8 fill-current text-white" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-extrabold text-brand-navy group-hover:text-rose-600 transition-colors">Instagram</h4>
                        <p class="text-slate-500 font-medium text-sm mt-1">@isee_digitalmarketing</p>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-500 mt-3 group-hover:translate-x-1 transition-transform">Kunjungi Profil →</span>
                    </a>
                    
                    <!-- TikTok -->
                    <a href="https://www.tiktok.com/@isee_digitalmarketing" target="_blank" class="group bg-white border border-slate-200 p-8 rounded-3xl flex flex-col items-center justify-center hover:border-slate-800 hover:shadow-[0_20px_40px_rgba(15,23,42,0.2)] hover:-translate-y-2 transition-all duration-300 cursor-pointer">
                        <div class="w-16 h-16 rounded-2xl bg-slate-900 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300 shadow-md">
                            <svg class="w-8 h-8 fill-current text-white" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 11-5.2-1.74 2.89 2.89 0 012.31-1.37V9.06a6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 0010.8 4.48V10a8.28 8.28 0 005.15 1.78V8.33a4.85 4.85 0 01-3.5-1.64z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-extrabold text-brand-navy group-hover:text-slate-900 transition-colors">TikTok</h4>
                        <p class="text-slate-500 font-medium text-sm mt-1">Isee Digital Marketing</p>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-800 mt-3 group-hover:translate-x-1 transition-transform">Kunjungi Akun →</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 6. PETA LOKASI -->
        <section class="w-full relative z-0 bg-slate-200">
            <!-- Google Maps Embed -->
            <iframe src="https://maps.google.com/maps?q=Jl.%20Agus%20Salim%20No.%2007,%20Serut,%20Prambanan,%20Kec.%20Prambanan,%20Kabupaten%20Sleman,%20Daerah%20Istimewa%20Yogyakarta%2055572&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-80 md:h-[500px] object-cover"></iframe>
        </section>

        <!-- 7. BOTTOM CTA -->
        <section class="bg-brand-blue py-20 text-center px-4 relative overflow-hidden">
            <div class="max-w-3xl mx-auto relative z-10">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-10 leading-tight">Siap Bekerja Sama Dengan Kami?</h2>
                <a href="https://wa.me/6289508029834?text=Halo%20Admin%20Isee%20Digital,%20saya%20ingin%20berkonsultasi" target="_blank" class="group flex items-center justify-center bg-brand-yellow text-brand-navy px-10 py-3.5 rounded-full font-bold hover:bg-[#25D366] hover:text-white transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                    <span>KONTAK KAMI</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-0 opacity-0 overflow-hidden group-hover:w-5 group-hover:opacity-100 group-hover:ml-2 transition-all duration-300 ease-in-out">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </a>
            </div>
            <!-- Dekorasi Latar Belakang Lingkaran -->
            <div class="absolute inset-0 flex justify-center items-center opacity-10 pointer-events-none">
                <div class="w-[800px] h-[800px] border-[40px] border-white rounded-full absolute -ml-[400px]"></div>
                <div class="w-[500px] h-[500px] border-[30px] border-white rounded-full absolute ml-[300px] mt-[200px]"></div>
            </div>
        </section>
    </main>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Validasi & Form Submission Kontak (Vanilla JS)
        const contactForm = document.getElementById("contact-form");
        const contactError = document.getElementById("contact-form-error");

        if (contactForm) {
            contactForm.addEventListener("submit", (e) => {
                e.preventDefault();
                
                const name = document.getElementById("contact-name").value.trim();
                const emailWa = document.getElementById("contact-email-wa").value.trim();
                const service = document.getElementById("contact-service").value;
                const message = document.getElementById("contact-message").value.trim();

                let errors = [];

                if (!name) {
                    errors.push("Nama lengkap wajib diisi.");
                }
                if (!emailWa) {
                    errors.push("Nomor WhatsApp atau Email wajib diisi.");
                }
                if (!message) {
                    errors.push("Pesan Anda wajib diisi.");
                }

                if (errors.length > 0) {
                    contactError.innerHTML = errors.join("<br>");
                    contactError.classList.remove("hidden");
                    return;
                }

                contactError.classList.add("hidden");
                contactError.innerHTML = "";

                // Redirect to WhatsApp with formatted text
                const waText = `Halo Admin Isee Digital,%0ANama: ${encodeURIComponent(name)}%0AKontak: ${encodeURIComponent(emailWa)}%0ALayanan Diminati: ${encodeURIComponent(service)}%0APesan: ${encodeURIComponent(message)}`;
                const waUrl = `https://wa.me/6289508029834?text=${waText}`;

                window.open(waUrl, "_blank");
            });
        }
    });
</script>
<?php get_footer(); ?>