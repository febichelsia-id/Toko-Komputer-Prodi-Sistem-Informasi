<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI Computer Store - Toko Komputer Resmi Prodi SI')</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons & Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff4ff',
                            100: '#dbeafe',
                            500: '#0066ff',
                            600: '#0052cc',
                            700: '#003d99',
                            navy: '#0B192C',
                            dark: '#07111e'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f8f9ff] text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Top Announcement Bar -->
    <div class="bg-white border-b border-slate-100 py-1.5 px-4 text-xs font-medium text-slate-600">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1.5 text-blue-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Toko Resmi Himpunan Mahasiswa Sistem Informasi
                </span>
                <span class="hidden md:inline text-slate-400">|</span>
                <span class="hidden md:inline text-slate-500">Mitra Resmi Brand: Lenovo, ASUS, Dell, Logitech, Keychron</span>
            </div>
            <div class="flex items-center gap-4 text-slate-500">
                <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i> 100% Produk Original Garansi Resmi</span>
                <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-blue-600"></i> Pickup di Gedung Fasilkom Lt. 2</span>
            </div>
        </div>
    </div>

    <!-- Include Navbar -->
    @include('layouts.navbar')

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Include Footer -->
    @include('layouts.footer')

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>