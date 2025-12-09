<?php
// File: proses_kembali.php
include 'koneksi.php';

if (isset($_POST['kembalikan'])) {
    $no_pinjam = $_POST['no_trans_pinjam'];
    $no_anggota = $_POST['no_anggota'];
    $no_buku = $_POST['no_buku'];
    
    // Generate ID Kembali & Tanggal
    $no_kembali = "KEM-" . time();
    $tgl_kembali = date('Y-m-d');

    // 1. Hitung Denda (Ambil tgl_pinjam dari database untuk akurasi)
    $cek_pinjam = mysqli_query($koneksi, "SELECT tgl_pinjam FROM pinjam WHERE no_trans_pinjam = '$no_pinjam'");
    $data_pinjam = mysqli_fetch_array($cek_pinjam);
    
    $tgl_p = new DateTime($data_pinjam['tgl_pinjam']);
    $tgl_k = new DateTime($tgl_kembali);
    $jarak = $tgl_p->diff($tgl_k);
    $hari  = $jarak->days;

    $denda = 0;
    if ($hari > 7) {
        $denda = ($hari - 7) * 1000;
    }

    // 2. Simpan ke tabel KEMBALI
    $query_kembali = "INSERT INTO kembali (no_trans_kembali, no_trans_pinjam, no_anggota, no_buku, tgl_kembali) 
                      VALUES ('$no_kembali', '$no_pinjam', '$no_anggota', '$no_buku', '$tgl_kembali')";

    if (mysqli_query($koneksi, $query_kembali)) {
        
        // 3. Simpan Denda (Jika ada)
        if ($denda > 0) {
            $no_bukti = "DND-" . time();
            mysqli_query($koneksi, "INSERT INTO denda VALUES ('$no_bukti', '$no_pinjam', '$no_kembali', '$denda')");
        }

        // 4. Update Stok Buku (Kembalikan stok)
        mysqli_query($koneksi, "UPDATE buku SET jumlah_buku = jumlah_buku + 1 WHERE no_buku = '$no_buku'");

        $msg = "Buku dikembalikan. ";
        if ($denda > 0) $msg .= "Denda: Rp " . number_format($denda);

        echo "<script>alert('$msg'); window.location='pengembalian.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>