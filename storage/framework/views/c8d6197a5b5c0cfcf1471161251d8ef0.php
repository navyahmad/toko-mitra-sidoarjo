<?php $__env->startSection('title', 'Profil Saya'); ?>
<?php $__env->startSection('header', 'Edit Profil'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $kecamatanSidoarjo = [
        'Sidoarjo','Buduran','Candi','Porong','Krembung',
        'Tulangan','Tanggulangin','Jabon','Krian','Balong Bendo',
        'Wonoayu','Tarik','Prambon','Taman','Waru',
        'Gedangan','Sedati','Sukodono',
    ];
?>
<div class="<?php echo e(auth()->user()->role === 'buyer' ? 'bg-gray-50 py-10' : ''); ?>">
    <div class="<?php echo e(auth()->user()->role === 'buyer' ? 'max-w-4xl mx-auto px-4 sm:px-6 lg:px-8' : 'max-w-7xl'); ?>">

        <?php if(auth()->user()->role === 'buyer'): ?>
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-gray-900">Profil Saya</h1>
                <p class="text-gray-500 mt-2">Kelola informasi akun dan alamat pengiriman Anda.</p>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3 animate-fadeIn">
                <i class="fa-solid fa-circle-check text-green-500"></i>
                <span class="text-sm font-bold"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 animate-fadeIn">
                <ul class="list-disc pl-5 space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('profile.update')); ?>" method="POST" class="space-y-8">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <!-- Data Akun & Alamat -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-50 bg-gray-50/50">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center text-xl shadow-sm">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight">Data Akun & Alamat</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-0.5">Informasi Profil dan Pengiriman</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Email</label>
                            <input type="email" value="<?php echo e($user->email); ?>" disabled
                                class="w-full px-5 py-4 bg-gray-100 border border-gray-100 rounded-2xl text-sm text-gray-500 cursor-not-allowed outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nomor Telepon</label>
                            <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>"
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none"
                                placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-8">
                        <h3 class="text-base font-bold text-gray-900 mb-6">Alamat (Kab. Sidoarjo)</h3>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Jalan / Detail Alamat</label>
                                <textarea name="address_street" rows="3"
                                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none resize-none"
                                    placeholder="Jl., RT/RW, nomor rumah"><?php echo e(old('address_street', $user->address_street)); ?></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Desa / Kelurahan</label>
                                    <input type="text" name="address_village" value="<?php echo e(old('address_village', $user->address_village)); ?>"
                                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kecamatan</label>
                                    <select name="address_district"
                                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none appearance-none">
                                        <option value="">— Pilih kecamatan —</option>
                                        <?php $__currentLoopData = $kecamatanSidoarjo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($kec); ?>" <?php echo e(old('address_district', $user->address_district) === $kec ? 'selected' : ''); ?>>
                                                Kec. <?php echo e($kec); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kota / Kabupaten</label>
                                    <input type="text" value="Kabupaten Sidoarjo" disabled
                                        class="w-full px-5 py-4 bg-gray-100 border border-gray-100 rounded-2xl text-sm text-gray-500 cursor-not-allowed outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Provinsi</label>
                                    <input type="text" value="Jawa Timur" disabled
                                        class="w-full px-5 py-4 bg-gray-100 border border-gray-100 rounded-2xl text-sm text-gray-500 cursor-not-allowed outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kode Pos</label>
                                    <input type="text" name="address_postal_code" maxlength="6" value="<?php echo e(old('address_postal_code', $user->address_postal_code)); ?>"
                                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none"
                                        placeholder="612xx">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ubah Password -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-50 bg-gray-50/50">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-xl shadow-sm">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight">Ubah Password</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-0.5">Keamanan Akun (Opsional)</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password" autocomplete="current-password"
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Password Baru</label>
                            <input type="password" name="new_password" autocomplete="new-password"
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" autocomplete="new-password"
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-2 pb-12 flex justify-end">
                <button type="submit" class="w-full sm:w-auto bg-orange-600 text-white font-black text-sm px-10 py-4 rounded-2xl hover:bg-orange-700 shadow-xl shadow-orange-600/30 transition-all flex items-center justify-center gap-3">
                    <i class="fa-solid fa-floppy-disk"></i> SIMPAN PERUBAHAN
                </button>
            </div>
        </form>

    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(auth()->user()->role === 'owner' ? 'layouts.admin' : (auth()->user()->role === 'driver' ? 'layouts.driver' : 'layouts.app'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/profile/edit.blade.php ENDPATH**/ ?>