<header class="sticky top-0 z-50 bg-white border-b border-slate-200/80 shadow-sm backdrop-blur-md bg-white/95">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
            
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-blue-700 via-blue-600 to-indigo-500 flex items-center justify-center text-white font-black text-xl shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                     <img
        src="{{ asset('images/logoSI.webp') }}"
        alt="Laptop">
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                        SI Computer Store
                    </span>
                    <span class="text-[11px] font-medium text-slate-400 -mt-1 tracking-wide uppercase">
                        Toko Komputer Prodi SI
                    </span>
                </div>
            </a>

            <!-- Search Bar & Category Dropdown Quick Access -->
            <div class="flex-1 max-w-xl hidden lg:flex items-center gap-2">
                <div class="relative w-full">
                    <input 
                        type="text" 
                        placeholder="Cari laptop coding, mouse ergonomic, monitor 4K..." 
                        class="w-full pl-11 pr-24 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                    >
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-3.5"></i>
                    <span class="absolute right-3 top-2.5 text-[11px] bg-slate-200 text-slate-600 font-semibold px-2 py-0.5 rounded border border-slate-300">⌘K</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }} transition-colors">
                    Home
                </a>
                <a href="{{ route('kategori') }}" class="{{ request()->routeIs('kategori*') ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }} transition-colors">
                    Kategori
                </a>
                <a href="{{ route('kategori') }}?filter=all" class="hover:text-blue-600 transition-colors">
                    Produk
                </a>
                <a href="#tentang-kami" class="hover:text-blue-600 transition-colors">
                    Tentang Kami
                </a>
                <a href="#kontak" class="hover:text-blue-600 transition-colors">
                    Kontak
                </a>
            </nav>

            <!-- Actions: Wishlist, Cart & Profile -->
            <div class="flex items-center gap-3">
                <button class="relative p-2.5 rounded-xl hover:bg-slate-100 text-slate-600 transition-colors" title="Wishlist">
                    <i data-lucide="heart" class="w-5 h-5"></i>
                </button>

                <button class="relative p-2.5 rounded-xl hover:bg-slate-100 text-slate-600 transition-colors" title="Keranjang Belanja">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-blue-600 text-white rounded-full text-[10px] font-bold flex items-center justify-center">2</span>
                </button>

                <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                <div class="flex items-center gap-2.5 pl-1">
                   <img
        src="{{ asset('images/foto febi.jpeg') }}"
                        alt="Foto Profil" 
                        class="w-9 h-9 rounded-full ring-2 ring-blue-600/30 object-cover"
                    >
                    <div class="hidden xl:flex flex-col text-left">
                        <span class="text-xs font-bold text-slate-800 leading-tight">Mahasiswa SI</span>
                        <span class="text-[10px] text-slate-400">NIM. 241210050</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>