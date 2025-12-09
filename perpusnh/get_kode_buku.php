<?php
// File: get_kode_buku.php
include 'koneksi.php';

if (isset($_POST['kategori'])) {
    $kategori = $_POST['kategori'];
    $prefix = "UMM"; // Default Umum

    // 1. Tentukan Prefix Berdasarkan Kategori
    switch ($kategori) {
        case 'Agama':
            $prefix = "AGM";
            break;
        case 'Pelajaran Umum':
            $prefix = "PLJ";
            break;
        case 'Buku Cerita':
            $prefix = "CRT";
            break;
        case 'Buku Umum':
            $prefix = "UMM";
            break;
        case 'Lainnya':
            $prefix = "LNN";
            break;
    }

    // 2. Cari Kode Terakhir di Database berdasarkan Prefix
    // Contoh: Cari yang depannya 'AGM'
    $query = mysqli_query($koneksi, "SELECT max(no_buku) as max_id FROM buku WHERE no_buku LIKE '$prefix%'");
    $data = mysqli_fetch_array($query);
    $kode_terakhir = $data['max_id'];

    // 3. Generate Nomor Berikutnya
    // Jika AGM005, ambil 005 -> tambah 1 -> 006 -> gabung jadi AGM006
    $urutan = (int) substr($kode_terakhir, 3, 3);
    $urutan++;
    
    $kode_baru = $prefix . sprintf("%03s", $urutan);

    echo $kode_baru;
}
?>