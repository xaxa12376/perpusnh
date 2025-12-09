<?php
// --- HEADER ANTI-CACHE (PENTING) ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include 'koneksi.php';

$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HALAMAN PREVIEW (AMAN)</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 0; background-color: #f3f4f6; }
        
        /* UI Preview (Tidak Dicetak) */
        .preview-header {
            background-color: #be123c; 
            color: white;
            padding: 15px;
            text-align: center;
            border-bottom: 5px solid #fbbf24;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .action-bar {
            text-align: center;
            padding: 15px;
            background-color: white;
            margin: 20px auto;
            max-width: 600px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
        }

        .btn-print {
            background-color: #059669;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-print:hover { background-color: #047857; }

        .btn-close {
            background-color: #4b5563;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin-left: 10px;
        }

        /* Container Kertas Laporan */
        .laporan-container {
            width: 210mm; 
            min-height: 297mm;
            margin: 0 auto 50px auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Styling Tabel & Teks */
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        
        .footer { margin-top: 40px; text-align: right; page-break-inside: avoid; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* Styling Khusus Kartu Anggota */
        .kartu-container { 
            width: 350px; height: 220px; 
            border: 2px solid #000; border-radius: 10px;
            padding: 15px; margin: 20px auto; 
            font-family: 'Courier New', monospace;
            page-break-inside: avoid;
        }

        /* Media Print */
        @media print {
            @page { margin: 10mm; }
            .no-print { display: none !important; }
            body { background-color: white; }
            .laporan-container { box-shadow: none; margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <!-- UI PREVIEW -->
    <div class="no-print">
        <div class="preview-header">
            <h2 style="margin:0"><i class="fas fa-eye"></i> MODE PREVIEW (AMAN)</h2>
            <p style="margin:5px 0 0 0">Data telah dimuat. Silakan periksa sebelum mencetak.</p>
        </div>
        
        <div class="action-bar">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> CETAK LAPORAN
            </button>
            <button class="btn-close" onclick="window.close()">TUTUP</button>
        </div>
    </div>

    <!-- KERTAS LAPORAN -->
    <div class="laporan-container">

        <!-- KOP SURAT (Tampil untuk semua kecuali Kartu Anggota) -->
        <?php if($tipe != 'kartu_anggota') { ?>
        <div class="header">
            <h1>PERPUSTAKAAN UMUM</h1>
            <p>Jl. Contoh No. 123, Kota Simulasi</p>
            <p>Telp: (021) 12345678</p>
        </div>
        <?php } ?>

        <!-- ISI LAPORAN DINAMIS -->
        <?php 
        // 1. DATA BUKU
        if ($tipe == 'buku') { ?>
            <h2 class="text-center">LAPORAN DATA BUKU</h2>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th style="width:10%" class="text-center">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul_buku ASC");
                    while ($d = mysqli_fetch_array($query)) {
                        echo "<tr>
                            <td class='text-center'>$no</td>
                            <td>$d[no_buku]</td>
                            <td>$d[judul_buku]</td>
                            <td>$d[pengarang]</td>
                            <td>$d[penerbit]</td>
                            <td class='text-center'>$d[jumlah_buku]</td>
                        </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

        <?php 
        // 2. DATA ANGGOTA
        } elseif ($tipe == 'anggota') { ?>
            <h2 class="text-center">LAPORAN DATA ANGGOTA</h2>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>ID Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th style="width:10%" class="text-center">L/P</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nm_anggota ASC");
                    while ($d = mysqli_fetch_array($query)) {
                        echo "<tr>
                            <td class='text-center'>$no</td>
                            <td>$d[no_anggota]</td>
                            <td>$d[nm_anggota]</td>
                            <td>$d[kelas]</td>
                            <td class='text-center'>$d[jenis_kel]</td>
                        </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

        <?php 
        // 3. PEMINJAMAN
        } elseif ($tipe == 'peminjaman') { 
            $tgl1 = $_GET['tgl_awal']; $tgl2 = $_GET['tgl_akhir'];
        ?>
            <h2 class="text-center">LAPORAN PEMINJAMAN</h2>
            <p class="text-center">Periode: <?php echo date('d/m/Y', strtotime($tgl1)) . " s/d " . date('d/m/Y', strtotime($tgl2)); ?></p>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q = mysqli_query($koneksi, "SELECT p.*, a.nm_anggota, b.judul_buku FROM pinjam p JOIN anggota a ON p.no_anggota=a.no_anggota JOIN buku b ON p.no_buku=b.no_buku WHERE p.tgl_pinjam BETWEEN '$tgl1' AND '$tgl2' ORDER BY p.tgl_pinjam ASC");
                    while ($d = mysqli_fetch_array($q)) {
                        echo "<tr>
                            <td class='text-center'>$no</td>
                            <td>$d[no_trans_pinjam]</td>
                            <td>".date('d-m-Y', strtotime($d['tgl_pinjam']))."</td>
                            <td>$d[nm_anggota]</td>
                            <td>$d[judul_buku]</td>
                        </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

        <?php 
        // 4. PENGEMBALIAN
        } elseif ($tipe == 'pengembalian') { 
            $tgl1 = $_GET['tgl_awal']; $tgl2 = $_GET['tgl_akhir'];
        ?>
            <h2 class="text-center">LAPORAN PENGEMBALIAN</h2>
            <p class="text-center">Periode: <?php echo date('d/m/Y', strtotime($tgl1)) . " s/d " . date('d/m/Y', strtotime($tgl2)); ?></p>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>ID Kembali</th>
                        <th>Tanggal</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q = mysqli_query($koneksi, "SELECT k.*, a.nm_anggota, b.judul_buku FROM kembali k JOIN anggota a ON k.no_anggota=a.no_anggota JOIN buku b ON k.no_buku=b.no_buku WHERE k.tgl_kembali BETWEEN '$tgl1' AND '$tgl2' ORDER BY k.tgl_kembali ASC");
                    while ($d = mysqli_fetch_array($q)) {
                        echo "<tr>
                            <td class='text-center'>$no</td>
                            <td>$d[no_trans_kembali]</td>
                            <td>".date('d-m-Y', strtotime($d['tgl_kembali']))."</td>
                            <td>$d[nm_anggota]</td>
                            <td>$d[judul_buku]</td>
                        </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

        <?php 
        // 5. DENDA (Opsional jika ingin mencetak khusus denda)
        } elseif ($tipe == 'denda') { 
            $tgl1 = $_GET['tgl_awal']; $tgl2 = $_GET['tgl_akhir'];
        ?>
            <h2 class="text-center">LAPORAN PEMASUKAN DENDA</h2>
            <p class="text-center">Periode: <?php echo date('d/m/Y', strtotime($tgl1)) . " s/d " . date('d/m/Y', strtotime($tgl2)); ?></p>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>No Bukti</th>
                        <th>ID Pinjam</th>
                        <th>ID Kembali</th>
                        <th class="text-right">Jumlah Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1; $total_denda = 0;
                    $q = mysqli_query($koneksi, "SELECT d.*, k.tgl_kembali FROM denda d JOIN kembali k ON d.no_trans_kembali=k.no_trans_kembali WHERE k.tgl_kembali BETWEEN '$tgl1' AND '$tgl2'");
                    while ($d = mysqli_fetch_array($q)) {
                        $total_denda += $d['jumlah_denda'];
                        echo "<tr>
                            <td class='text-center'>$no</td>
                            <td>$d[no_bukti_denda]</td>
                            <td>$d[no_trans_pinjam]</td>
                            <td>$d[no_trans_kembali]</td>
                            <td class='text-right'>Rp ".number_format($d['jumlah_denda'], 0, ',', '.')."</td>
                        </tr>";
                        $no++;
                    }
                    echo "<tr><td colspan='4' class='text-right font-bold'>TOTAL</td><td class='text-right font-bold'>Rp ".number_format($total_denda, 0, ',', '.')."</td></tr>";
                    ?>
                </tbody>
            </table>

        <?php 
        // 6. KARTU ANGGOTA (Tetap Ada jika dibutuhkan)
        } elseif ($tipe == 'kartu_anggota') {
            $id = $_GET['no_anggota'];
            $d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM anggota WHERE no_anggota='$id'"));
        ?>
            <div class="kartu-container">
                <div style="text-align:center; border-bottom:2px double black; padding-bottom:5px; margin-bottom:10px; font-weight:bold;">KARTU ANGGOTA</div>
                <table style="font-size:11px; margin:0;">
                    <tr><td style="border:none; width:70px">No</td><td style="border:none">: <strong><?php echo $d['no_anggota']; ?></strong></td></tr>
                    <tr><td style="border:none">Nama</td><td style="border:none">: <?php echo $d['nm_anggota']; ?></td></tr>
                    <tr><td style="border:none">Kelas</td><td style="border:none">: <?php echo $d['kelas']; ?></td></tr>
                </table>
                <div style="text-align:center; margin-top:10px; border:1px solid #ccc; padding:5px;">[ TEMPAT BARCODE ]</div>
            </div>
        <?php } ?>

        <!-- Footer Tanda Tangan (Hanya utk laporan) -->
        <?php if($tipe != 'kartu_anggota') { ?>
        <div class="footer">
            <p>Kota Simulasi, <?php echo date('d F Y'); ?></p>
            <br><br><br>
            <p>( Petugas Perpustakaan )</p>
        </div>
        <?php } ?>

    </div>

</body>
</html>