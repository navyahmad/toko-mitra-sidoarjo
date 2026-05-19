<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero -->
<section class="relative overflow-hidden bg-white flex items-center" id="hero-section"
    style="min-height: calc(100vh - 64px);">

    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <svg class="absolute inset-0 w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="dotGrid" x="0" y="0" width="28" height="28" patternUnits="userSpaceOnUse">
                    <circle cx="1.5" cy="1.5" r="1.5" fill="#f97316" opacity="0.20" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#dotGrid)" />
        </svg>

        <div class="absolute -top-24 -right-24 w-[32rem] h-[32rem] blob-spin" style="opacity: 0.13;">
            <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <path fill="#f97316"
                    d="M430,290Q410,330,380,360Q350,390,310,410Q270,430,225,425Q180,420,145,398Q110,376,80,345Q50,314,42,272Q34,230,48,190Q62,150,90,118Q118,86,157,65Q196,44,238,38Q280,32,318,52Q356,72,390,100Q424,128,438,170Q452,212,430,250Z">
                </path>
            </svg>
        </div>

        <div class="absolute -bottom-16 -left-20 w-80 h-80 blob-spin-reverse" style="opacity: 0.10; animation-delay: 2s;">
            <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <path fill="#fb923c"
                    d="M432,298Q424,346,390,380Q356,414,308,432Q260,450,210,438Q160,426,120,398Q80,370,56,328Q32,286,30,240Q28,194,52,152Q76,110,112,80Q148,50,196,36Q244,22,290,38Q336,54,374,84Q412,114,432,160Q452,206,440,252Z">
                </path>
            </svg>
        </div>

        <div class="absolute top-0 right-0 w-72 h-72 md:w-96 md:h-96 rounded-full"
            style="background: radial-gradient(circle at top right, #ffedd5, transparent 70%); opacity: 0.6;"></div>

        <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 1440 100" fill="none" preserveAspectRatio="none">
            <path d="M0,60 C360,20 720,80 1080,40 C1260,25 1380,65 1440,50 L1440,100 L0,100 Z" fill="#fff7ed" opacity="0.5" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto w-full relative z-20 px-6 sm:px-8 md:px-10 lg:px-14">
        <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16 py-10 md:py-14">

            <div class="flex-1 relative flex flex-col items-center text-center lg:items-start lg:text-left">



                <span class="inline-flex items-center gap-2 py-1.5 px-5 rounded-full text-xs sm:text-sm font-semibold mb-5 text-orange-700 relative z-10"
                    style="background: #fff7ed; border: 1.5px solid #fed7aa; font-family: 'Poppins', sans-serif;">
                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                    100% Produk UMKM Asli Sidoarjo
                </span>

                <h1 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-[1.1] mb-5 tracking-tight text-center lg:text-left relative z-10 w-full"
                    style="font-family: 'Poppins', sans-serif;">
                    Rasa <span class="text-orange-600 relative inline-block">
                        Otentik
                        <svg class="absolute -bottom-1.5 left-0 w-full" viewBox="0 0 220 10" fill="none">
                            <path d="M4,7 Q55,2 110,6 Q165,10 216,4" stroke="#f97316" stroke-width="3.5" fill="none" stroke-linecap="round" opacity="0.5" />
                        </svg>
                    </span><br>
                    Dari <span class="text-orange-500">Khas Sidoarjo</span>
                </h1>

                <p class="text-gray-500 text-sm sm:text-base md:text-lg mb-10 max-w-lg text-center lg:text-left leading-relaxed relative z-10 mx-auto lg:mx-0"
                    style="font-family: 'Poppins', sans-serif;">
                    Temukan berbagai pilihan oleh-oleh khas Sidoarjo kualitas premium. Dari Bandeng Asap legendaris hingga Petis Udang yang menggugah selera.
                </p>



                <div class="flex flex-wrap gap-4 mb-10 w-full relative z-10 justify-center lg:justify-start">
                    <a href="<?php echo e(route('products.index')); ?>"
                        class="flex-none inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full font-bold text-white bg-orange-600 shadow-lg hover:bg-orange-700 hover:shadow-xl transition-all duration-300 hover:scale-105 text-sm sm:text-base whitespace-nowrap"
                        style="font-family: 'Poppins', sans-serif;">
                        <i class="fa-solid fa-bag-shopping"></i> Belanja Sekarang
                    </a>
                    <a href="<?php echo e(route('spk_buyer.index')); ?>"
                        class="flex-none inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full font-bold text-orange-600 bg-white border-2 border-orange-300 hover:border-orange-500 hover:bg-orange-50 transition-all duration-300 hover:scale-105 text-sm sm:text-base shadow-sm whitespace-nowrap"
                        style="font-family: 'Poppins', sans-serif;">
                        <i class="fa-solid fa-wand-magic-sparkles text-orange-500"></i> Rekomendasi Pintar
                    </a>
                </div>

                <div class="flex items-center gap-6 sm:gap-8 justify-center lg:justify-start text-center lg:text-left">
                    <div>
                        <div class="text-xl sm:text-2xl font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">50+</div>
                        <div class="text-xs text-gray-400 font-medium mt-0.5">Produk Lokal</div>
                    </div>
                    <div class="w-px h-8 bg-gray-200"></div>
                    <div>
                        <div class="text-xl sm:text-2xl font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">4.8★</div>
                        <div class="text-xs text-gray-400 font-medium mt-0.5">Rating Pembeli</div>
                    </div>
                    <div class="w-px h-8 bg-gray-200"></div>
                    <div>
                        <div class="text-xl sm:text-2xl font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">100%</div>
                        <div class="text-xs text-gray-400 font-medium mt-0.5">UMKM Asli</div>
                    </div>
                </div>
            </div>

            <div class="flex-shrink-0 relative flex items-center justify-center group w-full lg:w-auto" id="hero-img-wrap">

                <div class="absolute inset-0 rounded-full pointer-events-none transition-transform duration-700 group-hover:scale-110"
                    style="border: 5px solid #f97316; transform: scale(1.03); opacity: 0.35;"></div>
                <div class="absolute inset-0 rounded-full pointer-events-none ring-pulse"
                    style="border: 3px solid #fb923c; transform: scale(1.06); opacity: 0.15;"></div>

                <img src="<?php echo e(asset('storage/default/gambar2.jpeg')); ?>"
                    alt="Oleh-oleh Sidoarjo"
                    class="relative z-10 w-full h-full rounded-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                    style="border: 4px solid #f97316;
                            box-shadow: 0 20px 50px rgba(249,115,22,0.2), 0 0 0 8px rgba(249,115,22,0.08);">

                <!-- Kartu promo (dinonaktifkan)
                <div class="absolute z-30 bottom-6 -left-4 sm:bottom-12 sm:-left-12 hero-float" style="animation-delay: 0.8s;">
                    <div class="bg-white/90 backdrop-blur-sm border border-white shadow-xl p-3 sm:p-4 flex items-center gap-3 transition-transform duration-300 hover:-translate-y-2"
                         style="border-radius: 1rem;">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-lg sm:text-xl">
                            <i class="fa-solid fa-fire"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-xs sm:text-sm text-gray-500 font-medium mb-0.5" style="font-family: 'poppins', sans-serif;">terlaris</p>
                            <p class="text-sm sm:text-base font-bold text-gray-900 leading-none" style="font-family: 'poppins', sans-serif;">10rb+ terjual</p>
                        </div>
                    </div>
                </div> -->

                <div class="absolute z-20 pointer-events-none" style="top: 12%; right: 12%; transform: translate(50%, -50%);">
                    <div class="hero-float" style="animation-delay: 0.3s;">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white shadow-lg flex items-center justify-center"
                            style="border: 2px solid #fed7aa;">
                            <img src="<?php echo e(asset('images/ornamen_udang.png')); ?>" alt="" class="w-8 h-8 sm:w-9 sm:h-9 object-contain"
                                style="transform: rotate(-20deg);">
                        </div>
                    </div>
                </div>

                <div class="absolute z-20 pointer-events-none" style="bottom: 12%; left: 12%; transform: translate(-50%, 50%);">
                    <div class="hero-float" style="animation-delay: 1.5s;">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white shadow-lg flex items-center justify-center"
                            style="border: 2px solid #fed7aa;">
                            <img src="<?php echo e(asset('images/ornamen_bandeng.png')); ?>" alt="" class="w-8 h-8 sm:w-9 sm:h-9 object-contain"
                                style="transform: rotate(15deg) scaleX(-1);">
                        </div>
                    </div>
                </div>

                <div class="absolute z-20 pointer-events-none hidden sm:block" style="bottom: 23%; right: 4%; transform: translate(50%, 50%);">
                    <div class="hero-float" style="animation-delay: 2.2s;">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white shadow-md flex items-center justify-center"
                            style="border: 1.5px solid #fed7aa;">
                            <img src="<?php echo e(asset('images/ornamen_udang.png')); ?>" alt="" class="w-6 h-6 sm:w-7 sm:h-7 object-contain"
                                style="transform: rotate(25deg) scaleX(-1); opacity:0.8;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>










<!-- Kategori -->
<section class="py-16 bg-white relative overflow-hidden" id="kategori-section">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 via-orange-500 to-amber-400"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="inline-flex items-center gap-2 bg-orange-50 border border-orange-200 text-orange-600 text-xs font-bold px-4 py-1.5 rounded-full mb-4 tracking-wider uppercase">
                <i class="fa-solid fa-grip text-[10px]"></i> Jelajahi Kategori
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2" style="font-family:'Poppins',sans-serif;">
                Temukan <span class="text-orange-500">Produk Favoritmu</span>
            </h2>
            <p class="text-gray-400 text-sm sm:text-base max-w-md mx-auto">Pilih dari berbagai kategori oleh-oleh otentik khas Sidoarjo</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php
            // Mapping berdasarkan NAMA kategori agar selalu cocok meski icon di DB berbeda
            $catByName = [
            // Kategori lama (dari seeder awal)
            'olahan seafood' => ['icon'=>'fa-fish', 'from'=>'#fff7ed','to'=>'#fed7aa','icon_bg'=>'#ea580c','glow'=>'rgba(234,88,12,0.15)'],
            'kue tradisional' => ['icon'=>'fa-cake-candles', 'from'=>'#fefce8','to'=>'#fef08a','icon_bg'=>'#ca8a04','glow'=>'rgba(202,138,4,0.15)'],
            'camilan kering' => ['icon'=>'fa-cookie-bite', 'from'=>'#fff1f2','to'=>'#fecdd3','icon_bg'=>'#e11d48','glow'=>'rgba(225,29,72,0.15)'],
            'bumbu & sambal' => ['icon'=>'fa-pepper-hot', 'from'=>'#fff1f2','to'=>'#fecdd3','icon_bg'=>'#dc2626','glow'=>'rgba(220,38,38,0.15)'],

            // Kategori baru
            'makanan siap jadi'=> ['icon'=>'fa-utensils', 'from'=>'#fffbeb','to'=>'#fde68a','icon_bg'=>'#d97706','glow'=>'rgba(217,119,6,0.15)'],
            'camilan basah' => ['icon'=>'fa-ice-cream', 'from'=>'#fdf4ff','to'=>'#f5d0fe','icon_bg'=>'#a21caf','glow'=>'rgba(162,28,175,0.15)'],
            'bumbu' => ['icon'=>'fa-mortar-pestle', 'from'=>'#fff1f2','to'=>'#fecdd3','icon_bg'=>'#dc2626','glow'=>'rgba(220,38,38,0.15)'],
            'sambal' => ['icon'=>'fa-pepper-hot', 'from'=>'#fff1f2','to'=>'#fecdd3','icon_bg'=>'#dc2626','glow'=>'rgba(220,38,38,0.15)'],
            'minuman' => ['icon'=>'fa-mug-hot', 'from'=>'#eff6ff','to'=>'#bfdbfe','icon_bg'=>'#2563eb','glow'=>'rgba(37,99,235,0.15)'],
            ];
            // Fallback default
            $catDefault = ['icon'=>'fa-store','from'=>'#fff7ed','to'=>'#fed7aa','icon_bg'=>'#f97316','glow'=>'rgba(249,115,22,0.15)'];
            ?>

            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
            $catKey = strtolower(trim($cat->name));
            $grad = $catByName[$catKey] ?? $catDefault;
            ?>
            <a href="<?php echo e(route('products.index', ['category_id' => $cat->id])); ?>"
                class="group relative flex flex-col items-center text-center p-6 sm:p-8 rounded-2xl border border-gray-100 overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                style="background: linear-gradient(145deg, <?php echo e($grad['from']); ?>, <?php echo e($grad['to']); ?>);">

                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"
                    style="background: radial-gradient(circle at center, <?php echo e($grad['glow']); ?>, transparent 70%);"></div>

                <div class="relative z-10 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl flex items-center justify-center mb-4 sm:mb-5 shadow-md transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3"
                    style="background-color: <?php echo e($grad['icon_bg']); ?>;">
                    <i class="fa-solid <?php echo e($grad['icon']); ?> text-white text-2xl sm:text-3xl"></i>
                </div>

                <div class="relative z-10">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base mb-1 group-hover:text-gray-900 transition-colors" style="font-family:'Poppins',sans-serif;">
                        <?php echo e($cat->name); ?>

                    </h3>
                    <p class="text-xs text-gray-400 line-clamp-2 leading-relaxed hidden sm:block"><?php echo e($cat->description); ?></p>
                </div>

                <div class="relative z-10 mt-4 w-7 h-7 rounded-full bg-white/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0 shadow-sm">
                    <i class="fa-solid fa-arrow-right text-xs" style="color: <?php echo e($grad['icon_bg']); ?>;"></i>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="text-center mt-10">
            <a href="<?php echo e(route('products.index')); ?>"
                class="inline-flex items-center gap-2 text-orange-600 font-semibold text-sm hover:text-orange-700 transition-colors group">
                Lihat Semua Produk
                <i class="fa-solid fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>

    </div>
</section>

<!-- Banner SPK -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 rounded-3xl overflow-hidden shadow-2xl relative">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-orange-500 rounded-full mix-blend-multiply filter blur-3xl"></div>
            </div>
            <div class="relative p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="md:w-2/3">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="bg-orange-600 text-white text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Inovasi Digital</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Bingung Pilih Oleh-oleh?</h2>
                    <p class="text-gray-300 text-lg leading-relaxed">
                        Coba sistem Rekomendasi Pintar kami. Cukup jawab 4 pertanyaan singkat mengenai selera, kesehatan (level gula/garam), dan porsi, sistem AI kami akan memilihkan oleh-oleh terbaik khusus untuk Anda.
                    </p>
                </div>
                <div class="md:w-1/3 flex justify-center md:justify-end">
                    <a href="<?php echo e(route('spk_buyer.index')); ?>" class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white transition-all duration-200 bg-orange-600 border border-transparent rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-600 hover:bg-orange-500 w-full sm:w-auto text-center">
                        Mulai Kuis Cepat
                        <i class="fa-solid fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Produk terlaris -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Terlaris Bulan Ini</h2>
                <p class="text-gray-500">Produk otentik yang paling sering dibeli oleh pelanggan kami.</p>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="hidden sm:flex text-orange-600 font-semibold hover:text-orange-700 items-center gap-1">
                Lihat Semua <i class="fa-solid fa-arrow-right text-sm"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <?php $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col h-full group">
                <div class="relative overflow-hidden aspect-square bg-gray-100">
                    <img src="<?php echo e($product->image ? Storage::url($product->image) : 'https://via.placeholder.com/300'); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded shadow-sm flex items-center gap-1">
                        <i class="fa-solid fa-fire text-yellow-300"></i> Laris
                    </div>
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="text-lg font-bold text-gray-900 mb-1 hover:text-orange-600 line-clamp-2"><?php echo e($product->name); ?></a>

                    <div class="flex items-center gap-1 mb-3">
                        <div class="text-yellow-400 text-xs">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700"><?php echo e(number_format($product->rating_avg, 1)); ?></span>
                        <span class="text-xs text-gray-400">(<?php echo e($product->rating_count); ?> ulasan)</span>
                    </div>

                    <div class="mt-auto pt-4 flex items-center justify-between">
                        <span class="text-xl font-extrabold text-orange-600">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                        <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === 'buyer'): ?>
                        <form action="<?php echo e(route('cart.store')); ?>" method="POST" class="m-0">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            <button type="submit" class="h-10 w-10 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center hover:bg-orange-600 hover:text-white transition-colors" title="Tambah ke Keranjang">
                                <i class="fa-solid fa-cart-shopping text-sm"></i>
                            </button>
                        </form>
                        <?php else: ?>
                        <div class="h-10 w-10 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center cursor-not-allowed" title="Pegawai tidak dapat membeli">
                            <i class="fa-solid fa-ban text-sm"></i>
                        </div>
                        <?php endif; ?>
                        <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="h-10 w-10 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center hover:bg-orange-600 hover:text-white transition-colors" title="Login untuk Tambah ke Keranjang">
                            <i class="fa-solid fa-cart-shopping text-sm"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-8 text-center sm:hidden">
            <a href="<?php echo e(route('products.index')); ?>" class="inline-block px-6 py-3 border-2 border-orange-600 text-orange-600 font-bold rounded-xl hover:bg-orange-600 hover:text-white transition-colors">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!-- Keunggulan toko -->
<section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6">
                <div class="w-16 h-16 mx-auto bg-green-100 text-green-600 rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-500">Semua produk lolos kurasi ketat untuk memastikan rasa otentik dan ketahanan.</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 mx-auto bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pengiriman Cepat & Aman</h3>
                <p class="text-gray-500">Dikemas dengan standar tinggi (vakum/bubble wrap) agar aman sampai tujuan.</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 mx-auto bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Dukungan UMKM</h3>
                <p class="text-gray-500">Setiap pembelian Anda langsung berkontribusi memajukan pengrajin lokal Sidoarjo.</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Pastikan hero selalu tepat 100vh minus tinggi navbar aktual
    function setHeroHeight() {
        const navbar = document.querySelector('nav');
        const hero = document.getElementById('hero-section');
        if (navbar && hero) {
            const navH = navbar.offsetHeight;
            hero.style.minHeight = (window.innerHeight - navH) + 'px';
        }
    }

    // Ukuran gambar circular responsif berdasarkan lebar layar
    function setHeroImageSize() {
        const wrap = document.getElementById('hero-img-wrap');
        if (!wrap) return;
        const img = wrap.querySelector('img');
        const w = window.innerWidth;
        let size;
        if (w < 480) size = 220; // HP kecil
        else if (w < 640) size = 250; // HP normal
        else if (w < 1024) size = 280; // Tablet / HP landscape
        else if (w < 1280) size = 320; // Laptop
        else size = 360; // Desktop besar

        wrap.style.width = size + 'px';
        wrap.style.height = size + 'px';
        if (img) {
            img.style.width = (size - 40) + 'px';
            img.style.height = (size - 40) + 'px';
        }
    }

    setHeroHeight();
    setHeroImageSize();
    window.addEventListener('resize', () => {
        setHeroHeight();
        setHeroImageSize();
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/welcome.blade.php ENDPATH**/ ?>