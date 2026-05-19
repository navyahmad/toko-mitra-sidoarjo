<?php $__env->startSection('title', 'Tambah Kategori Baru'); ?>
<?php $__env->startSection('header', 'Tambah Kategori'); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full">
    
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-orange-600 transition-colors mb-6 group">
        <i class="fa-solid fa-arrow-left transition-transform group-hover:-translate-x-1"></i>
        Kembali ke Daftar
    </a>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
        <p class="font-bold text-sm mb-2"><i class="fa-solid fa-circle-exclamation mr-1"></i> Mohon perbaiki kesalahan berikut:</p>
        <ul class="list-disc pl-5 text-sm space-y-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($error); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.categories.store')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-tags text-orange-500"></i> Informasi Dasar Kategori
            </h2>
            <div class="space-y-5">
                
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" required maxlength="100" autofocus
                        placeholder="Masukkan nama kategori (misal: Kerupuk & Camilan)"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50 focus:bg-white transition-all outline-none <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-500 font-semibold mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="4" maxlength="1000"
                        placeholder="Berikan penjelasan singkat mengenai kategori ini..."
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50 focus:bg-white transition-all outline-none resize-none <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('description')); ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">Maksimal 1000 karakter.</p>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-500 font-semibold mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-md shadow-orange-600/20 flex items-center justify-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Kategori
            </button>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="text-gray-500 hover:text-gray-700 font-medium text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/admin/categories/create.blade.php ENDPATH**/ ?>