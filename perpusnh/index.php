<?php
// File: index.php
// Dashboard dengan Statistik Harian Real-time & Penyesuaian Sekolah

include 'koneksi.php';
include 'header.php';
include 'sidebar.php';

// --- PENTING: SET ZONA WAKTU KE WIB (ASIA/JAKARTA) ---
date_default_timezone_set('Asia/Jakarta');

// Tanggal Hari Ini
$today = date('Y-m-d');

// 1. HITUNG TOTAL DATA (GLOBAL)
$jml_siswa   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM anggota WHERE kelas != 'Guru'"));
$jml_guru    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM anggota WHERE kelas = 'Guru'"));
$jml_buku    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));

// 2. HITUNG DATA HARI INI
// Peminjaman Hari Ini
$q_pinjam_today = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE tgl_pinjam = '$today'");
$jml_pinjam_today = mysqli_num_rows($q_pinjam_today);

// Pengunjung Hari Ini
$q_visitor = mysqli_query($koneksi, "SELECT DISTINCT no_anggota FROM pinjam WHERE tgl_pinjam = '$today'");
$jml_visitor_today = mysqli_num_rows($q_visitor);

// Pengembalian Hari Ini
$q_kembali_today = mysqli_query($koneksi, "SELECT * FROM kembali WHERE tgl_kembali = '$today'");
$jml_kembali_today = mysqli_num_rows($q_kembali_today);
?>

<!-- HEADER DASHBOARD -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Perpustakaan MTs</h1>
        <p class="text-gray-500 text-sm">Statistik harian dan ringkasan aktivitas sekolah, <b><?php echo date('d F Y'); ?></b>.</p>
    </div>
    <!-- Jam Digital Sederhana (Sekarang sudah WIB) -->
    <div class="bg-white px-4 py-2 rounded-lg shadow text-blue-800 font-bold border border-blue-100 flex items-center">
        <i class="far fa-clock mr-2"></i> 
        <span><?php echo date('H:i'); ?> WIB</span>
    </div>
</div>

<!-- STATISTIK KARTU (GRID UTAMA) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    
    <!-- Kartu 1: Peminjaman Hari Ini -->
    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500 flex items-center justify-between hover:shadow-md transition">
        <div>
            <div class="text-gray-500 text-xs uppercase font-bold mb-1">Transaksi Hari Ini</div>
            <div class="text-3xl font-bold text-gray-800"><?php echo $jml_pinjam_today; ?> <span class="text-sm font-normal text-gray-400">Buku</span></div>
        </div>
        <div class="p-3 bg-blue-100 rounded-full text-blue-600">
            <i class="fas fa-book-reader fa-lg"></i>
        </div>
    </div>

    <!-- Kartu 2: Pengunjung Hari Ini -->
    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500 flex items-center justify-between hover:shadow-md transition">
        <div>
            <div class="text-gray-500 text-xs uppercase font-bold mb-1">Pengunjung Hari Ini</div>
            <div class="text-3xl font-bold text-gray-800"><?php echo $jml_visitor_today; ?> <span class="text-sm font-normal text-gray-400">Siswa/Guru</span></div>
        </div>
        <div class="p-3 bg-green-100 rounded-full text-green-600">
            <i class="fas fa-users fa-lg"></i>
        </div>
    </div>

    <!-- Kartu 3: Pengembalian Hari Ini -->
    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-purple-500 flex items-center justify-between hover:shadow-md transition">
        <div>
            <div class="text-gray-500 text-xs uppercase font-bold mb-1">Dikembalikan Hari Ini</div>
            <div class="text-3xl font-bold text-gray-800"><?php echo $jml_kembali_today; ?> <span class="text-sm font-normal text-gray-400">Buku</span></div>
        </div>
        <div class="p-3 bg-purple-100 rounded-full text-purple-600">
            <i class="fas fa-check-circle fa-lg"></i>
        </div>
    </div>

    <!-- Kartu 4: Total Koleksi -->
    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-yellow-500 flex items-center justify-between hover:shadow-md transition">
        <div>
            <div class="text-gray-500 text-xs uppercase font-bold mb-1">Total Koleksi Buku</div>
            <div class="text-3xl font-bold text-gray-800"><?php echo $jml_buku; ?></div>
        </div>
        <div class="p-3 bg-yellow-100 rounded-full text-yellow-600">
            <i class="fas fa-layer-group fa-lg"></i>
        </div>
    </div>
</div>

<!-- KONTEN UTAMA (TABEL & INFO) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- TABEL 1: Daftar Buku Dipinjam Hari Ini -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700"><i class="fas fa-list-alt mr-2"></i> Aktivitas Peminjaman Terkini</h3>
            <a href="laporan.php?view=peminjaman" class="text-xs text-blue-600 hover:underline font-semibold">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-500">
                <thead class="bg-gray-50 text-gray-700 border-b">
                    <tr>
                        <th class="px-6 py-3">Waktu</th>
                        <th class="px-6 py-3">Nama Peminjam</th>
                        <th class="px-6 py-3">Judul Buku</th>
                        <th class="px-6 py-3 text-center">Kelas / Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php
                    // Query Join untuk menampilkan detail peminjaman HARI INI
                    $q_detail = mysqli_query($koneksi, "
                        SELECT p.*, a.nm_anggota, a.kelas, b.judul_buku 
                        FROM pinjam p
                        JOIN anggota a ON p.no_anggota = a.no_anggota
                        JOIN buku b ON p.no_buku = b.no_buku
                        WHERE p.tgl_pinjam = '$today'
                        ORDER BY p.no_trans_pinjam DESC
                        LIMIT 5
                    ");

                    if(mysqli_num_rows($q_detail) > 0) {
                        while($row = mysqli_fetch_array($q_detail)){
                            $badge_color = ($row['kelas'] == 'Guru') ? 'bg-green-100 text-green-800 border-green-200' : 'bg-blue-100 text-blue-800 border-blue-200';
                    ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-400 text-xs">
                                <i class="far fa-clock mr-1"></i> Hari Ini
                            </td>
                            <td class="px-6 py-3 font-medium text-gray-900">
                                <?php echo $row['nm_anggota']; ?>
                            </td>
                            <td class="px-6 py-3 text-gray-600 truncate max-w-xs">
                                <?php echo $row['judul_buku']; ?>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <span class="<?php echo $badge_color; ?> text-xs px-2 py-1 rounded border font-bold">
                                    <?php echo $row['kelas']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-8 text-gray-400 italic'>Belum ada aktivitas peminjaman hari ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL 2: Statistik Ringkas (Side Panel) -->
    <div class="bg-white rounded-lg shadow p-6 h-fit">
        <h3 class="font-bold text-gray-700 mb-4 border-b pb-2">
            <i class="fas fa-database mr-2"></i> Data Sekolah
        </h3>
        
        <div class="space-y-4">
            <!-- Statistik Siswa -->
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-200 text-blue-700 flex items-center justify-center mr-3">
                        <i class="fas fa-user-graduate text-xs"></i>
                    </div>
                    <span class="text-gray-600 font-medium">Total Siswa</span>
                </div>
                <span class="font-bold text-gray-800 text-lg"><?php echo $jml_siswa; ?></span>
            </div>

            <!-- Statistik Guru -->
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-green-200 text-green-700 flex items-center justify-center mr-3">
                        <i class="fas fa-chalkboard-teacher text-xs"></i>
                    </div>
                    <span class="text-gray-600 font-medium">Total Guru</span>
                </div>
                <span class="font-bold text-gray-800 text-lg"><?php echo $jml_guru; ?></span>
            </div>

            <!-- Statistik Buku -->
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-yellow-200 text-yellow-700 flex items-center justify-center mr-3">
                        <i class="fas fa-book text-xs"></i>
                    </div>
                    <span class="text-gray-600 font-medium">Judul Buku</span>
                </div>
                <span class="font-bold text-gray-800 text-lg"><?php echo $jml_buku; ?></span>
            </div>
            
            <div class="mt-6 pt-4 border-t">
                <a href="peminjaman.php" class="block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 transition mb-2 shadow-sm">
                    <i class="fas fa-plus mr-2"></i> Transaksi Baru
                </a>
                <a href="laporan.php" class="block w-full bg-white border border-gray-300 text-gray-700 text-center py-2 rounded hover:bg-gray-50 transition">
                    <i class="fas fa-chart-pie mr-2"></i> Pusat Data
                </a>
            </div>
        </div>
    </div>

</div>

<?php
include 'footer.php'; // 4. Panggil bagian bawah
?>