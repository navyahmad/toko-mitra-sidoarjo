<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Toko Mitra Sidoarjo - Oleh-oleh Khas Sidoarjo'); ?></title>

    <link rel="icon" href="<?php echo e(asset('images/logo.jpg')); ?>" type="image/jpeg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">

    <!-- Navigasi -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                <div class="flex-shrink-0 flex items-center gap-2 md:gap-3">
                    <img src="<?php echo e(asset('storage/default/logo.jpg')); ?>" alt="Logo" class="h-8 md:h-10 w-auto object-contain rounded-lg shadow-sm border border-gray-100">
                    <a href="<?php echo e(route('home')); ?>"
                        class="text-lg md:text-xl font-bold text-orange-600 tracking-tight leading-none">
                        <?php echo e($siteSettings->store_name ?? 'Toko Mitra Sidoarjo'); ?>

                    </a>
                </div>

                <div class="hidden md:flex items-center gap-1 lg:gap-2">
                    <a href="<?php echo e(route('home')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('home') ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                        Beranda
                    </a>
                    <a href="<?php echo e(route('about')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('about') ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                        Profil
                    </a>
                    <a href="<?php echo e(route('products.index')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('products.*') ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                        Produk
                    </a>
                    <a href="<?php echo e(route('spk_buyer.index')); ?>"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold mx-2 whitespace-nowrap <?php echo e(request()->routeIs('spk_buyer.*') ? 'bg-orange-600 text-white shadow-md shadow-orange-600/20' : 'bg-orange-50 text-orange-600 border border-orange-100 hover:bg-orange-100'); ?> transition-all">
                        <i class="fa-solid fa-wand-magic-sparkles text-[13px]"></i>
                        Rekomendasi
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'buyer'): ?>
                    <a href="<?php echo e(route('orders.track')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('orders.track') ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                        Lacak
                    </a>
                    <a href="<?php echo e(route('orders.history')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('orders.history') ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                        Pesanan
                    </a>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="hidden md:flex items-center gap-4">
                    <a href="<?php echo e(route('cart.index')); ?>" class="relative p-2 text-gray-600 hover:text-orange-600 transition-colors">
                        <i class="fa-solid fa-cart-shopping text-lg md:text-xl"></i>
                        <?php
                        $cartCount = count(session('cart', []));
                        ?>
                        <?php if($cartCount > 0): ?>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-orange-600 rounded-full min-w-[18px] h-[18px]">
                            <?php echo e($cartCount); ?>

                        </span>
                        <?php endif; ?>
                    </a>

                    <?php if(auth()->guard()->check()): ?>
                    <div class="relative" id="profileDropdownWrap">
                        <button onclick="toggleProfileDropdown()"
                            class="flex items-center gap-2 p-1.5 rounded-xl border border-gray-200 hover:border-orange-200 hover:bg-orange-50/50 transition-all focus:outline-none">
                            <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-700 flex items-center justify-center font-bold text-sm">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                            </div>
                            <span class="text-xs font-semibold text-gray-700 max-w-[100px] truncate"><?php echo e(auth()->user()->name); ?></span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform duration-300" id="profileChevron"></i>
                        </button>
                        <div id="profileDropdown"
                            class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-xl py-1 z-50 hidden animate-fadeIn">
                            <?php if(auth()->user()->role === 'owner'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <i class="fa-solid fa-chart-line w-4"></i> Dashboard Admin
                            </a>
                            <?php elseif(auth()->user()->role === 'driver'): ?>
                            <a href="<?php echo e(route('driver.dashboard')); ?>" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <i class="fa-solid fa-motorcycle w-4"></i> Dashboard Driver
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <i class="fa-solid fa-user w-4"></i> Profil Saya
                            </a>
                            <hr class="border-gray-100 my-1">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors text-left">
                                    <i class="fa-solid fa-power-off w-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center gap-2">
                        <a href="<?php echo e(route('login')); ?>" class="text-xs sm:text-sm font-bold text-gray-600 hover:text-orange-600 px-4 py-2 rounded-xl transition-colors">
                            Masuk
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="text-xs sm:text-sm font-bold bg-orange-600 text-white px-5 py-2.5 rounded-xl hover:bg-orange-700 shadow-md shadow-orange-600/20 transition-all">
                            Daftar
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="flex items-center gap-4 md:hidden">
                    <a href="<?php echo e(route('cart.index')); ?>" class="relative p-2 text-gray-600 hover:text-orange-600 transition-colors">
                        <i class="fa-solid fa-cart-shopping text-lg sm:text-xl"></i>
                        <?php if($cartCount > 0): ?>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[9px] font-bold leading-none text-white bg-orange-600 rounded-full min-w-[16px] h-[16px]">
                            <?php echo e($cartCount); ?>

                        </span>
                        <?php endif; ?>
                    </a>
                    <button onclick="toggleMobileMenu()" class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition-colors focus:outline-none">
                        <i class="fa-solid fa-bars text-lg sm:text-xl" id="hBars"></i>
                        <i class="fa-solid fa-xmark text-lg sm:text-xl" id="hClose" style="display: none;"></i>
                    </button>
                </div>

            </div>
        </div>

        <div id="mobileMenu" class="md:hidden max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-white border-b border-gray-100">
            <div class="px-4 pt-2 pb-6 space-y-1.5">
                <a href="<?php echo e(route('home')); ?>"
                    class="block px-4 py-2.5 rounded-xl text-sm font-semibold <?php echo e(request()->routeIs('home') ? 'text-orange-600 bg-orange-50 font-bold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                    Beranda
                </a>
                <a href="<?php echo e(route('about')); ?>"
                    class="block px-4 py-2.5 rounded-xl text-sm font-semibold <?php echo e(request()->routeIs('about') ? 'text-orange-600 bg-orange-50 font-bold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                    Profil
                </a>
                <a href="<?php echo e(route('products.index')); ?>"
                    class="block px-4 py-2.5 rounded-xl text-sm font-semibold <?php echo e(request()->routeIs('products.*') ? 'text-orange-600 bg-orange-50 font-bold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                    Produk
                </a>
                <div class="px-4 py-1">
                    <a href="<?php echo e(route('spk_buyer.index')); ?>"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold <?php echo e(request()->routeIs('spk_buyer.*') ? 'bg-orange-600 text-white shadow-md shadow-orange-600/10' : 'bg-orange-50 text-orange-600 border border-orange-100/50'); ?> transition-all">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        Rekomendasi
                    </a>
                </div>
                <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->role === 'buyer'): ?>
                <a href="<?php echo e(route('orders.track')); ?>"
                    class="block px-4 py-2.5 rounded-xl text-sm font-semibold <?php echo e(request()->routeIs('orders.track') ? 'text-orange-600 bg-orange-50 font-bold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                    Lacak
                </a>
                <a href="<?php echo e(route('orders.history')); ?>"
                    class="block px-4 py-2.5 rounded-xl text-sm font-semibold <?php echo e(request()->routeIs('orders.history') ? 'text-orange-600 bg-orange-50 font-bold' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50'); ?> transition-all">
                    Pesanan
                </a>
                <?php endif; ?>
                <?php endif; ?>

                <hr class="border-gray-100 my-3">

                <?php if(auth()->guard()->check()): ?>
                <div class="px-4 py-2 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center font-bold text-sm">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800 leading-none"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-xs text-gray-400 mt-1"><?php echo e(auth()->user()->email); ?></p>
                    </div>
                </div>
                <div class="pt-2 space-y-1">
                    <?php if(auth()->user()->role === 'owner'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                        <i class="fa-solid fa-chart-line w-4 text-center"></i> Dashboard Admin
                    </a>
                    <?php elseif(auth()->user()->role === 'driver'): ?>
                    <a href="<?php echo e(route('driver.dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                        <i class="fa-solid fa-motorcycle w-4 text-center"></i> Dashboard Driver
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                        <i class="fa-solid fa-user w-4 text-center"></i> Profil Saya
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50 transition-colors text-left">
                            <i class="fa-solid fa-power-off w-4 text-center"></i> Keluar dari Akun
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="<?php echo e(route('login')); ?>"
                        class="flex items-center justify-center px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl font-bold text-sm hover:bg-gray-50 transition-colors">
                        Masuk
                    </a>
                    <a href="<?php echo e(route('register')); ?>"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-50 text-orange-700 rounded-xl font-bold text-sm hover:bg-orange-100 transition-colors border border-orange-200">
                        Daftar Sekarang
                    </a>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </nav>

    <!-- Konten utama -->
    <main class="flex-grow">
        <?php if(session('success') || session('error') || session('info')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 absolute w-full z-40 left-1/2 -translate-x-1/2">
            <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl shadow-lg relative mb-4 flex items-center gap-3 animate-fadeIn">
                <i class="fa-solid fa-circle-check"></i>
                <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
            </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
            <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl shadow-lg relative mb-4 flex items-center gap-3 animate-fadeIn">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span class="text-sm font-medium"><?php echo e(session('error')); ?></span>
            </div>
            <?php endif; ?>

            <?php if(session('info')): ?>
            <div class="bg-blue-100 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl shadow-lg relative mb-4 flex items-center gap-3 animate-fadeIn">
                <i class="fa-solid fa-circle-info"></i>
                <span class="text-sm font-medium"><?php echo e(session('info')); ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-14 pb-8 <?php echo e(!request()->routeIs('home') ? 'mt-12' : ''); ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 mb-10">
                <div class="col-span-1 sm:col-span-2">
                    <div class="flex items-center gap-2 md:gap-3 mb-4">
                        <img src="<?php echo e(asset('storage/default/logo.jpg')); ?>" alt="Logo Footer" class="h-10 md:h-12 w-auto object-contain rounded-xl border border-gray-800 bg-white p-1">
                        <span class="text-2xl font-bold text-white tracking-tight"><?php echo e($siteSettings->store_name ?? 'Toko Mitra Sidoarjo'); ?></span>
                    </div>
                    <p class="text-gray-400 leading-relaxed max-w-sm mb-6 text-sm"><?php echo e($siteSettings->store_description ?? 'Mendukung Transformasi Digital UMKM Sidoarjo.'); ?></p>
                    <div class="flex gap-3">
                        <a href="https://shopee.co.id/tokomitrasidoarjo" target="_blank" class="h-9 w-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#EE4D2D] transition-colors text-sm" title="Shopee">
                            <svg viewBox="0 0 24 24" fill="currentColor" class="w-[18px] h-[18px]"><path d="M15.9414 17.9633c.229-1.879-.981-3.077-4.1758-4.0969-1.548-.528-2.277-1.22-2.26-2.1719.065-1.056 1.048-1.825 2.352-1.85a5.2898 5.2898 0 0 1 2.8838.89c.116.072.197.06.263-.039.09-.145.315-.494.39-.62.051-.081.061-.187-.068-.281-.185-.1369-.704-.4149-.983-.5319a6.4697 6.4697 0 0 0-2.5118-.514c-1.909.008-3.4129 1.215-3.5389 2.826-.082 1.1629.494 2.1078 1.73 2.8278.262.152 1.6799.716 2.2438.892 1.774.552 2.695 1.5419 2.478 2.6969-.197 1.047-1.299 1.7239-2.818 1.7439-1.2039-.046-2.2878-.537-3.1278-1.19l-.141-.11c-.104-.08-.218-.075-.287.03-.05.077-.376.547-.458.67-.077.108-.035.168.045.234.35.293.817.613 1.134.775a6.7097 6.7097 0 0 0 2.8289.727 4.9048 4.9048 0 0 0 2.0759-.354c1.095-.465 1.8029-1.394 1.9449-2.554zM11.9986 1.4009c-2.068 0-3.7539 1.95-3.8329 4.3899h7.6657c-.08-2.44-1.765-4.3899-3.8328-4.3899zm7.8516 22.5981-.08.001-15.7843-.002c-1.074-.04-1.863-.91-1.971-1.991l-.01-.195L1.298 6.2858a.459.459 0 0 1 .45-.494h4.9748C6.8448 2.568 9.1607 0 11.9996 0c2.8388 0 5.1537 2.5689 5.2757 5.7898h4.9678a.459.459 0 0 1 .458.483l-.773 15.5883-.007.131c-.094 1.094-.979 1.9769-2.0709 2.0059z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/alendra_kreasindo/" target="_blank" class="h-9 w-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#E1306C] transition-colors text-sm" title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/<?php echo e($siteSettings->store_phone ?? ''); ?>" target="_blank" class="h-9 w-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#25D366] transition-colors text-sm" title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white border-b border-gray-800 pb-2">Menu Cepat</h3>
                    <ul class="space-y-2.5">
                        <li><a href="<?php echo e(route('home')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Beranda</a></li>
                        <li><a href="<?php echo e(route('about')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Profil</a></li>
                        <li><a href="<?php echo e(route('products.index')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Produk</a></li>
                        <li><a href="<?php echo e(route('spk_buyer.index')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Rekomendasi</a></li>
                        <li><a href="<?php echo e(route('orders.track')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Lacak Pesanan</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white border-b border-gray-800 pb-2">Hubungi Kami</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-gray-400 text-sm"><i class="fa-solid fa-location-dot mt-0.5 text-orange-500 flex-shrink-0"></i><span><?php echo e($siteSettings->store_address ?? 'Sidoarjo, Jawa Timur'); ?></span></li>
                        <li class="flex items-center gap-3 text-gray-400 text-sm"><i class="fa-solid fa-phone text-orange-500 flex-shrink-0"></i><span><?php echo e($siteSettings->store_phone ?? '-'); ?></span></li>
                        <li class="flex items-center gap-3 text-gray-400 text-sm"><i class="fa-solid fa-envelope text-orange-500 flex-shrink-0"></i><span><?php echo e($siteSettings->store_email ?? '-'); ?></span></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p class="text-gray-500 text-xs">&copy; <?php echo e(date('Y')); ?> Toko Mitra Sidoarjo. Seluruh hak cipta dilindungi.</p>
                <p class="text-gray-500 text-xs flex items-center gap-1">Dibuat dengan <i class="fa-solid fa-heart text-red-500 text-[10px]"></i> untuk UMKM Sidoarjo.</p>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenu = document.getElementById('mobileMenu');
        const hBars = document.getElementById('hBars');
        const hClose = document.getElementById('hClose');
        let mobileOpen = false;

        function toggleMobileMenu() {
            mobileOpen ? closeMobileMenu() : openMobileMenu();
        }

        function openMobileMenu() {
            mobileOpen = true;
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
            hBars.style.display = 'none';
            hClose.style.display = 'inline-block';
        }

        function closeMobileMenu() {
            mobileOpen = false;
            mobileMenu.style.maxHeight = '0';
            hBars.style.display = 'inline-block';
            hClose.style.display = 'none';
        }

        const profileDropdown = document.getElementById('profileDropdown');
        const profileChevron = document.getElementById('profileChevron');
        let dropOpen = false;

        function toggleProfileDropdown() {
            dropOpen ? closeProfileDropdown() : openProfileDropdown();
        }

        function openProfileDropdown() {
            dropOpen = true;
            if (profileDropdown) profileDropdown.classList.remove('hidden');
            if (profileChevron) profileChevron.style.transform = 'rotate(180deg)';
        }

        function closeProfileDropdown() {
            dropOpen = false;
            if (profileDropdown) profileDropdown.classList.add('hidden');
            if (profileChevron) profileChevron.style.transform = '';
        }

        document.addEventListener('click', (e) => {
            const wrap = document.getElementById('profileDropdownWrap');
            if (wrap && !wrap.contains(e.target) && dropOpen) closeProfileDropdown();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && mobileOpen) closeMobileMenu();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (mobileOpen) closeMobileMenu();
                if (dropOpen) closeProfileDropdown();
            }
        });
    </script>

    <?php echo $__env->make('components.chatbot', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 600,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60,
        });
    </script>
</body>

</html><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/layouts/app.blade.php ENDPATH**/ ?>