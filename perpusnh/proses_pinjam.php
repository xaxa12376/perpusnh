<?php
// File: proses_pinjam.php
include 'koneksi.php';

if (isset($_POST['pinjam'])) {
    $no_trans = $_POST['no_trans_pinjam'];
    $anggota  = $_POST['no_anggota'];
    $buku     = $_POST['no_buku'];
    $tgl      = $_POST['tgl_pinjam'];

    // 1. Simpan Transaksi
    $insert = "INSERT INTO pinjam (no_trans_pinjam, no_anggota, no_buku, tgl_pinjam) 
               VALUES ('$no_trans', '$anggota', '$buku', '$tgl')";

    if (mysqli_query($koneksi, $insert)) {
        // 2. Kurangi Stok Buku
        mysqli_query($koneksi, "UPDATE buku SET jumlah_buku = jumlah_buku - 1 WHERE no_buku = '$buku'");
        
        echo "<script>alert('Peminjaman Berhasil!'); window.location='peminjaman.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>