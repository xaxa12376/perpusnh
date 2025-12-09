<?php
// File: laporan.php
// Update: Menghapus Fitur Surat Bebas Pustaka & Label Buku

include 'koneksi.php';
include 'header.php';
include 'sidebar.php';

// Ambil parameter Filter
$view       = isset($_GET['view']) ? $_GET['view'] : 'peminjaman';
$tgl_awal   = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir  = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
$id         = isset($_GET['id']) ? $_GET['id'] : '';

// Tentukan Label Judul Berdasarkan View
$judul_halaman = "Pusat Data & Administrasi";
if($view == 'peminjaman') $judul_halaman = "Laporan Peminjaman";
elseif($view == 'pengembalian') $judul_halaman = "Laporan Pengembalian";
elseif($view == 'anggota') $judul_halaman = "Laporan Data Anggota";
elseif($view == 'buku') $judul_halaman = "Laporan Koleksi Buku";
?>

<!-- HEADER HALAMAN DENGAN TOMBOL AKSI -->
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-chart-line mr-2"></i> <?php echo $judul_halaman; ?>
    </h1>
    
    <div class="flex space-x-3">
        <!-- TOMBOL EXPORT PDF -->
        <?php if(in_array($view, ['peminjaman', 'pengembalian', 'anggota', 'buku', 'denda'])) { ?>
            <a href="cetak.php?tipe=<?php echo $view; ?>&tgl_awal=<?php echo $tgl_awal; ?>&tgl_akhir=<?php echo $tgl_akhir; ?>" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 shadow-sm flex items-center">
                <i class="fas fa-file-pdf mr-2"></i> Export PDF
            </a>
        <?php } ?>

        <!-- Tombol Kembali (Hanya untuk Kartu Anggota sekarang) -->
        <?php if($view == 'kartu') { ?>
            <a href="laporan.php?view=anggota" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Tabel
            </a>
        <?php } ?>
    </div>
</div>

<!-- NAVIGASI TAB -->
<?php if($view != 'kartu') { ?>
<div class="flex space-x-2 mb-6 border-b border-gray-300 pb-2 overflow-x-auto">
    <a href="laporan.php?view=peminjaman" class="px-4 py-2 rounded-t-lg font-bold <?php echo $view == 'peminjaman' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'; ?>">
       <i class="fas fa-hand-holding mr-1"></i> Peminjaman
    </a>
    <a href="laporan.php?view=pengembalian" class="px-4 py-2 rounded-t-lg font-bold <?php echo $view == 'pengembalian' ? 'bg-purple-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'; ?>">
       <i class="fas fa-undo mr-1"></i> Pengembalian
    </a>
    <a href="laporan.php?view=anggota" class="px-4 py-2 rounded-t-lg font-bold <?php echo $view == 'anggota' ? 'bg-green-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'; ?>">
       <i class="fas fa-users mr-1"></i> Anggota
    </a>
    <a href="laporan.php?view=buku" class="px-4 py-2 rounded-t-lg font-bold <?php echo $view == 'buku' ? 'bg-yellow-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'; ?>">
       <i class="fas fa-book mr-1"></i> Buku
    </a>
</div>
<?php } ?>

<!-- KONTEN -->
<div class="bg-white rounded-lg shadow p-6 min-h-[400px]">

    <!-- 1. VIEW PEMINJAMAN -->
    <?php if($view == 'peminjaman') { ?>
        <div class="mb-4 p-4 bg-blue-50 rounded border border-blue-100 flex flex-col md:flex-row justify-between items-center">
            <div class="text-blue-800 mb-2 md:mb-0">
                <i class="fas fa-info-circle mr-2"></i> Menampilkan data peminjaman dari <b><?php echo date('d-m-Y', strtotime($tgl_awal)); ?></b> sampai <b><?php echo date('d-m-Y', strtotime($tgl_akhir)); ?></b>.
            </div>
            <form method="GET" class="flex items-center gap-2">
                <input type="hidden" name="view" value="peminjaman">
                <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>" class="border p-2 rounded text-sm">
                <span>s/d</span>
                <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>" class="border p-2 rounded text-sm">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-500 border">
                <thead class="bg-gray-100 text-gray-700 uppercase">
                    <tr>
                        <th class="px-6 py-3 border">No</th>
                        <th class="px-6 py-3 border">ID Transaksi</th>
                        <th class="px-6 py-3 border">Tanggal</th>
                        <th class="px-6 py-3 border">Peminjam</th>
                        <th class="px-6 py-3 border">Buku</th>
                        <th class="px-6 py-3 border">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q = mysqli_query($koneksi, "SELECT p.*, a.nm_anggota, b.judul_buku, (SELECT COUNT(*) FROM kembali k WHERE k.no_trans_pinjam = p.no_trans_pinjam) as is_kembali FROM pinjam p JOIN anggota a ON p.no_anggota = a.no_anggota JOIN buku b ON p.no_buku = b.no_buku WHERE p.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY p.tgl_pinjam DESC");
                    while($d = mysqli_fetch_array($q)){
                        $status = ($d['is_kembali'] > 0) ? '<span class="text-green-600 font-bold">Kembali</span>' : '<span class="text-yellow-600 font-bold">Dipinjam</span>';
                        echo "<tr class='border-b hover:bg-gray-50'><td class='px-6 py-4 border'>$no</td><td class='px-6 py-4 border'>$d[no_trans_pinjam]</td><td class='px-6 py-4 border'>".date('d-m-Y', strtotime($d['tgl_pinjam']))."</td><td class='px-6 py-4 border'>$d[nm_anggota]</td><td class='px-6 py-4 border'>$d[judul_buku]</td><td class='px-6 py-4 border'>$status</td></tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>

    <!-- 2. VIEW PENGEMBALIAN -->
    <?php } elseif($view == 'pengembalian') { ?>
        <div class="mb-4 p-4 bg-purple-50 rounded border border-purple-100 flex flex-col md:flex-row justify-between items-center">
            <div class="text-purple-800 mb-2 md:mb-0">
                <i class="fas fa-info-circle mr-2"></i> Menampilkan data pengembalian dari <b><?php echo date('d-m-Y', strtotime($tgl_awal)); ?></b> sampai <b><?php echo date('d-m-Y', strtotime($tgl_akhir)); ?></b>.
            </div>
            <form method="GET" class="flex items-center gap-2">
                <input type="hidden" name="view" value="pengembalian">
                <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>" class="border p-2 rounded text-sm">
                <span>s/d</span>
                <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>" class="border p-2 rounded text-sm">
                <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 text-sm">Filter</button>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-500 border">
                <thead class="bg-gray-100 text-gray-700 uppercase">
                    <tr>
                        <th class="px-6 py-3 border">No</th>
                        <th class="px-6 py-3 border">ID Kembali</th>
                        <th class="px-6 py-3 border">Tanggal</th>
                        <th class="px-6 py-3 border">Peminjam</th>
                        <th class="px-6 py-3 border">Buku</th>
                        <th class="px-6 py-3 border text-right">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1; $total_denda = 0;
                    $q = mysqli_query($koneksi, "SELECT k.*, a.nm_anggota, b.judul_buku, d.jumlah_denda FROM kembali k JOIN anggota a ON k.no_anggota = a.no_anggota JOIN buku b ON k.no_buku = b.no_buku LEFT JOIN denda d ON k.no_trans_kembali = d.no_trans_kembali WHERE k.tgl_kembali BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY k.tgl_kembali DESC");
                    while($d = mysqli_fetch_array($q)){
                        $denda = $d['jumlah_denda'] ?? 0; $total_denda += $denda;
                        echo "<tr class='border-b hover:bg-gray-50'><td class='px-6 py-4 border'>$no</td><td class='px-6 py-4 border'>$d[no_trans_kembali]</td><td class='px-6 py-4 border'>".date('d-m-Y', strtotime($d['tgl_kembali']))."</td><td class='px-6 py-4 border'>$d[nm_anggota]</td><td class='px-6 py-4 border'>$d[judul_buku]</td><td class='px-6 py-4 border text-right'>Rp ".number_format($denda)."</td></tr>";
                        $no++;
                    }
                    echo "<tr class='bg-gray-100 font-bold'><td colspan='5' class='px-6 py-4 border text-right'>TOTAL</td><td class='px-6 py-4 border text-right'>Rp ".number_format($total_denda)."</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

    <!-- 3. VIEW ANGGOTA (Tanpa Tombol Surat) -->
    <?php } elseif($view == 'anggota') { ?>
        <div class="mb-4 p-4 bg-green-50 rounded border border-green-100 text-green-800">
            <i class="fas fa-info-circle mr-2"></i> Daftar seluruh anggota aktif (Siswa & Guru).
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-500 border">
                <thead class="bg-gray-100 text-gray-700 uppercase">
                    <tr>
                        <th class="px-6 py-3 border w-1/12">ID / NIPY</th>
                        <th class="px-6 py-3 border w-3/12">Nama</th>
                        <th class="px-6 py-3 border w-2/12">Kelas / Jabatan</th>
                        <th class="px-6 py-3 border text-center">Aksi Administrasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY no_anggota ASC");
                    while($d = mysqli_fetch_array($q)){
                        $is_guru = (strtolower($d['kelas']) == 'guru');
                        $id_display = $is_guru ? '<span class="text-green-700 font-bold">'.$d['no_anggota'].'</span><div class="text-[10px] text-gray-400 font-normal">NIPY</div>' : $d['no_anggota'];
                        $kelas_display = $is_guru ? '<span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded border border-green-200">GURU</span>' : $d['kelas'];

                        echo "<tr class='border-b hover:bg-gray-50'>
                            <td class='px-6 py-4 border font-bold'>$id_display</td>
                            <td class='px-6 py-4 border'>$d[nm_anggota]</td>
                            <td class='px-6 py-4 border'>$kelas_display</td>
                            <td class='px-6 py-4 border text-center space-x-2'>
                                <a href='laporan.php?view=kartu&id=$d[no_anggota]' class='bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded border border-blue-200 hover:bg-blue-200'>
                                    <i class='fas fa-id-card'></i> Kartu
                                </a>
                                <a href='proses_anggota.php?hapus=$d[no_anggota]' onclick=\"return confirm('Yakin ingin menghapus data ini?')\" class='bg-red-100 text-red-800 text-xs px-2 py-1 rounded border border-red-200 hover:bg-red-200'>
                                    <i class='fas fa-trash'></i> Hapus
                                </a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    <!-- 4. VIEW BUKU (Tanpa Tombol Label) -->
    <?php } elseif($view == 'buku') { ?>
        <div class="mb-4 p-4 bg-yellow-50 rounded border border-yellow-100 text-yellow-800">
            <i class="fas fa-info-circle mr-2"></i> Daftar seluruh koleksi buku perpustakaan.
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-500 border">
                <thead class="bg-gray-100 text-gray-700 uppercase">
                    <tr>
                        <th class="px-6 py-3 border">Kode</th>
                        <th class="px-6 py-3 border">Judul</th>
                        <th class="px-6 py-3 border">Pengarang</th>
                        <th class="px-6 py-3 border">Stok</th>
                        <th class="px-6 py-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul_buku ASC");
                    while($d = mysqli_fetch_array($q)){
                        echo "<tr class='border-b hover:bg-gray-50'>
                            <td class='px-6 py-4 border'>$d[no_buku]</td>
                            <td class='px-6 py-4 border font-bold'>$d[judul_buku]</td>
                            <td class='px-6 py-4 border'>$d[pengarang]</td>
                            <td class='px-6 py-4 border text-center'>$d[jumlah_buku]</td>
                            <td class='px-6 py-4 border text-center space-x-2'>
                                <a href='proses_buku.php?hapus=$d[no_buku]' onclick=\"return confirm('Yakin ingin menghapus buku ini?')\" class='bg-red-100 text-red-800 text-xs px-2 py-1 rounded border border-red-200 hover:bg-red-200'>
                                    <i class='fas fa-trash'></i> Hapus
                                </a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    <!-- 5. VIEW DETAIL KARTU ANGGOTA (Tetap Ada) -->
    <?php } elseif($view == 'kartu') { 
        $d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM anggota WHERE no_anggota='$id'"));
    ?>
        <div class="flex justify-center items-center h-64">
            <div class="border-2 border-gray-800 rounded-xl p-6 w-96 shadow-xl relative bg-gradient-to-r from-blue-50 to-white">
                <div class="text-center font-bold border-b-2 border-gray-800 pb-2 mb-4">PERPUSTAKAAN UMUM</div>
                <table class="w-full text-sm font-bold text-gray-700">
                    <tr><td class="w-24">No Anggota</td><td>: <?php echo $d['no_anggota']; ?></td></tr>
                    <tr><td>Nama</td><td>: <?php echo $d['nm_anggota']; ?></td></tr>
                    <tr><td>Kelas</td><td>: <?php echo $d['kelas']; ?></td></tr>
                </table>
                <div class="mt-6 text-center text-xs text-gray-500 border border-dashed border-gray-400 p-2 bg-gray-50">
                    [ AREA BARCODE ]
                </div>
            </div>
        </div>
    <?php } ?>

</div>

<?php include 'footer.php'; ?>