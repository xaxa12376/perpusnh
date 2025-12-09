<?php
// File: proses_buku.php
include 'koneksi.php';

// 1. PROSES TAMBAH BUKU
if (isset($_POST['simpan'])) {
    $no        = $_POST['no_buku'];
    $kategori  = $_POST['kategori']; // Tangkap input kategori
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul_buku']);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
    $penerbit  = mysqli_real_escape_string($koneksi, $_POST['penerbit']); // Tangkap input penerbit
    $stok      = $_POST['jumlah_buku'];
    $status    = ($stok > 0) ? 'Tersedia' : 'Kosong';

    // Query Insert Lengkap (Menambahkan kolom penerbit dan kategori)
    $query = "INSERT INTO buku (no_buku, judul_buku, pengarang, penerbit, jumlah_buku, status, kategori) 
              VALUES ('$no', '$judul', '$pengarang', '$penerbit', '$stok', '$status', '$kategori')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Buku berhasil disimpan! Kode: $no'); window.location='buku.php';</script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}

// 2. PROSES HAPUS BUKU
elseif (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM buku WHERE no_buku = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Buku berhasil dihapus!'); window.location='buku.php';</script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
}
?>