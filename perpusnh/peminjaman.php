<?php
// File: peminjaman.php
include 'koneksi.php';
include 'header.php';
include 'sidebar.php';
?>

<!-- Tambahkan CSS Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Penyesuaian Style Select2 agar cocok dengan Tailwind */
    .select2-container .select2-selection--single {
        height: 42px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.375rem !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 8px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #374151 !important;
        font-size: 0.875rem !important;
    }
</style>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Transaksi Peminjaman</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Form Peminjaman -->
    <div class="md:col-span-1">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold mb-4 border-b pb-2">Input Peminjaman</h3>
            <form action="proses_pinjam.php" method="POST" class="space-y-4">
                
                <!-- No Transaksi Otomatis -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">No Transaksi</label>
                    <input type="text" name="no_trans_pinjam" value="<?php echo 'TRX-'.time(); ?>" class="w-full border p-2 rounded bg-gray-100 text-gray-500 cursor-not-allowed" readonly>
                </div>

                <!-- Dropdown Anggota (SEARCHABLE) -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Anggota</label>
                    <select name="no_anggota" class="w-full border p-2 rounded select-search" required>
                        <option value="">-- Cari Nama / ID Anggota --</option>
                        <?php
                        $q_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nm_anggota ASC");
                        while($a = mysqli_fetch_array($q_anggota)){
                            // Tampilkan ID dan Nama agar mudah dicari
                            echo "<option value='$a[no_anggota]'>$a[no_anggota] - $a[nm_anggota] ($a[kelas])</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Dropdown Buku (SEARCHABLE) -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Buku</label>
                    <select name="no_buku" class="w-full border p-2 rounded select-search" required>
                        <option value="">-- Cari Judul / Kode Buku --</option>
                        <?php
                        $q_buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE jumlah_buku > 0 ORDER BY judul_buku ASC");
                        while($b = mysqli_fetch_array($q_buku)){
                            echo "<option value='$b[no_buku]'>$b[no_buku] - $b[judul_buku]</option>";
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" class="w-full border p-2 rounded" required>
                </div>

                <button type="submit" name="pinjam" class="w-full bg-blue-600 text-white font-bold p-2 rounded hover:bg-blue-700 transition">
                    Proses Pinjam
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Sedang Dipinjam -->
    <div class="md:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b bg-gray-50 font-bold text-gray-700">Sedang Dipinjam (Belum Kembali)</div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 border-b">ID TRX</th>
                            <th class="px-4 py-3 border-b">Peminjam</th>
                            <th class="px-4 py-3 border-b">Buku</th>
                            <th class="px-4 py-3 border-b">Tanggal</th>
                            <th class="px-4 py-3 border-b text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Tampilkan data PINJAM yang belum ada di tabel KEMBALI
                        $query = mysqli_query($koneksi, "
                            SELECT p.*, a.nm_anggota, b.judul_buku 
                            FROM pinjam p
                            JOIN anggota a ON p.no_anggota = a.no_anggota
                            JOIN buku b ON p.no_buku = b.no_buku
                            WHERE p.no_trans_pinjam NOT IN (SELECT no_trans_pinjam FROM kembali)
                            ORDER BY p.tgl_pinjam DESC
                        ");

                        if(mysqli_num_rows($query) > 0) {
                            while($data = mysqli_fetch_array($query)){
                        ?>
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900"><?php echo $data['no_trans_pinjam']; ?></td>
                                <td class="px-4 py-3"><?php echo $data['nm_anggota']; ?></td>
                                <td class="px-4 py-3"><?php echo $data['judul_buku']; ?></td>
                                <td class="px-4 py-3"><?php echo date('d-m-Y', strtotime($data['tgl_pinjam'])); ?></td>
                                <td class="px-4 py-3 text-center">
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded">Dipinjam</span>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4'>Tidak ada peminjaman aktif.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan Script JQuery dan Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Terapkan Select2 pada elemen dengan class .select-search
        $('.select-search').select2({
            width: '100%', // Pastikan lebar menyesuaikan container
            language: {
                noResults: function() {
                    return "Data tidak ditemukan";
                }
            }
        });
    });
</script>

<?php include 'footer.php'; ?>