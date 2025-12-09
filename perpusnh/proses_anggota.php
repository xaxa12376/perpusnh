<?php
// File: proses_anggota.php
include 'koneksi.php';

// 1. PROSES SIMPAN
if (isset($_POST['simpan'])) {
    
    // Ambil data umum
    $tipe = $_POST['tipe_anggota'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nm_anggota']);
    $jk   = $_POST['jenis_kel'];

    // LOGIKA PEMISAH SISWA vs GURU
    if ($tipe == 'siswa') {
        // --- JIKA SISWA: GENERATE NOMOR ANGGOTA OTOMATIS ---
        
        // 1. Cari kode terakhir di database (misal A005)
        $query_cek = mysqli_query($koneksi, "SELECT max(no_anggota) as max_id FROM anggota WHERE no_anggota LIKE 'A%'");
        $data_cek  = mysqli_fetch_array($query_cek);
        $kode_akhir = $data_cek['max_id'];
        
        // 2. Ambil angkanya saja dan tambah 1
        $urutan = (int) substr($kode_akhir, 1, 3);
        $urutan++;
        
        // 3. Bentuk kode baru (misal A006)
        $no_anggota = "A" . sprintf("%03s", $urutan);
        
        // 4. Ambil kelas dari dropdown
        $kelas = $_POST['kelas']; 
        
    } else {
        // --- JIKA GURU: AMBIL DARI INPUT NIPY ---
        
        $no_anggota = mysqli_real_escape_string($koneksi, $_POST['nipy']);
        $kelas = "Guru"; // Kelas otomatis diisi 'Guru'
        
        // Cek apakah NIPY/ID sudah ada sebelumnya?
        $cek_duplikat = mysqli_query($koneksi, "SELECT * FROM anggota WHERE no_anggota = '$no_anggota'");
        if (mysqli_num_rows($cek_duplikat) > 0) {
            echo "<script>alert('Gagal! ID/NIPY $no_anggota sudah terdaftar.'); window.location='anggota.php';</script>";
            exit;
        }
    }

    // Query Simpan ke Database
    $query = "INSERT INTO anggota (no_anggota, nm_anggota, kelas, jenis_kel) VALUES ('$no_anggota', '$nama', '$kelas', '$jk')";

    if (mysqli_query($koneksi, $query)) {
        // Berhasil
        echo "<script>alert('Data berhasil disimpan! ID Anggota: $no_anggota'); window.location='laporan.php?view=anggota';</script>";
    } else {
        // Gagal
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }

// 2. PROSES HAPUS
} elseif (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Hapus data anggota
    $query = "DELETE FROM anggota WHERE no_anggota = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        // Kembali ke halaman laporan anggota
        echo "<script>alert('Data berhasil dihapus!'); window.location='laporan.php?view=anggota';</script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
}
?>