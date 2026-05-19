<?php $__env->startSection('title', 'Profil Toko - Toko Mitra Sidoarjo'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white overflow-hidden">

    <!-- Hero Section -->
    <section class="relative bg-white overflow-hidden pt-16 pb-0 lg:pt-24">

        <div class="absolute inset-0 pointer-events-none">
            <svg class="absolute inset-0 w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="aboutDotGrid" x="0" y="0" width="28" height="28" patternUnits="userSpaceOnUse">
                        <circle cx="1.5" cy="1.5" r="1.5" fill="#f97316" opacity="0.15" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#aboutDotGrid)" />
            </svg>
            <div class="absolute -top-20 -left-20 w-80 h-80 rounded-full opacity-10 pointer-events-none"
                style="background: radial-gradient(circle, #f97316, transparent 70%);"></div>
            <div class="absolute -bottom-10 -right-10 w-96 h-96 rounded-full opacity-8 pointer-events-none"
                style="background: radial-gradient(circle, #fb923c, transparent 70%);"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

                <div class="flex-1 flex flex-col items-center text-center lg:items-start lg:text-left space-y-6 lg:space-y-7">

                    <span class="inline-flex items-center gap-2 py-1.5 px-5 rounded-full text-xs sm:text-sm font-bold text-orange-700"
                        style="background: #fff7ed; border: 1.5px solid #fed7aa; font-family: 'Poppins', sans-serif;">
                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                        100% Produk UMKM Asli Sidoarjo
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 leading-tight tracking-tighter text-center lg:text-left w-full"
                        style="font-family: 'Poppins', sans-serif;">
                        Warisan Rasa,<br>
                        <span class="text-orange-600 relative inline-block">
                            Kualitas Terjamin.
                            <svg class="absolute -bottom-1.5 left-0 w-full" viewBox="0 0 340 10" fill="none">
                                <path d="M4,7 Q85,2 170,6 Q255,10 336,4" stroke="#f97316" stroke-width="3.5" fill="none" stroke-linecap="round" opacity="0.5" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-gray-500 leading-relaxed max-w-xl text-center lg:text-left mx-auto lg:mx-0"
                        style="font-family: 'Poppins', sans-serif;">
                        <?php echo e($setting->store_description ?? 'Toko Mitra Sidoarjo hadir untuk mengangkat potensi luar biasa para pengrajin oleh-oleh di pesisir Delta Sidoarjo ke kancah digital — membawa cita rasa otentik langsung ke tangan Anda.'); ?>

                    </p>

                    <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a href="<?php echo e(route('products.index')); ?>"
                            class="inline-flex items-center gap-2 bg-orange-600 text-white px-7 py-3.5 rounded-xl font-bold text-sm hover:bg-orange-700 transition-all shadow-lg shadow-orange-600/30"
                            style="font-family: 'Poppins', sans-serif;">
                            <i class="fa-solid fa-store"></i> Lihat Produk Kami
                        </a>
                        <a href="https://wa.me/<?php echo e($setting->store_phone ?? ''); ?>" target="_blank"
                            class="inline-flex items-center gap-2 bg-white text-gray-700 px-7 py-3.5 rounded-xl font-bold text-sm border border-gray-200 hover:border-orange-400 hover:text-orange-600 transition-all"
                            style="font-family: 'Poppins', sans-serif;">
                            <i class="fa-brands fa-whatsapp text-green-500"></i> Hubungi Kami
                        </a>
                    </div>

                </div>

                <div class="flex-1 flex justify-center lg:justify-end relative w-full max-w-lg lg:max-w-none">
                    <div class="absolute inset-0 pointer-events-none">
                        <div class="absolute top-4 right-4 w-full h-full rounded-3xl opacity-40"
                            style="background: linear-gradient(135deg, #fed7aa, #fff7ed); transform: rotate(3deg) scale(0.97);"></div>
                    </div>

                    <div class="relative z-10 w-full max-w-md lg:max-w-xl">
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-orange-900/10 border-4 border-white bg-white">
                            <img src="<?php echo e(asset('images/profil2.jpg')); ?>"
                                alt="Produk Oleh-oleh Khas Sidoarjo"
                                class="w-full h-auto object-cover"
                                style="aspect-ratio: 1/1; object-position: center;">
                            <div class="absolute bottom-0 left-0 right-0 h-1/4 pointer-events-none"
                                style="background: linear-gradient(to top, rgba(255,255,255,0.5), transparent);"></div>
                        </div>

                        <div class="absolute -top-4 -left-4 sm:-top-5 sm:-left-5 bg-orange-600 text-white rounded-2xl px-4 py-2.5 shadow-xl shadow-orange-600/30 z-20">
                            <p class="text-xs font-bold opacity-80" style="font-family:'Poppins',sans-serif;">Berdiri Sejak</p>
                            <p class="text-xl font-black leading-none" style="font-family:'Poppins',sans-serif;">2004</p>
                        </div>

                        <div class="absolute -bottom-4 -right-4 sm:-bottom-5 sm:-right-5 bg-white border-2 border-orange-100 rounded-2xl px-4 py-2.5 shadow-xl z-20 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 text-lg flex-shrink-0">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400" style="font-family:'Poppins',sans-serif;">Rating Toko</p>
                                <p class="text-base font-black text-gray-900" style="font-family:'Poppins',sans-serif;">4.9 / 5.0</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="relative mt-16 z-10">
            <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full block">
                <path d="M0,40 C360,80 1080,0 1440,40 L1440,60 L0,60 Z" fill="#f9fafb" />
            </svg>
        </div>
    </section>

    <!-- STATISTICS BAR -->
    <section class="bg-gray-50 py-14">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 mx-auto bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-xl mb-3">
                        <i class="fa-solid fa-shop"></i>
                    </div>
                    <p class="text-3xl font-black text-gray-900" style="font-family:'Poppins',sans-serif;">50+</p>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Mitra UMKM</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 mx-auto bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-xl mb-3">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <p class="text-3xl font-black text-gray-900" style="font-family:'Poppins',sans-serif;">200+</p>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Produk Tersedia</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 mx-auto bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-3">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <p class="text-3xl font-black text-gray-900" style="font-family:'Poppins',sans-serif;">5rb+</p>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Pelanggan Puas</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 mx-auto bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-xl mb-3">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <p class="text-3xl font-black text-gray-900" style="font-family:'Poppins',sans-serif;">100%</p>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Produk Lokal</p>
                </div>

            </div>
        </div>
    </section>

    <!-- SEJARAH & PROFIL NARATIF -->
    <section class="py-20 bg-gray-50/50 border-y border-gray-100 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-1/2 left-[-10%] w-[30%] h-[50%] rounded-full opacity-5"
                style="background: radial-gradient(circle, #f97316, transparent 70%);"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

                <div class="flex-1 w-full max-w-lg lg:max-w-none relative order-2 lg:order-1">
                    <div class="absolute inset-0 pointer-events-none">
                        <div class="absolute top-4 left-4 w-full h-full rounded-3xl opacity-30"
                            style="background: linear-gradient(135deg, #f97316, #ffedd5); transform: rotate(-3deg) scale(0.97);"></div>
                    </div>

                    <div class="relative z-10 w-full max-w-md lg:max-w-xl mx-auto">
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-orange-950/5 border-4 border-white bg-white group">
                            <img src="<?php echo e(asset('images/gambar1.jpeg')); ?>"
                                alt="Galeri Toko Mitra Sidoarjo"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                style="aspect-ratio: 1/1; object-position: center;"
                                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800';">
                            <div class="absolute bottom-4 left-4 right-4 bg-white/80 backdrop-blur-md border border-white/20 rounded-2xl p-4 shadow-lg flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 text-lg flex-shrink-0">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-orange-600 uppercase tracking-widest">Lokasi Fisik</p>
                                    <p class="text-xs font-black text-gray-800">Jl. Mojopahit No. 50, Sidoarjo</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 flex flex-col items-center text-center lg:items-start lg:text-left space-y-6 order-1 lg:order-2">
                    <span class="inline-flex items-center gap-2 py-1.5 px-5 rounded-full text-xs font-bold text-orange-700"
                        style="background: #fff7ed; border: 1.5px solid #fed7aa; font-family: 'Poppins', sans-serif;">
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                        Profil & Sejarah Toko
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 leading-tight tracking-tight"
                        style="font-family: 'Poppins', sans-serif;">
                        Destinasi Kuliner & <span class="text-orange-600">Oleh-Oleh Legendaris</span> Sidoarjo
                    </h2>

                    <div class="space-y-4 text-sm sm:text-base text-gray-600 leading-relaxed font-medium"
                        style="font-family: 'Poppins', sans-serif;">
                        <p>
                            <strong class="text-orange-600 font-extrabold">Toko Mitra Sidoarjo</strong> adalah salah satu toko oleh-oleh terbesar yang ada di Kabupaten Sidoarjo. Toko ini berlokasi strategis di <span class="font-bold text-gray-800">Jl. Mojopahit No. 50, Sidoarjo</span>. Berdiri kokoh sejak sekitar <span class="font-bold text-gray-800">tahun 2004</span>, toko kami telah menjadi pelestari cita rasa kuliner otentik khas pesisir Jawa Timur.
                        </p>
                        <p>
                            Kami bangga menjual berbagai macam oleh-oleh khas Sidoarjo berkualitas terbaik, baik dalam bentuk mentah siap olah maupun hidangan matang siap saji. Beberapa produk andalan kami yang sangat dicintai pelanggan antara lain: <span class="font-bold text-orange-600">bandeng asap</span> premium, gurih manisnya <span class="font-bold text-orange-600">petis udang</span>, permen asem tradisional yang manis segar, renyahnya <span class="font-bold text-orange-600">kerupuk udang</span>, hingga minuman herbal segar berkhasiat seperti <span class="font-bold text-orange-600">sinom</span>.
                        </p>
                        <p>
                            Berkat kelengkapan produk and konsistensi kualitas selama dua dekade, <strong class="text-gray-900 font-extrabold">Toko Mitra Sidoarjo</strong> kini menjelma menjadi salah satu destinasi wisata belanja oleh-oleh utama yang terbesar dan paling lengkap di Kabupaten Sidoarjo. Kunjungan Anda adalah bagian penting dari perjalanan warisan kuliner kami.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- VALUE CARDS -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="inline-block py-1 px-4 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-widest mb-3">Komitmen Kami</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight" style="font-family:'Poppins',sans-serif;">
                    Mengapa Memilih <span class="text-orange-600">Toko Mitra?</span>
                </h2>
                <p class="text-gray-500 mt-3 max-w-xl mx-auto text-sm sm:text-base">Kami berkomitmen menghadirkan produk terbaik dengan layanan terpercaya untuk setiap pelanggan kami.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                <div class="group relative p-8 rounded-3xl border border-gray-100 overflow-hidden hover:-translate-y-2 hover:shadow-xl transition-all duration-300"
                    style="background: linear-gradient(145deg, #fff7ed, #fed7aa);">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                        style="background: radial-gradient(circle at center, rgba(249,115,22,0.1), transparent 70%);"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl mb-6 shadow-lg"
                            style="background-color: #ea580c;">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <h3 class="text-lg font-black text-gray-900 mb-3" style="font-family:'Poppins',sans-serif;">Kualitas Alami</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Hanya mengkurasi produk dengan bahan baku segar khas Sidoarjo tanpa pengawet buatan berlebih.</p>
                    </div>
                </div>

                <div class="group relative p-8 rounded-3xl border border-gray-100 overflow-hidden hover:-translate-y-2 hover:shadow-xl transition-all duration-300"
                    style="background: linear-gradient(145deg, #fdf4ff, #f5d0fe);">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                        style="background: radial-gradient(circle at center, rgba(168,85,247,0.1), transparent 70%);"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl mb-6 shadow-lg"
                            style="background-color: #a21caf;">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </div>
                        <h3 class="text-lg font-black text-gray-900 mb-3" style="font-family:'Poppins',sans-serif;">Pemberdayaan UMKM</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Setiap transaksi Anda adalah dukungan nyata bagi kelangsungan ekonomi pengrajin tradisional dan nelayan Sidoarjo.</p>
                    </div>
                </div>

                <div class="group relative p-8 rounded-3xl border border-gray-100 overflow-hidden hover:-translate-y-2 hover:shadow-xl transition-all duration-300"
                    style="background: linear-gradient(145deg, #eff6ff, #bfdbfe);">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                        style="background: radial-gradient(circle at center, rgba(37,99,235,0.1), transparent 70%);"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl mb-6 shadow-lg"
                            style="background-color: #2563eb;">
                            <i class="fa-solid fa-microchip"></i>
                        </div>
                        <h3 class="text-lg font-black text-gray-900 mb-3" style="font-family:'Poppins',sans-serif;">Inovasi Digital</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Sistem rekomendasi pintar berbasis AI membantu Anda menemukan produk yang paling sesuai selera dan kebutuhan.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- LOKASI & MAPS -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12">
                <span class="inline-block py-1 px-4 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-widest mb-3">Temukan Kami</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight" style="font-family:'Poppins',sans-serif;">
                    Kunjungi <span class="text-orange-600">Galeri Kami</span>
                </h2>
                <p class="text-gray-500 mt-3 text-sm sm:text-base">Kami terbuka untuk kunjungan dan tester produk secara langsung.</p>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex flex-col lg:flex-row">

                    <div class="lg:w-5/12 p-8 sm:p-12 flex flex-col justify-between gap-8">
                        <div class="space-y-7">

                            <div class="flex gap-5 items-start group">
                                <div class="w-12 h-12 shrink-0 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center text-lg group-hover:bg-orange-600 group-hover:text-white transition-all duration-300">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Alamat</p>
                                    <p class="text-sm font-semibold text-gray-800 leading-relaxed"><?php echo e($setting->store_address ?? 'Jl. Mojopahit No.44-50, Kebonsari, Sidokare, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61214'); ?></p>
                                </div>
                            </div>

                            <div class="flex gap-5 items-start group">
                                <div class="w-12 h-12 shrink-0 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-lg group-hover:bg-green-600 group-hover:text-white transition-all duration-300">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">WhatsApp / Telepon</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($setting->store_phone ?? '0896-7601-1299'); ?></p>
                                </div>
                            </div>

                            <div class="flex gap-5 items-start group">
                                <div class="w-12 h-12 shrink-0 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Email Resmi</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($setting->store_email ?? 'tokomitrasidoarjo@gmail.com'); ?></p>
                                </div>
                            </div>

                            <div class="flex gap-5 items-start group">
                                <div class="w-12 h-12 shrink-0 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center text-lg group-hover:bg-purple-600 group-hover:text-white transition-all duration-300">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Jam Operasional</p>
                                    <p class="text-sm font-semibold text-gray-800">Setiap Hari: 08.00 – 21.00 WIB</p>
                                </div>
                            </div>

                        </div>

                        <a href="https://wa.me/<?php echo e($setting->store_phone ?? ''); ?>" target="_blank"
                            class="inline-flex items-center justify-center gap-3 bg-orange-600 text-white px-8 py-4 rounded-2xl font-bold text-sm hover:bg-orange-700 transition-all shadow-lg shadow-orange-600/20 w-full sm:w-auto"
                            style="font-family:'Poppins',sans-serif;">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            Chat via WhatsApp
                        </a>
                    </div>

                    <div class="lg:w-7/12 bg-gray-100 min-h-[380px] lg:min-h-[500px]">
                        <?php if($setting && $setting->google_maps_embed): ?>
                        <?php echo $setting->google_maps_embed; ?>

                        <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center p-10 text-center min-h-[380px]">
                            <div class="w-20 h-20 bg-gray-200 rounded-2xl flex items-center justify-center mb-4">
                                <i class="fa-solid fa-map-location-dot text-3xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-400 text-sm font-medium">Peta belum dikonfigurasi oleh admin.</p>
                            <p class="text-gray-300 text-xs mt-1">Hubungi admin untuk menambahkan Google Maps.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BAWAH -->
    <section class="pt-20 pb-28 -mb-12 bg-white relative z-10">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="relative inline-block mb-6">
                <span class="inline-block py-1 px-4 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-widest">Mulai Belanja</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight mb-4" style="font-family:'Poppins',sans-serif;">
                Siap Menikmati <span class="text-orange-600">Kelezatan Sidoarjo?</span>
            </h2>
            <p class="text-gray-500 leading-relaxed mb-8 text-sm sm:text-base max-w-xl mx-auto">
                Jelajahi ratusan produk pilihan kami dan temukan rasa yang akan membuat Anda selalu rindu kembali.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="<?php echo e(route('products.index')); ?>"
                    class="inline-flex items-center gap-2 bg-orange-600 text-white px-8 py-4 rounded-xl font-bold text-sm hover:bg-orange-700 transition-all shadow-xl shadow-orange-600/25"
                    style="font-family:'Poppins',sans-serif;">
                    <i class="fa-solid fa-store"></i> Lihat Katalog Produk
                </a>
                <a href="<?php echo e(route('spk_buyer.index')); ?>"
                    class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-4 rounded-xl font-bold text-sm hover:bg-gray-800 transition-all"
                    style="font-family:'Poppins',sans-serif;">
                    <i class="fa-solid fa-wand-magic-sparkles text-yellow-400"></i> Rekomendasi Pintar
                </a>
            </div>
        </div>
    </section>

</div>

<style>
    iframe {
        width: 100% !important;
        height: 100% !important;
        border: 0;
        min-height: 380px;
        display: block;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/about.blade.php ENDPATH**/ ?>