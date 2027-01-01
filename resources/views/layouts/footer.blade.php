<footer class="bg-white border-t border-slate-200 mt-20 pt-14 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-100">
            
            <!-- Store Profile -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-lg">SI</div>
                    <span class="text-lg font-bold text-slate-900">SI Computer Store</span>
                </div>
                <p class="text-sm text-slate-500 leading-relaxed max-w-sm">
                    Toko Komputer Resmi Himpunan Mahasiswa Sistem Informasi. Menyediakan perangkat keras komputasi berkualitas, laptop akademik & performa tinggi, serta komponen hardware bergaransi resmi.
                </p>
                <div class="flex items-center gap-3 pt-2 text-slate-400">
                    <a href="#" class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:text-blue-600 transition-colors"><i data-lucide="globe" class="w-4 h-4"></i></a>
                    <a href="#" class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:text-blue-600 transition-colors"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
                    <a href="#" class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:text-blue-600 transition-colors"><i data-lucide="youtube" class="w-4 h-4"></i></a>
                    <a href="#" class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:text-blue-600 transition-colors"><i data-lucide="rss" class="w-4 h-4"></i></a>
                </div>
            </div>

            <!-- Categories Links -->
            <div>
                <h4 class="text-sm font-bold text-slate-900 mb-4 tracking-wide">Kategori</h4>
                <ul class="space-y-2.5 text-sm text-slate-500">
                    <li><a href="{{ route('kategori') }}?category=laptop" class="hover:text-blue-600 transition-colors">Laptop Akademik</a></li>
                    <li><a href="{{ route('kategori') }}?category=desktop" class="hover:text-blue-600 transition-colors">PC Rakitan & Workstation</a></li>
                    <li><a href="{{ route('kategori') }}?category=monitor" class="hover:text-blue-600 transition-colors">Monitor & Display</a></li>
                    <li><a href="{{ route('kategori') }}?category=keyboard" class="hover:text-blue-600 transition-colors">Keyboard Mechanical</a></li>
                    <li><a href="{{ route('kategori') }}?category=aksesoris" class="hover:text-blue-600 transition-colors">Aksesoris & Peripheral</a></li>
                </ul>
            </div>

            <!-- Store Info -->
            <div>
                <h4 class="text-sm font-bold text-slate-900 mb-4 tracking-wide">Informasi Belanja</h4>
                <ul class="space-y-2.5 text-sm text-slate-500">
                    <li><a href="#" class="hover:text-blue-600 transition-colors">Panduan Pembelian Mahasiswa</a></li>
                    <li><a href="#" class="hover:text-blue-600 transition-colors">Syarat & Ketentuan Diskon KTM</a></li>
                    <li><a href="#" class="hover:text-blue-600 transition-colors">Garansi & Layanan Servis Lab</a></li>
                    <li><a href="#" class="hover:text-blue-600 transition-colors">Pengambilan di Kampus</a></li>
                    <li><a href="#" class="hover:text-blue-600 transition-colors">FAQ Belanja</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div id="kontak">
                <h4 class="text-sm font-bold text-slate-900 mb-4 tracking-wide">Kontak Kami</h4>
                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="mail" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                        <span>store@si.kampus.ac.id</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                        <span>Gedung Fasilkom Lantai 2, Kampus Terpadu</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="clock" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                        <span>Senin - Jumat: 08:00 - 17:00</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Copyright & Payments -->
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>© {{ date('Y') }} SI Computer Store (Toko Komputer Prodi SI). Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-3 font-semibold text-slate-500">
                <span>Mitra Pembayaran:</span>
                <span class="px-2 py-1 bg-slate-100 rounded text-[11px]">QRIS</span>
                <span class="px-2 py-1 bg-slate-100 rounded text-[11px]">Bank Transfer</span>
                <span class="px-2 py-1 bg-slate-100 rounded text-[11px]">E-Wallet</span>
                <span class="px-2 py-1 bg-slate-100 rounded text-[11px]">Kartu Kampus</span>
            </div>
        </div>
    </div>
</footer>