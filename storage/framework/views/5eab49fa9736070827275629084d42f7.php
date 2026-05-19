<?php $__env->startSection('title', 'Daftar Akun Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="h-full flex flex-col md:flex-row bg-white overflow-hidden">

    
    <div class="hidden md:flex md:w-1/2 relative bg-gray-900 overflow-hidden h-full" data-aos="fade-right">
        
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent z-10"></div>

        
        <img src="<?php echo e(asset('storage/default/gambar1.jpeg')); ?>"
            alt="Oleh-oleh Khas Sidoarjo" class="absolute inset-0 w-full h-full object-cover">

        
        <div class="absolute bottom-0 left-0 right-0 p-12 z-20">
            <h2 class="text-3xl font-bold text-white mb-4">Kado Terbaik Dari Sidoarjo</h2>
            <p class="text-gray-300 text-lg leading-relaxed mb-6">Jadilah bagian dari perjalanan kami melestarikan khas oleh-oleh sidoarjo dan memajukan perekonomian lokal melalui transaksi digital.</p>

            
            <div class="flex gap-4">
                <div class="flex items-center gap-2 text-white text-sm bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm border border-white/20">
                    <i class="fa-solid fa-check-circle text-green-400"></i> Terverifikasi
                </div>
                <div class="flex items-center gap-2 text-white text-sm bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm border border-white/20">
                    <i class="fa-solid fa-shield-halved text-blue-400"></i> Aman & Nyaman
                </div>
            </div>
        </div>
    </div>

    
    <div class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-8 lg:p-12 bg-white overflow-hidden h-full" data-aos="fade-left">
        <div class="w-full max-w-md" data-aos="fade-up" data-aos-delay="150">
            
            <div class="mb-6 text-center md:text-left">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Mulai Petualangan Rasa!</h1>
                <p class="text-gray-500">Buat akun untuk melacak pesanan dan mendapatkan rekomendasi oleh-oleh personal dari AI kami.</p>
            </div>

            
            <?php if($errors->any()): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 flex items-start gap-3 border border-red-100">
                <i class="fa-solid fa-circle-exclamation mt-1"></i>
                <ul class="text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            
            <form method="POST" action="<?php echo e(route('register.process')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>

                
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" required autofocus
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="Nama Lengkap Anda">
                    </div>
                </div>

                
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="nama@email.com">
                    </div>
                </div>

                
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor WhatsApp</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <input type="text" name="phone" id="phone" value="<?php echo e(old('phone')); ?>" required
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="081234567890">
                    </div>
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="block w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="Min. 8 Karakter">
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Ulangi Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-check-double text-xs"></i>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="block w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="Ulangi Sandi">
                        </div>
                    </div>
                </div>

                
                <div class="flex items-start mt-2">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded cursor-pointer transition-colors">
                    </div>
                    <div class="ml-2 text-sm">
                        <label for="terms" class="font-medium text-gray-600 cursor-pointer">
                            Saya setuju dengan <a href="#" class="text-orange-600 hover:underline">Syarat & Ketentuan</a> serta <a href="#" class="text-orange-600 hover:underline">Kebijakan Privasi</a> Sidoarjo Heritage.
                        </label>
                    </div>
                </div>

                
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all transform active:scale-[0.98] mt-4">
                    Buat Akun Sekarang
                </button>
            </form>

            
            <p class="mt-6 text-center text-sm text-gray-600">
                Sudah memiliki akun?
                <a href="<?php echo e(route('login')); ?>" class="font-bold text-orange-600 hover:text-orange-700 transition-colors">Masuk di sini</a>
            </p>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/auth/register.blade.php ENDPATH**/ ?>