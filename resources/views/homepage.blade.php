@extends('layouts.app')

@section('title', 'SI Computer Store - Homepage | Toko Komputer Prodi SI')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-16">

    <!-- Hero Section -->

<!-- HERO SLIDER -->
<section class="relative overflow-hidden rounded-3xl shadow-2xl group">

    <div id="heroSlider" class="relative h-[450px] md:h-[520px]">

        <!-- SLIDE 1 -->
<div class="hero-slide absolute inset-0 opacity-100 transition-opacity duration-700">

    <img
        src="{{ asset('images/slider/slide1.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover"
        alt="Laptop">

    <div class="absolute inset-0 bg-gradient-to-r from-[#071326]/95 via-[#071326]/70 to-transparent"></div>

            <div class="relative z-10 h-full flex items-center px-8 md:px-14">
                <div class="max-w-2xl text-white space-y-6">

                    <span class="inline-block px-4 py-2 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-bold uppercase">
                        Katalog Perangkat Komputasi
                    </span>

                    <h1 class="text-4xl md:text-6xl font-black leading-tight">
                        Upgrade Your Technology,
                        <span class="text-blue-400">
                            Upgrade Your Productivity
                        </span>
                    </h1>

                    <p class="text-slate-300 text-base md:text-lg leading-relaxed">
                        Temukan berbagai perangkat komputer terbaik
                        untuk mendukung aktivitas perkuliahan,
                        coding, dan produktivitasmu.
                    </p>

                    <a href="{{ route('kategori') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 px-7 py-3.5 rounded-xl font-bold transition">
                        Belanja Sekarang
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>

                </div>
            </div>
        </div>

        <!-- SLIDE 2 -->
<div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700">

    <img
        src="{{ asset('images/slider/slide2.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover"
        alt="Laptop">

    <div class="absolute inset-0 bg-gradient-to-r from-[#071326]/95 via-[#071326]/70 to-transparent"></div>

            <div class="relative z-10 h-full flex items-center px-8 md:px-14">
                <div class="max-w-2xl text-white space-y-6">

                    <span class="inline-block px-4 py-2 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-bold uppercase">
                        Best Computer Collection
                    </span>

                    <h1 class="text-4xl md:text-6xl font-black leading-tight">
                        Find Your Perfect
                        <span class="text-blue-400">Laptop</span>
                    </h1>

                    <p class="text-slate-300 text-base md:text-lg leading-relaxed">
                        Pilihan laptop berkualitas untuk kebutuhan
                        mahasiswa Sistem Informasi, desain,
                        pemrograman, dan pekerjaan profesional.
                    </p>

                    <a href="{{ route('kategori') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 px-7 py-3.5 rounded-xl font-bold transition">
                        Lihat Produk
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>

                </div>
            </div>
        </div>

        <!-- SLIDE 3 -->
<div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700">

    <img
        src="{{ asset('images/slider/slide3.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover"
        alt="Laptop">

    <div class="absolute inset-0 bg-gradient-to-r from-[#071326]/95 via-[#071326]/70 to-transparent"></div>

            <div class="relative z-10 h-full flex items-center px-8 md:px-14">
                <div class="max-w-2xl text-white space-y-6">

                    <span class="inline-block px-4 py-2 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-bold uppercase">
                        Complete Your Setup
                    </span>

                    <h1 class="text-4xl md:text-6xl font-black leading-tight">
                        Build Your Dream
                        <span class="text-blue-400">Workspace</span>
                    </h1>

                    <p class="text-slate-300 text-base md:text-lg leading-relaxed">
                        Lengkapi kebutuhan komputasimu dengan
                        monitor, keyboard, mouse, dan berbagai
                        aksesoris komputer pilihan.
                    </p>

                    <a href="{{ route('kategori') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 px-7 py-3.5 rounded-xl font-bold transition">
                        Jelajahi Produk
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>

                </div>
            </div>
        </div>

        <!-- TOMBOL PREV -->
        <button onclick="moveSlide(-1)"
            class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white w-11 h-11 rounded-full backdrop-blur transition">
            &#10094;
        </button>

        <!-- TOMBOL NEXT -->
        <button onclick="moveSlide(1)"
            class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white w-11 h-11 rounded-full backdrop-blur transition">
            &#10095;
        </button>

        <!-- DOTS -->
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex gap-3">
            <button onclick="showSlide(0)" class="slider-dot w-8 h-2 rounded-full bg-white"></button>
            <button onclick="showSlide(1)" class="slider-dot w-2 h-2 rounded-full bg-white/50"></button>
            <button onclick="showSlide(2)" class="slider-dot w-2 h-2 rounded-full bg-white/50"></button>
        </div>

    </div>
</section>

<!-- JAVASCRIPT SLIDER -->
<script>
    let currentSlide = 0;
    let slideTimer;

    const heroSlides = document.querySelectorAll('.hero-slide');
    const sliderDots = document.querySelectorAll('.slider-dot');

    function showSlide(index) {
        heroSlides[currentSlide].classList.remove('opacity-100');
        heroSlides[currentSlide].classList.add('opacity-0');

        sliderDots[currentSlide].classList.remove('w-8', 'bg-white');
        sliderDots[currentSlide].classList.add('w-2', 'bg-white/50');

        currentSlide = (index + heroSlides.length) % heroSlides.length;

        heroSlides[currentSlide].classList.remove('opacity-0');
        heroSlides[currentSlide].classList.add('opacity-100');

        sliderDots[currentSlide].classList.remove('w-2', 'bg-white/50');
        sliderDots[currentSlide].classList.add('w-8', 'bg-white');

        resetTimer();
    }

    function moveSlide(direction) {
        showSlide(currentSlide + direction);
    }

    function resetTimer() {
        clearInterval(slideTimer);

        slideTimer = setInterval(() => {
            moveSlide(1);
        }, 3000);
    }

    resetTimer();
</script>


    <!-- Jelajahi Kategori Produk -->
    <section>
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider flex items-center gap-1.5">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i> Klasifikasi Perangkat
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Jelajahi Kategori Produk</h2>
                <p class="text-sm text-slate-500 mt-1">Temukan perangkat komputasi pilihan sesuai kebutuhan tugas akhir, coding, dan produktivitas perkuliahan sistem informasi.</p>
            </div>
            <a href="{{ route('kategori') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-bold text-blue-600 hover:text-blue-700">
                Semua Kategori <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $cat)
            <a href="{{ route('kategori') }}?category={{ $cat['slug'] }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-blue-300 transition-all flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                       @if($cat['name'] == 'Komputer Desktop')
    <i data-lucide="monitor" class="w-6 h-6"></i>
@else
    <i data-lucide="{{ $cat['icon'] }}" class="w-6 h-6"></i>
@endif
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm group-hover:text-blue-600 transition-colors">{{ $cat['name'] }}</h3>
                    <p class="text-xs text-slate-400 mt-1 line-clamp-2 leading-relaxed">{{ $cat['desc'] }}</p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span>{{ $cat['count'] }} Produk</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-slate-400 group-hover:translate-x-1 group-hover:text-blue-600 transition-all"></i>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- Produk Unggulan & Terlaris -->
    <section>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider flex items-center gap-1.5">
                    <i data-lucide="star" class="w-3.5 h-3.5"></i> Rekomendasi Terbaik Lab SI
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Produk Unggulan & Terlaris</h2>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-bold">Semua</span>
                <span class="px-3 py-1.5 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-medium cursor-pointer">Laptop Coding</span>
                <span class="px-3 py-1.5 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-medium cursor-pointer">PC Mahasiswa</span>
                <a href="{{ route('kategori') }}" class="text-xs font-bold text-blue-600 hover:underline ml-2">Lihat Semua</a>
            </div>
        </div>

        <!-- Product Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProducts as $item)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between group">
                <div>
                    <!-- Product Image & Tags -->
                    <div class="relative bg-slate-100 aspect-video overflow-hidden">
                        <img 
                            src="{{ $item['image'] }}" 
                            alt="{{ $item['title'] }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <div class="absolute top-3 left-3 flex flex-col gap-1">
                            <span class="bg-blue-600 text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded shadow">
                                {{ $item['badge'] }}
                            </span>
                            @if($item['discount'])
                            <span class="bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-semibold px-2 py-0.5 rounded">
                                {{ $item['discount'] }}
                            </span>
                            @endif
                        </div>
                        <button class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur hover:bg-white text-slate-600 hover:text-rose-500 flex items-center justify-center transition-colors shadow-sm">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Details -->
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-blue-600 uppercase tracking-wider text-[11px]">{{ $item['category'] }}</span>
                            <div class="flex items-center gap-1 font-bold text-slate-700">
                                <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                                <span>{{ $item['rating'] }}</span>
                                <span class="text-slate-400 font-normal">({{ $item['reviews'] }})</span>
                            </div>
                        </div>

                        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-blue-600 transition-colors">
                            {{ $item['title'] }}
                        </h3>

                        <!-- Specs Chips -->
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($item['specs'] as $spec)
                            <span class="text-[10px] bg-slate-100 text-slate-600 font-medium px-2 py-0.5 rounded">
                                {{ $spec }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Price & CTA -->
                <div class="p-5 pt-0">
                    <div class="pt-3 border-t border-slate-100 mb-4">
                        @if($item['price_original'])
                        <span class="text-xs text-slate-400 line-through">Rp {{ number_format($item['price_original'], 0, ',', '.') }}</span>
                        @endif
                        <div class="flex items-baseline gap-1">
                            <span class="text-lg font-black text-slate-900">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-400 font-medium">/ unit</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('kategori') }}" class="w-full text-center text-xs font-semibold py-2.5 px-3 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                            Lihat Detail
                        </a>
                        <button class="w-full text-center text-xs font-bold py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors flex items-center justify-center gap-1.5">
                            <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i> Beli
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Promo Section Khusus Mahasiswa SI -->
    <section id="promo" class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 text-white p-8 sm:p-12 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold">
                    <i data-lucide="tag" class="w-3.5 h-3.5"></i> Promo Spesial Dies Natalis & Mahasiswa Baru SI
                </span>
                <h3 class="text-3xl sm:text-4xl font-black leading-tight">
                    Diskon Tambahan Hingga 15% Menggunakan Kartu Tanda Mahasiswa (KTM)
                </h3>
                <p class="text-slate-300 text-sm max-w-xl">
                    Gunakan kode kupon <span class="bg-blue-600 px-2 py-0.5 rounded font-mono font-bold text-white">MAHASISWASI</span> saat checkout. Dapatkan gratis instalasi software development, OS, dan setup workspace produktivitas langsung oleh teknisi Lab SI.
                </p>
                <div class="flex flex-wrap gap-4 pt-2 text-xs text-slate-300">
                    <span class="flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Free OS & Office 365 Setup</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Free VS Code, Git & Docker Install</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Mousepad & Screen Protector</span>
                </div>
            </div>
            <div class="lg:col-span-4 bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 text-center space-y-4">
                <p class="text-xs uppercase font-bold tracking-widest text-slate-300">Batas Waktu Kupon</p>
                <div class="flex justify-center gap-3 text-center">
                    <div class="bg-black/30 px-3 py-2 rounded-xl">
                        <span class="text-2xl font-black">02</span>
                        <span class="block text-[10px] text-slate-400 uppercase">Hari</span>
                    </div>
                    <div class="bg-black/30 px-3 py-2 rounded-xl">
                        <span class="text-2xl font-black">14</span>
                        <span class="block text-[10px] text-slate-400 uppercase">Jam</span>
                    </div>
                    <div class="bg-black/30 px-3 py-2 rounded-xl">
                        <span class="text-2xl font-black">35</span>
                        <span class="block text-[10px] text-slate-400 uppercase">Menit</span>
                    </div>
                </div>
                <button class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl text-xs transition-colors shadow-lg">
                    Klaim Voucher Sekarang
                </button>
            </div>
        </div>
    </section>

</div>
@endsection