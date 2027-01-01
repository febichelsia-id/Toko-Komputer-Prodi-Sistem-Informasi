@extends('layouts.app')

@section('title', 'SI Computer Store - Kategori Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb & Header Title -->
    <div>
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-3">
            <a href="{{ route('home') }}" class="hover:text-blue-600 flex items-center gap-1"><i data-lucide="home" class="w-3.5 h-3.5"></i> Home</a>
            <span>/</span>
            <span class="text-blue-600 font-semibold">Kategori</span>
            <span>/</span>
            <span class="text-slate-600 font-medium">Semua Produk</span>
        </nav>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Katalog Resmi Mahasiswa & Sivitas Akademika</span>
                <h1 class="text-3xl font-black text-slate-900 mt-1">Kategori Produk & Katalog Perangkat</h1>
                <p class="text-sm text-slate-500 mt-1">Jelajahi pilihan komputer, laptop, periferal, dan aksesoris teknologi terbaik dengan garansi resmi dan harga mahasiswa.</p>
            </div>
            <div class="flex items-center gap-3 self-start md:self-auto">
                <div class="flex items-center gap-2 px-3 py-1.5 bg-blue-50 border border-blue-200/60 rounded-xl text-blue-700 text-xs font-bold">
                    <i data-lucide="shield-check" class="w-4 h-4 text-blue-600"></i>
                    Garansi Resmi 100% Asli
                </div>
                <div class="flex items-center gap-2 px-3 py-1.5 bg-indigo-50 border border-indigo-200/60 rounded-xl text-indigo-700 text-xs font-bold">
                    <i data-lucide="award" class="w-4 h-4 text-indigo-600"></i>
                    Subsidi Khusus KTM SI
                </div>
            </div>
        </div>
    </div>

    <!-- Layout 2 Kolom: Filter Sidebar & Grid Produk -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar Filter -->
        <aside class="space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-blue-600"></i> Filter Produk
                    </h3>
                    <a href="{{ route('kategori') }}" class="text-xs text-blue-600 font-semibold hover:underline">Reset Filter</a>
                </div>

                <!-- Kategori Radio/List -->
                <div>
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Kategori Perangkat</h4>
                    <div class="space-y-2 text-xs">
                        @foreach($categories as $category)
                        <label class="flex items-center justify-between cursor-pointer p-2 rounded-lg hover:bg-slate-50 transition-colors {{ $selectedCategory == $category['slug'] ? 'bg-blue-50/70 text-blue-600 font-bold' : 'text-slate-600' }}">
                            <div class="flex items-center gap-2.5">
                                <input type="radio" name="category_filter" value="{{ $category['slug'] }}" class="text-blue-600 focus:ring-blue-500" {{ $selectedCategory == $category['slug'] ? 'checked' : '' }}>
                                <span>{{ $category['name'] }}</span>
                            </div>
                            <span class="text-[11px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">{{ $category['count'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Rentang Harga -->
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Rentang Harga (Rp)</h4>
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div>
                            <span class="text-[10px] text-slate-400 block">Min</span>
                            <input type="text" value="Rp 100.000" class="w-full text-xs p-2 bg-slate-50 border border-slate-200 rounded-lg">
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 block">Max</span>
                            <input type="text" value="Rp 30.000.000" class="w-full text-xs p-2 bg-slate-50 border border-slate-200 rounded-lg">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="text-[10px] bg-slate-100 hover:bg-blue-50 hover:text-blue-600 cursor-pointer px-2 py-1 rounded text-slate-600 font-medium">&lt; Rp 1 Jt</span>
                        <span class="text-[10px] bg-slate-100 hover:bg-blue-50 hover:text-blue-600 cursor-pointer px-2 py-1 rounded text-slate-600 font-medium">Rp 1 - 5 Jt</span>
                        <span class="text-[10px] bg-blue-50 text-blue-600 font-bold px-2 py-1 rounded border border-blue-200">Rp 5 - 15 Jt</span>
                        <span class="text-[10px] bg-slate-100 hover:bg-blue-50 hover:text-blue-600 cursor-pointer px-2 py-1 rounded text-slate-600 font-medium">&gt; Rp 15 Jt</span>
                    </div>
                </div>

                <!-- Brand Unggulan -->
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Brand Unggulan</h4>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        @foreach($brands as $brand)
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                            <input type="checkbox" class="rounded text-blue-600 focus:ring-blue-500" {{ $brand['checked'] ? 'checked' : '' }}>
                            <span>{{ $brand['name'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Rating Pengguna -->
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Rating Pengguna</h4>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                            <input type="checkbox" checked class="rounded text-blue-600">
                            <span class="flex items-center gap-1 font-semibold text-amber-500"><i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i> 4.0 ke atas</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                            <input type="checkbox" class="rounded text-blue-600">
                            <span class="flex items-center gap-1 font-semibold text-slate-600"><i data-lucide="star" class="w-3.5 h-3.5 fill-slate-300 text-slate-300"></i> 3.0 ke atas</span>
                        </label>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Product Grid & Sorting Toolbar -->
        <main class="lg:col-span-3 space-y-6">
            
            <!-- Sorting & Result Bar -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs text-slate-600">
                    <span class="font-bold text-slate-900">244 Produk Ditemukan</span>
                    <span class="text-slate-300">|</span>
                    <span>Menampilkan 1-12</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-slate-400">Urutkan:</span>
                        <select class="bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option>Paling Relevan</option>
                            <option>Harga: Rendah ke Tinggi</option>
                            <option>Harga: Tinggi ke Rendah</option>
                            <option>Rating Tertinggi</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-1 border-l border-slate-200 pl-3">
                        <button class="p-1.5 rounded-lg bg-blue-50 text-blue-600"><i data-lucide="grid" class="w-4 h-4"></i></button>
                        <button class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-50"><i data-lucide="list" class="w-4 h-4"></i></button>
                    </div>
                </div>
            </div>

            <!-- Active Filter Chips -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-400">Filter Aktif:</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-white border border-slate-200 rounded-lg text-slate-700 font-medium">
                    Laptop <i data-lucide="x" class="w-3 h-3 text-slate-400 hover:text-slate-600 cursor-pointer"></i>
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-white border border-slate-200 rounded-lg text-slate-700 font-medium">
                    Ready Stock <i data-lucide="x" class="w-3 h-3 text-slate-400 hover:text-slate-600 cursor-pointer"></i>
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-white border border-slate-200 rounded-lg text-slate-700 font-medium">
                    Garansi Resmi 2+ Thn <i data-lucide="x" class="w-3 h-3 text-slate-400 hover:text-slate-600 cursor-pointer"></i>
                </span>
                <a href="{{ route('kategori') }}" class="text-xs text-rose-500 hover:underline font-semibold ml-2">Hapus Semua</a>
            </div>

            <!-- Product Grid (3 Kolom) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $prod)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between group">
                    <div>
                        <div class="relative bg-slate-100 aspect-video overflow-hidden">
                            <img 
                                src="{{ $prod['image'] }}" 
                                alt="{{ $prod['title'] }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            >
                            <div class="absolute top-3 left-3 flex flex-col gap-1">
                                <span class="bg-blue-600 text-white text-[10px] font-extrabold px-2 py-0.5 rounded shadow">
                                    {{ $prod['badge'] }}
                                </span>
                                <span class="bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-semibold px-2 py-0.5 rounded">
                                    {{ $prod['category_label'] }}
                                </span>
                            </div>
                            <button class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur hover:bg-white text-slate-600 hover:text-rose-500 flex items-center justify-center transition-colors shadow-sm">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-1 font-bold text-slate-700">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                                    <span>{{ $prod['rating'] }}</span>
                                    <span class="text-slate-400 font-normal">({{ $prod['reviews'] }} ulasan)</span>
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-600">{{ $prod['warranty'] }}</span>
                            </div>

                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-blue-600 transition-colors">
                                {{ $prod['title'] }}
                            </h3>

                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach($prod['specs'] as $sp)
                                <span class="text-[10px] bg-slate-100 text-slate-600 font-medium px-2 py-0.5 rounded">
                                    {{ $sp }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        <div class="pt-3 border-t border-slate-100 mb-4">
                            <span class="text-xs text-slate-400 line-through">Rp {{ number_format($prod['price_original'], 0, ',', '.') }}</span>
                            <div class="text-lg font-black text-slate-900">
                                Rp {{ number_format($prod['price'], 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="grid grid-cols-5 gap-2">
                            <button class="col-span-4 text-center text-xs font-bold py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors flex items-center justify-center gap-1.5">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> Lihat Detail
                            </button>
                            <button class="col-span-1 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center transition-colors">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
                <div class="flex items-center gap-1">
                    <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-400 cursor-not-allowed">Sebelumnya</button>
                    <button class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-bold">1</button>
                    <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">2</button>
                    <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">3</button>
                    <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">4</button>
                    <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Selanjutnya</button>
                </div>
                <div class="text-slate-500">
                    Lompat ke halaman: <input type="number" value="1" class="w-12 p-1 border border-slate-200 rounded text-center ml-1 mr-2">
                    <button class="px-2.5 py-1 bg-slate-800 text-white rounded font-medium">Tuju</button>
                </div>
            </div>

            <!-- Call to Action Bantuan Spek Skripsi -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="help-circle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Butuh Spesifikasi Khusus untuk Skripsi atau Riset?</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Konsultasikan kebutuhan komputasi laboratorium AI, data mining, dan software engineering dengan tim lab SI.</p>
                    </div>
                </div>
                <a href="#kontak" class="whitespace-nowrap px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition-colors shadow">
                    Hubungi Helpdesk SI
                </a>
            </div>

        </main>
    </div>
</div>
@endsection

