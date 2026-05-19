<?php $__env->startSection('title', 'Hasil Rekomendasi Cerdas'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .bg-slate-900 {
        background-color: #0f172a !important;
    }

    .bg-slate-800\/80 {
        background-color: rgba(30, 41, 59, 0.8) !important;
    }

    .bg-slate-800 {
        background-color: #1e293b !important;
    }

    .bg-slate-700 {
        background-color: #334155 !important;
    }

    .bg-slate-700\/50 {
        background-color: rgba(51, 65, 85, 0.5) !important;
    }

    .bg-slate-600\/50 {
        background-color: rgba(71, 85, 105, 0.5) !important;
    }

    .border-slate-700 {
        border-color: #334155 !important;
    }

    .border-slate-700\/80 {
        border-color: rgba(51, 65, 85, 0.8) !important;
    }

    .border-slate-600 {
        border-color: #475569 !important;
    }

    .text-slate-900 {
        color: #0f172a !important;
    }

    .text-slate-600 {
        color: #475569 !important;
    }

    .text-slate-500 {
        color: #64748b !important;
    }

    .text-slate-400 {
        color: #94a3b8 !important;
    }

    .text-slate-300 {
        color: #cbd5e1 !important;
    }

    .hover\:border-slate-500:hover {
        border-color: #64748b !important;
    }

    .hover\:text-slate-300:hover {
        color: #cbd5e1 !important;
    }

    .hover\:bg-slate-600:hover {
        background-color: #475569 !important;
    }
</style>

<div class="bg-slate-900 min-h-screen py-10 md:py-16 relative overflow-hidden font-sans">

    <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[35%] h-[35%] bg-orange-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[35%] h-[35%] bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-15 animate-pulse" style="animation-delay:2s"></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Judul hasil -->
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-orange-500/30 bg-orange-500/10 px-3 py-1.5 text-[10px] font-black text-orange-400 tracking-widest uppercase mb-4">
                <i class="fa-solid fa-wand-magic-sparkles"></i> ASISTEN BELANJA PINTAR SELESAI
            </span>
            <h1 class="text-3xl md:text-5xl font-black text-white mb-4 tracking-tight">Hasil Rekomendasi Anda</h1>
            <p class="text-slate-400 text-sm md:text-base max-w-xl mx-auto">
                Dikurasi dari <strong class="text-white"><?php echo e($metadata['total_products_evaluated']); ?> produk</strong> oleh <strong class="text-orange-400">Asisten Belanja Pintar</strong>
            </p>
        </div>

        <?php if(empty($results)): ?>
        <div class="text-center py-16 bg-slate-800 border border-slate-700 backdrop-blur-xl max-w-2xl mx-auto">
            <i class="fa-solid fa-box-open text-5xl text-slate-500 mb-4 block"></i>
            <p class="text-slate-400 mb-6">Tidak ada produk yang cocok dengan preferensi Anda saat ini.</p>
            <a href="<?php echo e(route('spk_buyer.index')); ?>" class="inline-block bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-lg shadow-orange-600/20">
                Ulangi Pencarian
            </a>
        </div>
        <?php else: ?>

        <!-- Ringkasan preferensi -->
        <div class="flex justify-center mb-12">
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-full py-3 px-6 inline-flex flex-wrap items-center justify-center gap-2 text-xs sm:text-sm shadow-xl">
                <span class="text-slate-400">Porsi:</span>
                <strong class="text-orange-400 font-bold">
                    <?php echo e(['1'=>'Sendiri (1 org)','3'=>'Berdua/Bertiga','5'=>'Keluarga (4+ org)'][$metadata['input']['portion']] ?? '-'); ?>

                </strong>
                <span class="text-slate-600 mx-1 sm:mx-2">•</span>

                <span class="text-slate-400">Rasa:</span>
                <strong class="text-orange-400 font-bold">
                    <?php echo e(['1'=>'Ringan/Manis','3'=>'Sedang/Gurih','5'=>'Sangat Kuat/Pedas'][$metadata['input']['taste']] ?? '-'); ?>

                </strong>
                <span class="text-slate-600 mx-1 sm:mx-2">•</span>

                <span class="text-slate-400">Kesehatan:</span>
                <strong class="text-orange-400 font-bold">
                    <?php echo e(['none'=>'Tidak Ada','low_sugar'=>'Rendah Gula','low_salt'=>'Rendah Garam'][$metadata['input']['health']] ?? '-'); ?>

                </strong>
            </div>
        </div>

        <!-- Rekomendasi teratas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <?php $__currentLoopData = array_slice($results, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isTop = $item['rank'] === 1; ?>
            <div class="relative bg-white/5 border <?php echo e($isTop ? 'border-orange-500/60 shadow-[0_0_30px_rgba(249,115,22,0.2)]' : 'border-white/10'); ?> rounded-3xl overflow-hidden group hover:border-orange-500/40 transition-all duration-300">

                <?php if($isTop): ?>
                <div class="absolute top-0 left-0 right-0 bg-gradient-to-r from-orange-600 to-red-500 text-white text-xs font-bold text-center py-1.5 tracking-wider">
                    <i class="fa-solid fa-crown mr-1"></i> PALING COCOK UNTUK ANDA
                </div>
                <?php endif; ?>

                <div class="pt-<?php echo e($isTop ? '10' : '6'); ?> px-6 pb-6">
                    <div class="w-full h-40 rounded-2xl overflow-hidden bg-gray-800 mb-5">
                        <img src="<?php echo e($item['product']->image ? (str_starts_with($item['product']->image, 'http') ? $item['product']->image : Storage::url($item['product']->image)) : 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=400'); ?>"
                            alt="<?php echo e(e($item['product']->name)); ?>"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>

                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold <?php echo e($isTop ? 'text-orange-400' : 'text-gray-500'); ?> uppercase tracking-wider">
                            #<?php echo e($item['rank']); ?> <?php echo e($item['product']->category->name ?? ''); ?>

                        </span>
                        <span class="text-xs font-mono <?php echo e($isTop ? 'text-orange-400 bg-orange-900/40' : 'text-gray-400 bg-white/5'); ?> px-2 py-1 rounded-full border border-white/10">
                            V = <?php echo e($item['score']); ?>

                        </span>
                    </div>

                    <h3 class="text-base font-bold text-white mb-2 leading-tight"><?php echo e($item['product']->name); ?></h3>

                    <div class="mb-4">
                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                            <span>Skor Kecocokan</span>
                            <span class="font-bold <?php echo e($isTop ? 'text-orange-400' : 'text-gray-300'); ?>"><?php echo e($item['score_pct']); ?>%</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2">
                            <div class="h-2 rounded-full <?php echo e($isTop ? 'bg-gradient-to-r from-orange-500 to-red-500' : 'bg-white/30'); ?> transition-all duration-1000"
                                style="width: <?php echo e($item['score_pct']); ?>%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mb-5 text-[10px]">
                        <?php
                        $criteriaLabels = [
                        'serving_size' => ['icon'=>'fa-users','label'=>'Porsi'],
                        'taste_level' => ['icon'=>'fa-pepper-hot','label'=>'Rasa'],
                        'sugar_level' => ['icon'=>'fa-cubes-stacked','label'=>'Gula'],
                        'salt_level' => ['icon'=>'fa-spoon','label'=>'Garam'],
                        ];
                        ?>
                        <?php $__currentLoopData = $criteriaLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white/5 rounded-lg px-2 py-1.5 flex items-center gap-1.5">
                            <i class="fa-solid <?php echo e($meta['icon']); ?> text-gray-500 text-[9px]"></i>
                            <span class="text-gray-400"><?php echo e($meta['label']); ?>:</span>
                            <span class="font-bold text-white ml-auto"><?php echo e($item['row_values'][$key]); ?>/5</span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-orange-400 font-black text-lg">Rp<?php echo e(number_format($item['product']->price, 0, ',', '.')); ?></span>
                        <a href="<?php echo e(route('products.show', $item['product']->id)); ?>"
                            class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Transparansi matriks -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden mb-8">
            <button onclick="toggleMatrix()" class="w-full flex items-center justify-between p-5 text-left hover:bg-white/5 transition-colors">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-table text-blue-400"></i> Transparansi Analisis Preferensi Cerdas
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Klik untuk melihat matriks keputusan & pembobotan ilmiah (Top 5)</p>
                </div>
                <i id="matrixChevron" class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>

            <div id="matrixContent" class="hidden px-5 pb-6">

                <div class="mb-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Bobot Nilai Kriteria (W)</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <?php $__currentLoopData = $metadata['weights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion => $weight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white/5 rounded-xl p-3 text-center border border-white/5">
                            <p class="text-[10px] text-gray-400 mb-1"><?php echo e(str_replace('_',' ', ucfirst($criterion))); ?></p>
                            <p class="text-lg font-black text-blue-400"><?php echo e($weight); ?></p>
                            <p class="text-[10px] text-gray-500"><?php echo e($weight * 100); ?>%</p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="mb-6 overflow-x-auto">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Matriks Evaluasi Kriteria (X)</h3>
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="text-left py-2 pr-4 text-gray-500 font-bold">Produk (Alternatif)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Porsi (C1)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Rasa (C2)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Gula (C3)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Garam (C4)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-white/5 hover:bg-white/5">
                                <td class="py-2 pr-4 text-white font-medium truncate max-w-[160px]">
                                    A<?php echo e($item['rank']); ?>. <?php echo e($item['product']->name); ?>

                                </td>
                                <?php $__currentLoopData = $metadata['criteria']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center py-2 px-3 text-orange-300 font-mono"><?php echo e($item['row_values'][$c]); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="mb-6 overflow-x-auto">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">
                        Matriks Pencocokan Normal (R) — r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)
                    </h3>
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="text-left py-2 pr-4 text-gray-500 font-bold">Alternatif</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C1</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C2</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C3</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C4</th>
                                <th class="text-center py-2 px-3 text-green-400 font-bold">Indeks Match (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-white/5 hover:bg-white/5">
                                <td class="py-2 pr-4 text-white font-medium truncate max-w-[140px]">
                                    A<?php echo e($item['rank']); ?>.
                                </td>
                                <?php $__currentLoopData = $metadata['criteria']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center py-2 px-3 text-blue-300 font-mono"><?php echo e($item['row_norm'][$c]); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center py-2 px-3 font-black font-mono text-green-400"><?php echo e($item['score']); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="bg-gray-900/50 border border-white/10 rounded-xl p-4 text-xs font-mono text-gray-400">
                    <p class="text-gray-300 font-bold mb-2">Formula Pencocokan Preferensi:</p>
                    <p>V<sub>i</sub> = Σ (W<sub>j</sub> × r<sub>ij</sub>)</p>
                    <p class="mt-1">= (0.35 × r_C1) + (0.30 × r_C2) + (0.20 × r_C3) + (0.15 × r_C4)</p>
                </div>
            </div>
        </div>

        <!-- Aksi lanjutan -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo e(route('spk_buyer.index')); ?>"
                class="bg-white/10 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-white/20 transition-colors flex items-center justify-center gap-2 border border-white/10">
                <i class="fa-solid fa-rotate-left"></i> Ubah Preferensi
            </a>
            <a href="<?php echo e(route('products.index')); ?>"
                class="bg-orange-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-orange-700 transition-colors flex items-center justify-center gap-2 shadow-lg shadow-orange-600/30">
                <i class="fa-solid fa-store"></i> Lihat Semua Produk
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
    function toggleMatrix() {
        const content = document.getElementById('matrixContent');
        const chevron = document.getElementById('matrixChevron');
        const isHidden = content.classList.contains('hidden');
        content.classList.toggle('hidden', !isHidden);
        chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/spk/buyer/result.blade.php ENDPATH**/ ?>