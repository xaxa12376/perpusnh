<?php
// File: buku.php
include 'koneksi.php';
include 'header.php';
include 'sidebar.php';
?>

<!-- Tambahkan JQuery untuk fitur otomatis -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Data Buku</h1>
</div>

<!-- Form Tambah Buku -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="font-bold mb-4 border-b pb-2">Tambah Buku Baru</h3>
    <form action="proses_buku.php" method="POST" class="space-y-4">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- 1. Pilih Kategori Dulu -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori Buku</label>
                <select name="kategori" id="pilih_kategori" class="w-full border p-2 rounded bg-blue-50 focus:ring-2 focus:ring-blue-500" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Agama">Buku Agama</option>
                    <option value="Pelajaran Umum">Buku Pelajaran Umum</option>
                    <option value="Buku Cerita">Buku Cerita / Novel</option>
                    <option value="Buku Umum">Buku Umum</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- 2. Kode Buku Muncul Otomatis -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kode Buku (Otomatis)</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-100 text-gray-500 text-sm">
                        <i class="fas fa-barcode"></i>
                    </span>
                    <input type="text" name="no_buku" id="no_buku" placeholder="Pilih kategori dulu..." class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 bg-gray-100 p-2 border font-bold text-gray-600" readonly required>
                </div>
            </div>

            <!-- Input Lainnya -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Judul Buku</label>
                <input type="text" name="judul_buku" placeholder="Judul Lengkap" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Pengarang</label>
                <input type="text" name="pengarang" placeholder="Nama Pengarang" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Penerbit</label>
                <input type="text" name="penerbit" placeholder="Nama Penerbit" class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Stok Jumlah</label>
                <input type="number" name="jumlah_buku" placeholder="0" class="w-full border p-2 rounded" required>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" name="simpan" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-bold">
                <i class="fas fa-save mr-2"></i> Simpan Buku
            </button>
        </div>
    </form>
</div>

<!-- Tabel Data Buku -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full text-sm text-left text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-100">
            <tr>
                <th class="px-6 py-3">Kode</th>
                <th class="px-6 py-3">Kategori</th>
                <th class="px-6 py-3">Judul Buku</th>
                <th class="px-6 py-3">Pengarang</th>
                <th class="px-6 py-3 text-center">Stok</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY no_buku DESC");
            if(mysqli_num_rows($query) > 0){
                while($data = mysqli_fetch_array($query)){
            ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900"><?php echo $data['no_buku']; ?></td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                            <?php echo isset($data['kategori']) ? $data['kategori'] : '-'; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold"><?php echo $data['judul_buku']; ?></td>
                    <td class="px-6 py-4"><?php echo $data['pengarang']; ?></td>
                    <td class="px-6 py-4 text-center"><?php echo $data['jumlah_buku']; ?></td>
                    <td class="px-6 py-4 text-center">
                        <a href="proses_buku.php?hapus=<?php echo $data['no_buku']; ?>" onclick="return confirm('Hapus buku ini?')" class="text-red-600 hover:text-red-900">
                           <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' class='text-center py-4'>Belum ada data buku</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- SCRIPT AJAX: Mengambil Kode Otomatis -->
<script>
$(document).ready(function() {
    $('#pilih_kategori').change(function() {
        var kategori = $(this).val();
        
        if(kategori != '') {
            // Tampilkan loading
            $('#no_buku').val('Generating...');
            
            // Panggil file PHP penghitung
            $.ajax({
                url: 'get_kode_buku.php',
                method: 'POST',
                data: {kategori: kategori},
                success: function(data) {
                    $('#no_buku').val(data); // Isi kotak input dengan kode hasil
                }
            });
        } else {
            $('#no_buku').val('');
        }
    });
});
</script>

<?php include 'footer.php'; ?>