<?php
// File: pengembalian.php
include 'koneksi.php';
include 'header.php';
include 'sidebar.php';
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Transaksi Pengembalian</h1>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden p-6">
    <div class="mb-4 bg-yellow-50 p-4 border border-yellow-200 rounded text-sm text-yellow-700">
        <i class="fas fa-info-circle mr-2"></i> 
        Denda keterlambatan: <strong>Rp 1.000 / hari</strong> (Batas waktu 7 hari).
    </div>

    <table class="min-w-full text-sm text-left text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3">ID Pinjam</th>
                <th class="px-6 py-3">Peminjam</th>
                <th class="px-6 py-3">Buku</th>
                <th class="px-6 py-3">Tgl Pinjam</th>
                <th class="px-6 py-3">Durasi</th>
                <th class="px-6 py-3 text-red-600">Denda</th>
                <th class="px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Ambil data buku yang SEDANG dipinjam
            $query = mysqli_query($koneksi, "
                SELECT p.*, a.nm_anggota, b.judul_buku 
                FROM pinjam p
                JOIN anggota a ON p.no_anggota = a.no_anggota
                JOIN buku b ON p.no_buku = b.no_buku
                WHERE p.no_trans_pinjam NOT IN (SELECT no_trans_pinjam FROM kembali)
            ");

            while($data = mysqli_fetch_array($query)){
                // Hitung selisih hari untuk estimasi denda di tampilan
                $tgl_pinjam = new DateTime($data['tgl_pinjam']);
                $tgl_sekarang = new DateTime(); // Hari ini
                $selisih = $tgl_pinjam->diff($tgl_sekarang)->days;
                
                $denda = 0;
                if ($selisih > 7) {
                    $denda = ($selisih - 7) * 1000;
                }
            ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?php echo $data['no_trans_pinjam']; ?></td>
                    <td class="px-6 py-4"><?php echo $data['nm_anggota']; ?></td>
                    <td class="px-6 py-4"><?php echo $data['judul_buku']; ?></td>
                    <td class="px-6 py-4"><?php echo $data['tgl_pinjam']; ?></td>
                    <td class="px-6 py-4"><?php echo $selisih; ?> Hari</td>
                    <td class="px-6 py-4 font-bold text-red-600">
                        <?php echo "Rp " . number_format($denda, 0, ',', '.'); ?>
                    </td>
                    <td class="px-6 py-4">
                        <form action="proses_kembali.php" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">
                            <input type="hidden" name="no_trans_pinjam" value="<?php echo $data['no_trans_pinjam']; ?>">
                            <input type="hidden" name="no_anggota" value="<?php echo $data['no_anggota']; ?>">
                            <input type="hidden" name="no_buku" value="<?php echo $data['no_buku']; ?>">
                            <button type="submit" name="kembalikan" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-xs">
                                Kembalikan
                            </button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>