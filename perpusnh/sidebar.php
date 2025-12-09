<!-- File: sidebar.php -->
<!-- Menu navigasi utama sistem -->
<div class="w-64 bg-slate-800 text-white flex flex-col shadow-lg h-full fixed top-0 left-0 bottom-0 z-20">
    
    <!-- BAGIAN LOGO -->
    <div class="p-6 text-xl font-bold border-b border-slate-700 flex items-center">
        <img src="logo.png" alt="Logo Sekolah" class="w-10 h-10 mr-3 rounded bg-white object-contain p-1">
        <span>PERPUS NH</span>
    </div>

    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <!-- MENU UTAMA (TRANSAKSI & INPUT DATA) -->
        <p class="px-3 text-xs text-slate-400 uppercase mb-1 font-bold mt-2">Menu Utama</p>
        
        <a href="index.php" class="block p-3 rounded hover:bg-slate-700 transition flex items-center">
            <i class="fas fa-home w-8 text-center"></i> Dashboard
        </a>
        
        <a href="peminjaman.php" class="block p-3 rounded hover:bg-slate-700 transition flex items-center">
            <i class="fas fa-hand-holding w-8 text-center"></i> Peminjaman
        </a>
        
        <a href="pengembalian.php" class="block p-3 rounded hover:bg-slate-700 transition flex items-center">
            <i class="fas fa-undo w-8 text-center"></i> Pengembalian
        </a>
        
        <a href="anggota.php" class="block p-3 rounded hover:bg-slate-700 transition flex items-center">
            <i class="fas fa-users w-8 text-center"></i> Data Anggota
        </a>
        
        <a href="buku.php" class="block p-3 rounded hover:bg-slate-700 transition flex items-center">
            <i class="fas fa-book w-8 text-center"></i> Data Buku
        </a>
        
        <!-- BAGIAN LAPORAN (TERPISAH) -->
        <div class="border-t border-slate-700 my-2 pt-2">
            <p class="px-3 text-xs text-slate-400 uppercase mb-2 font-bold">Laporan & Rekap</p>
            
            <!-- Link ke Pusat Data (Tombol Export PDF sekarang ada di dalam halaman ini) -->
            <a href="laporan.php" class="block p-3 rounded hover:bg-slate-700 transition flex items-center text-yellow-400">
                <i class="fas fa-chart-line w-8 text-center"></i> Pusat Data
            </a>
        </div>
    </nav>
    
    <div class="p-4 border-t border-slate-700 text-xs text-slate-400 text-center">
        &copy; <?php echo date('Y'); ?> Perpustakaan
    </div>
</div>

<!-- Wrapper Konten Utama (Digeser ke kanan agar tidak tertutup sidebar) -->
<div class="flex-1 flex flex-col overflow-hidden ml-64">
    <header class="bg-white shadow p-4 flex justify-between items-center z-10 sticky top-0">
        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
            <i class="fas fa-bars mr-4 text-gray-500 cursor-pointer md:hidden"></i>
            MTs Nurul Huda Sukaraja
        </h2>
        <div class="flex items-center space-x-3">
            <div class="text-right hidden md:block">
                <div class="text-sm font-bold text-gray-800">Amin</div>
                <div class="text-xs text-gray-500">Petugas Perpus</div>
            </div>
            <div class="w-10 h-10 bg-blue-600 rounded-full text-white flex items-center justify-center font-bold text-lg shadow-md">
                A
            </div>
        </div>
    </header>
    
    <!-- Konten Scrollable -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">