@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1">
                <li><a href="{{ route('home') }}" class="hover:text-orange-600 transition-colors">Beranda</a></li>
                <li><i class="fa-solid fa-chevron-right text-xs mx-2"></i></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-orange-600 transition-colors">Katalog</a></li>
                <li><i class="fa-solid fa-chevron-right text-xs mx-2"></i></li>
                <li><span class="text-gray-800 font-medium line-clamp-1">{{ $product->name }}</span></li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-3">
                <i class="fa-solid fa-circle-check mt-0.5"></i>
                <div class="flex-1">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                <div class="flex-1">{{ session('error') }}</div>
            </div>
        @endif

        <!-- Detail produk -->
        <!-- Detail produk -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 p-6 md:p-10">

                <!-- Kiri: Gambar Produk -->
                <div class="flex items-start justify-center w-full">
                    <div class="bg-gray-50 border border-gray-100 rounded-3xl w-full aspect-square max-w-lg flex items-center justify-center p-8 relative overflow-hidden">
                        <img src="{{ $product->image ? Storage::url($product->image) : 'https://via.placeholder.com/600' }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-contain hover:scale-105 transition-transform duration-700">
                        @if($product->is_best_seller)
                            <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1">
                                <i class="fa-solid fa-fire text-yellow-300"></i> Best Seller
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Kanan: Detail Informasi -->
                <div class="flex flex-col justify-start">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-[11px] font-black tracking-widest text-orange-600 uppercase bg-orange-50 px-2.5 py-1 rounded-md">{{ $product->category->name ?? 'MINUMAN' }}</span>
                    </div>

                    <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-gray-900 mb-4 leading-tight uppercase">{{ $product->name }}</h1>

                    <div class="flex items-center gap-2 mb-6 text-sm text-gray-500 font-medium">
                        <div class="flex items-center gap-1 text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= round($product->rating_avg) ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                        <span class="text-gray-900 font-bold ml-1">{{ number_format($product->rating_avg, 1) }}</span>
                        <span class="text-gray-300 mx-1">|</span>
                        <span class="text-gray-600">{{ $product->rating_count }} Ulasan</span>
                        <span class="text-gray-300 mx-1">|</span>
                        <span class="text-gray-600">Stok: <strong class="text-gray-900">{{ $product->stock }}</strong> pcs</span>
                    </div>

                    <div class="text-4xl md:text-5xl font-black text-orange-600 mb-1 tracking-tight">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </div>
                    <span class="text-xs font-medium text-gray-400 block mb-6">Belum termasuk ongkos kirim.</span>

                    <p class="text-sm text-gray-600 mb-8 leading-relaxed line-clamp-3">
                        {{ strip_tags($product->description) }}
                    </p>

                    <!-- Indikator Rasa & Kesehatan (SPK) -->
                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 mb-8">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fa-solid fa-circle-info text-blue-600"></i>
                            <h3 class="text-xs font-black text-gray-900 uppercase tracking-wider">Indikator Rasa & Kesehatan</h3>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <span class="text-[11px] font-semibold text-gray-500 block mb-1.5">Tingkat Rasa ({{ $product->taste_level ?? 0 }}/5)</span>
                                <div class="flex gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <div class="w-2.5 h-2.5 rounded-full {{ $i <= ($product->taste_level ?? 0) ? 'bg-orange-500' : 'bg-gray-200' }}"></div>
                                    @endfor
                                </div>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-gray-500 block mb-1">Cocok Untuk</span>
                                <div class="flex items-center gap-1.5 text-sm font-bold text-gray-900">
                                    <i class="fa-solid fa-user-group text-gray-400"></i> {{ $product->serving_size ?? 1 }} Orang
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @if($product->salt_level)
                                <span class="bg-blue-100/60 text-blue-700 text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">{{ $product->salt_level }} Garam</span>
                            @endif
                            @if($product->sugar_level)
                                <span class="bg-blue-100/60 text-blue-700 text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">{{ $product->sugar_level }} Gula</span>
                            @endif
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex flex-col sm:flex-row gap-3 mt-auto">
                        @if(!auth()->check() || auth()->user()->role === 'buyer')
                            <form action="{{ route('cart.store') }}" method="POST" class="w-full flex gap-2 sm:gap-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1" id="qtyInput">
                                
                                <button type="submit" class="flex-1 bg-orange-50 text-orange-600 border border-orange-200 font-bold py-3 px-2 sm:px-4 rounded-xl hover:bg-orange-100 transition-colors flex items-center justify-center gap-1.5 sm:gap-2 text-xs sm:text-base whitespace-nowrap">
                                    <i class="fa-solid fa-cart-shopping"></i> + Keranjang
                                </button>
                                
                                <button type="submit" formaction="{{ route('cart.buy_now') }}" class="flex-1 bg-orange-600 text-white font-bold py-3 px-2 sm:px-4 rounded-xl shadow-md hover:bg-orange-700 transition-all flex items-center justify-center gap-1.5 sm:gap-2 text-xs sm:text-base whitespace-nowrap">
                                    <i class="fa-solid fa-bolt"></i> Beli Sekarang
                                </button>
                                
                                <button type="button" class="w-10 sm:w-12 h-auto flex-shrink-0 flex items-center justify-center border border-gray-200 text-gray-400 rounded-xl hover:text-red-500 hover:border-red-200 hover:bg-red-50 transition-colors">
                                    <i class="fa-solid fa-heart"></i>
                                </button>
                            </form>
                        @else
                            <div class="w-full bg-orange-50/50 border border-orange-100 text-orange-700 px-4 py-4 rounded-2xl text-center text-sm font-bold flex items-center justify-center gap-2">
                                <i class="fa-solid fa-shield-halved text-orange-500"></i>
                                Akun Staff/Admin hanya dapat melihat produk.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sistem Tabs -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-10">
            <div class="flex border-b border-gray-100 px-4 md:px-6 pt-2">
                <button id="btn-desc" onclick="switchTab('desc')" class="px-6 py-4 text-sm font-bold text-orange-600 border-b-2 border-orange-600 focus:outline-none transition-colors">
                    Deskripsi Lengkap
                </button>
                <button id="btn-rev" onclick="switchTab('rev')" class="px-6 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent focus:outline-none transition-colors">
                    Ulasan Pembeli ({{ $product->testimonials->count() }})
                </button>
            </div>
            
            <!-- Tab Deskripsi -->
            <div id="tab-desc" class="p-6 md:p-10 block animate-fadeIn">
                <h3 class="text-sm font-bold text-gray-900 mb-6">Informasi Produk</h3>
                <div class="prose prose-sm md:prose-base max-w-none text-gray-600 leading-loose">
                    {!! nl2br(e($product->description)) !!}
                </div>
                
                <div class="mt-12 bg-blue-50/50 border border-blue-100 rounded-xl p-5 mb-8">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-bullhorn text-blue-600"></i>
                        <h4 class="text-sm font-bold text-blue-900">Catatan Produsen</h4>
                    </div>
                    <p class="text-xs text-blue-700 md:ml-6">Produk ini diproduksi segar oleh UMKM lokal Sidoarjo tanpa bahan pengawet buatan. Simpan di tempat sejuk setelah kemasan dibuka.</p>
                </div>

                <h3 class="text-sm font-bold text-gray-900 mb-4">Ketahanan & Penyimpanan</h3>
                <ul class="list-disc pl-5 text-sm text-gray-600 space-y-2">
                    <li>Suhu Ruang: Bertahan hingga <strong>{{ $product->shelf_life_days ?? 50 }} hari</strong>.</li>
                    <li>Kulkas (Chiller): Bertahan lebih lama.</li>
                    <li>Hindari paparan sinar matahari langsung.</li>
                </ul>
            </div>

            <!-- Tab Ulasan -->
            <div id="tab-rev" class="p-6 md:p-10 hidden animate-fadeIn">
                <div class="space-y-6">
                    @forelse($product->testimonials as $testimonial)
                        <div class="border-b border-gray-100 pb-6 last:border-b-0 last:pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="font-bold text-gray-900">{{ $testimonial->customer_name }}</div>
                                    <div class="text-xs text-gray-400 mt-1">{{ $testimonial->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <div class="flex items-center gap-1 text-yellow-500 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= $testimonial->rating ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                            @if($testimonial->review)
                                <p class="mt-3 text-sm text-gray-700 whitespace-pre-line">{{ $testimonial->review }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <i class="fa-regular fa-comments text-4xl text-gray-300 mb-3 block"></i>
                            <div class="text-sm text-gray-500">Belum ada ulasan untuk produk ini.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Script untuk Tabs -->
        <script>
            function switchTab(tab) {
                const descTab = document.getElementById('tab-desc');
                const revTab = document.getElementById('tab-rev');
                const descBtn = document.getElementById('btn-desc');
                const revBtn = document.getElementById('btn-rev');

                if (tab === 'desc') {
                    descTab.classList.remove('hidden');
                    revTab.classList.add('hidden');
                    descBtn.className = "px-6 py-4 text-sm font-bold text-orange-600 border-b-2 border-orange-600 focus:outline-none transition-colors";
                    revBtn.className = "px-6 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent focus:outline-none transition-colors";
                } else {
                    descTab.classList.add('hidden');
                    revTab.classList.remove('hidden');
                    descBtn.className = "px-6 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent focus:outline-none transition-colors";
                    revBtn.className = "px-6 py-4 text-sm font-bold text-orange-600 border-b-2 border-orange-600 focus:outline-none transition-colors";
                }
            }
        </script>

    </div>
</div>
@endsection
