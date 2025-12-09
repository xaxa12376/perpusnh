<?php
// File: anggota.php
// Update: Fitur Tab Siswa (Auto ID) & Guru (Input NIPY)

include 'koneksi.php';
include 'header.php';
include 'sidebar.php';

// Logika untuk menampilkan ID Otomatis Calon Anggota (Hanya Preview)
$query_cek = mysqli_query($koneksi, "SELECT max(no_anggota) as max_id FROM anggota WHERE no_anggota LIKE 'A%'");
$data_cek = mysqli_fetch_array($query_cek);
$kode_akhir = $data_cek['max_id'];
$urutan = (int) substr($kode_akhir, 1, 3);
$urutan++;
$id_otomatis = "A" . sprintf("%03s", $urutan);
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Anggota</h1>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <!-- Header Tab -->
    <div class="flex border-b">
        <button onclick="switchTab('siswa')" id="tab-siswa" class="flex-1 py-4 px-6 font-bold text-blue-600 border-b-2 border-blue-600 bg-blue-50 focus:outline-none">
            <i class="fas fa-user-graduate mr-2"></i> Input Data Siswa
        </button>
        <button onclick="switchTab('guru')" id="tab-guru" class="flex-1 py-4 px-6 font-bold text-gray-500 hover:text-blue-600 focus:outline-none">
            <i class="fas fa-chalkboard-teacher mr-2"></i> Input Data Guru
        </button>
    </div>

    <div class="p-8">
        <!-- FORM SISWA -->
        <form id="form-siswa" action="proses_anggota.php" method="POST" class="space-y-4">
            <input type="hidden" name="tipe_anggota" value="siswa">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- No Anggota Otomatis -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">No Anggota (Otomatis)</label>
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-100 text-gray-500 text-sm">
                            <i class="fas fa-id-card"></i>
                        </span>
                        <input type="text" value="<?php echo $id_otomatis; ?>" class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 bg-gray-100 p-2 border text-gray-500 cursor-not-allowed" readonly>
                        
                    </div>
                </div>

                <!-- Nama Siswa -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap Siswa</label>
                    <input type="text" name="nm_anggota" placeholder="Contoh: Ahmad Dahlan" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                </div>

                <!-- Dropdown Kelas MTs -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kelas</label>
                    <select name="kelas" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" required>
                        <option value="">-- Pilih Kelas --</option>
                        <optgroup label="Kelas 7">
                            <option value="7-1">7-1</option><option value="7-2">7-2</option><option value="7-3">7-3</option>
                        </optgroup>
                        <optgroup label="Kelas 8">
                            <option value="8-1">8-1</option><option value="8-2">8-2</option><option value="8-3">8-3</option><option value="8-4">8-4</option>
                        </optgroup>
                        <optgroup label="Kelas 9">
                            <option value="9-1">9-1</option><option value="9-2">9-2</option><option value="9-3">9-3</option><option value="9-4">9-4</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kelamin</label>
                    <div class="flex space-x-4 mt-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kel" value="L" class="form-radio text-blue-600" required>
                            <span class="ml-2">Laki-Laki</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kel" value="P" class="form-radio text-pink-600" required>
                            <span class="ml-2">Perempuan</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t mt-4">
                <button type="submit" name="simpan" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-bold w-full md:w-auto">
                    <i class="fas fa-save mr-2"></i> Simpan Data Siswa
                </button>
            </div>
        </form>

        <!-- FORM GURU (Hidden by default) -->
        <form id="form-guru" action="proses_anggota.php" method="POST" class="space-y-4 hidden">
            <input type="hidden" name="tipe_anggota" value="guru">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- NIPY -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">NIPY (Nomor Induk Pendidik Yayasan)</label>
                    <input type="text" name="nipy" placeholder="Masukkan NIPY (Akan jadi ID Anggota)" class="w-full border p-2 rounded focus:ring-2 focus:ring-green-500 outline-none" required>
                </div>

                <!-- Nama Guru -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap Guru</label>
                    <input type="text" name="nm_anggota" placeholder="Contoh: Budi Santoso, S.Pd" class="w-full border p-2 rounded focus:ring-2 focus:ring-green-500 outline-none" required>
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kelamin</label>
                    <div class="flex space-x-4 mt-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kel" value="L" class="form-radio text-blue-600" required>
                            <span class="ml-2">Laki-Laki</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kel" value="P" class="form-radio text-pink-600" required>
                            <span class="ml-2">Perempuan</span>
                        </label>
                    </div>
                </div>
                
                <!-- Info Tambahan -->
                <div class="flex items-center p-4 bg-green-50 text-green-700 rounded border border-green-200">
                    <i class="fas fa-info-circle text-xl mr-3"></i>
                    <div>
                        <span class="font-bold">Info:</span> Data guru akan otomatis disimpan dengan Status Kelas "Guru".
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t mt-4">
                <button type="submit" name="simpan" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 font-bold w-full md:w-auto">
                    <i class="fas fa-save mr-2"></i> Simpan Data Guru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script Toggle Tab -->
<script>
    function switchTab(tipe) {
        // Reset Style
        document.getElementById('tab-siswa').className = "flex-1 py-4 px-6 font-bold text-gray-500 hover:text-blue-600 focus:outline-none border-b-2 border-transparent";
        document.getElementById('tab-guru').className = "flex-1 py-4 px-6 font-bold text-gray-500 hover:text-blue-600 focus:outline-none border-b-2 border-transparent";
        document.getElementById('form-siswa').classList.add('hidden');
        document.getElementById('form-guru').classList.add('hidden');

        // Set Active
        if(tipe === 'siswa') {
            document.getElementById('tab-siswa').className = "flex-1 py-4 px-6 font-bold text-blue-600 border-b-2 border-blue-600 bg-blue-50 focus:outline-none";
            document.getElementById('form-siswa').classList.remove('hidden');
        } else {
            document.getElementById('tab-guru').className = "flex-1 py-4 px-6 font-bold text-green-600 border-b-2 border-green-600 bg-green-50 focus:outline-none";
            document.getElementById('form-guru').classList.remove('hidden');
        }
    }
</script>

<?php include 'footer.php'; ?>