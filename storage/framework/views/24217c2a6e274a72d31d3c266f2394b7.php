<?php $__env->startSection('title', 'Rekomendasi Pintar'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Force Slate colors since Tailwind compiler might be off */
    .bg-slate-900 {
        background-color: #0f172a !important;
    }

    .bg-slate-800\/80 {
        background-color: rgba(30, 41, 59, 0.8) !important;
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

    .border-slate-600 {
        border-color: #475569 !important;
    }

    .text-slate-900 {
        color: #0f172a !important;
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

    .peer:checked~.peer-checked\:border-orange-500 {
        border-color: #f97316 !important;
    }

    .peer:checked~.peer-checked\:bg-orange-500\/10 {
        background-color: rgba(249, 115, 22, 0.1) !important;
    }

    .peer:checked~div .peer-checked\:text-orange-500 {
        color: #f97316 !important;
    }

    .peer:checked~div .peer-checked\:bg-orange-500\/20 {
        background-color: rgba(249, 115, 22, 0.2) !important;
    }
</style>

<div class="relative min-h-screen bg-slate-900 py-12 md:py-20 overflow-hidden font-sans">
    <!-- Background glow effects -->
    <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[35%] h-[35%] bg-orange-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[35%] h-[35%] bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-15 animate-pulse" style="animation-delay:2s"></div>
    </div>

    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 z-10">

        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 rounded-full border border-orange-500/30 bg-orange-500/10 px-3 py-1.5 text-[10px] font-black text-orange-400 tracking-widest uppercase mb-6">
                <i class="fa-solid fa-microchip"></i>
                Toko Mitra Sidoarjo
            </div>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight text-white mb-4">
                Rekomendasi Pintar
            </h1>
            <p class="text-sm md:text-base text-slate-400 max-w-xl mx-auto leading-relaxed">
                Jawab 3 pertanyaan singkat ini, dan biarkan algoritma kami mencarikan oleh-oleh yang 100% cocok untuk Anda.
            </p>
        </div>

        <?php if(session('error')): ?>
        <div class="mb-6 rounded-2xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-100 text-center">
            <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>

        <!-- Card Form Multi-step -->
        <div class="bg-slate-800/80 backdrop-blur-xl border border-slate-700 rounded-3xl p-6 md:p-10 shadow-2xl">

            <!-- Progress Bar -->
            <div class="mb-10">
                <div class="flex justify-between text-[10px] font-black tracking-widest uppercase mb-3">
                    <span id="label-step-1" class="text-orange-500 transition-colors">LANGKAH 1</span>
                    <span id="label-step-2" class="text-slate-500 transition-colors">LANGKAH 2</span>
                    <span id="label-step-3" class="text-slate-500 transition-colors">LANGKAH 3</span>
                </div>
                <div class="h-1.5 w-full bg-slate-700 rounded-full overflow-hidden">
                    <div id="progress-bar" class="h-full bg-orange-500 transition-all duration-500 ease-out" style="width: 33.33%;"></div>
                </div>
            </div>

            <form action="<?php echo e(route('spk_buyer.calculate')); ?>" method="POST" id="spkForm">
                <?php echo csrf_field(); ?>

                <!-- STEP 1: PORSI -->
                <div id="step-1" class="step-container animate-fadeIn">
                    <h2 class="text-xl md:text-2xl font-bold text-white text-center mb-8">Berapa porsi yang Anda butuhkan?</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Option 1 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="portion" value="1" class="peer sr-only" required <?php echo e(old('portion') == '1' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto rounded-full bg-slate-600/50 flex items-center justify-center mb-4 peer-checked:bg-orange-500/20 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-user text-slate-300 peer-checked:text-orange-500 group-hover:text-white transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Sendiri</div>
                                <div class="text-[11px] text-slate-400">Camilan personal</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>

                        <!-- Option 2 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="portion" value="3" class="peer sr-only" <?php echo e(old('portion') == '3' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto rounded-full bg-slate-600/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-user-group text-slate-300 peer-checked:text-orange-500 group-hover:text-white transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Berdua / Bertiga</div>
                                <div class="text-[11px] text-slate-400">Porsi sedang</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>

                        <!-- Option 3 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="portion" value="5" class="peer sr-only" <?php echo e(old('portion') == '5' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto rounded-full bg-slate-600/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-users text-slate-300 peer-checked:text-orange-500 group-hover:text-white transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Keluarga</div>
                                <div class="text-[11px] text-slate-400">Porsi besar (4+ orang)</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>
                    </div>

                    <div class="mt-10 flex flex-col sm:flex-row justify-end">
                        <button type="button" onclick="nextStep(2)" class="bg-white text-slate-900 font-bold py-3.5 px-8 rounded-xl hover:bg-gray-100 transition-colors flex items-center justify-center gap-2 shadow-lg w-full sm:w-auto">
                            Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: RASA -->
                <div id="step-2" class="step-container hidden animate-fadeIn">
                    <h2 class="text-xl md:text-2xl font-bold text-white text-center mb-8">Seberapa kuat rasa/kepedasan yang disukai?</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Option 1 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="taste" value="1" class="peer sr-only" required <?php echo e(old('taste') == '1' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-leaf text-2xl text-slate-400 peer-checked:text-orange-500 group-hover:text-slate-300 transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Ringan / Manis</div>
                                <div class="text-[11px] text-slate-400">Tidak pedas sama sekali</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>

                        <!-- Option 2 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="taste" value="3" class="peer sr-only" <?php echo e(old('taste') == '3' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-pepper-hot text-2xl text-slate-400 peer-checked:text-orange-500 group-hover:text-slate-300 transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Sedang / Gurih</div>
                                <div class="text-[11px] text-slate-400">Ada sedikit sensasi pedas</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>

                        <!-- Option 3 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="taste" value="5" class="peer sr-only" <?php echo e(old('taste') == '5' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-fire text-2xl text-slate-400 peer-checked:text-orange-500 group-hover:text-slate-300 transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Sangat Kuat / Pedas</div>
                                <div class="text-[11px] text-slate-400">Pecinta rasa ekstrim</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>
                    </div>

                    <div class="mt-10 flex flex-col-reverse sm:flex-row justify-between items-stretch sm:items-center gap-4">
                        <button type="button" onclick="prevStep(1)" class="text-slate-300 font-bold py-3 px-6 rounded-xl bg-slate-700 hover:bg-slate-600 transition-colors flex items-center justify-center gap-2 w-full sm:w-auto">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </button>
                        <button type="button" onclick="nextStep(3)" class="bg-white text-slate-900 font-bold py-3.5 px-8 rounded-xl hover:bg-gray-100 transition-colors flex items-center justify-center gap-2 shadow-lg w-full sm:w-auto">
                            Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: KESEHATAN -->
                <div id="step-3" class="step-container hidden animate-fadeIn">
                    <h2 class="text-xl md:text-2xl font-bold text-white text-center mb-8">Apakah ada preferensi kesehatan?</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                        <!-- Option 1 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="health" value="none" class="peer sr-only" required <?php echo e(old('health') == 'none' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-face-smile text-2xl text-slate-400 peer-checked:text-orange-500 group-hover:text-slate-300 transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Tidak Ada</div>
                                <div class="text-[11px] text-slate-400">Bebas makan apa saja</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>

                        <!-- Option 2 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="health" value="low_sugar" class="peer sr-only" <?php echo e(old('health') == 'low_sugar' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-cubes-stacked text-2xl text-slate-400 peer-checked:text-orange-500 group-hover:text-slate-300 transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Rendah Gula</div>
                                <div class="text-[11px] text-slate-400">Hindari manisan berlebih</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>

                        <!-- Option 3 -->
                        <label class="cursor-pointer group relative">
                            <input type="radio" name="health" value="low_salt" class="peer sr-only" <?php echo e(old('health') == 'low_salt' ? 'checked' : ''); ?>>
                            <div class="h-full rounded-2xl border border-slate-600 bg-slate-700/50 p-6 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 hover:border-slate-500">
                                <div class="w-12 h-12 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-spoon text-2xl text-slate-400 peer-checked:text-orange-500 group-hover:text-slate-300 transition-colors"></i>
                                </div>
                                <div class="font-bold text-white mb-1">Rendah Garam</div>
                                <div class="text-[11px] text-slate-400">Hindari makanan tinggi natrium</div>
                            </div>
                            <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                <i class="fa-solid fa-circle-check text-orange-500"></i>
                            </div>
                        </label>
                    </div>

                    <div class="bg-orange-500/10 border border-orange-500/20 rounded-xl p-4 flex gap-3 items-start mb-10">
                        <i class="fa-solid fa-wand-magic-sparkles text-orange-400 mt-0.5"></i>
                        <p class="text-[11px] text-orange-200 leading-relaxed">Asisten Belanja Pintar kami akan memproses preferensi Anda dalam hitungan milidetik untuk mencarikan kurasi oleh-oleh yang paling cocok dari seluruh katalog Sidoarjo Heritage.</p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-between items-stretch sm:items-center gap-4">
                        <button type="button" onclick="prevStep(2)" class="text-slate-300 font-bold py-3 px-6 rounded-xl bg-slate-700 hover:bg-slate-600 transition-colors flex items-center justify-center gap-2 w-full sm:w-auto">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </button>
                        <button type="submit" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold py-3.5 px-8 rounded-xl hover:from-orange-600 hover:to-orange-700 shadow-lg shadow-orange-500/30 transition-all flex items-center justify-center gap-2 w-full sm:w-auto">
                            Hitung Rekomendasi <i class="fa-solid fa-bolt"></i>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function nextStep(step) {
        // Simple validation check before proceeding
        const currentStep = step - 1;
        const groupName = currentStep === 1 ? 'portion' : 'taste';
        const checked = document.querySelector(`input[name="${groupName}"]:checked`);

        if (!checked) {
            alert('Silakan pilih salah satu opsi terlebih dahulu.');
            return;
        }

        document.querySelectorAll('.step-container').forEach(el => el.classList.add('hidden'));
        document.getElementById(`step-${step}`).classList.remove('hidden');

        // Update Progress Bar
        const bar = document.getElementById('progress-bar');
        bar.style.width = step === 2 ? '66%' : '100%';

        // Update Labels
        document.getElementById('label-step-1').className = 'text-slate-500 transition-colors';
        document.getElementById('label-step-2').className = 'text-slate-500 transition-colors';
        document.getElementById('label-step-3').className = 'text-slate-500 transition-colors';

        for (let i = 1; i <= step; i++) {
            document.getElementById(`label-step-${i}`).className = 'text-orange-500 transition-colors';
        }
    }

    function prevStep(step) {
        document.querySelectorAll('.step-container').forEach(el => el.classList.add('hidden'));
        document.getElementById(`step-${step}`).classList.remove('hidden');

        // Update Progress Bar
        const bar = document.getElementById('progress-bar');
        bar.style.width = step === 1 ? '33.33%' : '66%';

        // Update Labels
        document.getElementById('label-step-1').className = 'text-orange-500 transition-colors';
        document.getElementById('label-step-2').className = step >= 2 ? 'text-orange-500 transition-colors' : 'text-slate-500 transition-colors';
        document.getElementById('label-step-3').className = 'text-slate-500 transition-colors';
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/spk/buyer/index.blade.php ENDPATH**/ ?>