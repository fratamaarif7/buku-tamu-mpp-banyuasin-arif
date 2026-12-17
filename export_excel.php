<?php
session_start();
include 'koneksi.php';

// Proteksi session admin
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Logika Filter Tanggal (Menyesuaikan dengan yang dipilih admin di admin.php)
$tgl_mulai   = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';

if ($tgl_mulai != '' && $tgl_selesai != '') {
    $query = "SELECT * FROM tamu 
              WHERE DATE(created_at) BETWEEN '$tgl_mulai' AND '$tgl_selesai' 
              ORDER BY id DESC";
    $filename = "Rekap_Tamu_MPP_Banyuasin_" . $tgl_mulai . "_sd_" . $tgl_selesai . ".xls";
} else {
    $query = "SELECT * FROM tamu ORDER BY id DESC";
    $filename = "Rekap_Tamu_MPP_Banyuasin_Semua_Data.xls";
}

$result = mysqli_query($koneksi, $query);

// Header HTTP untuk memaksa unduh file Excel
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export Excel Buku Tamu MPP Banyuasin</title>
    <style>
        body { font-family: sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #7F1D1D; color: #ffffff; font-weight: bold; }
    </style>
</head>
<body>

    <h3 style="text-align: center; margin-bottom: 5px;">REKAP DATA TAMU DIGITAL</h3>
    <h4 style="text-align: center; margin-top: 0;">MAL PELAYANAN PUBLIK KABUPATEN BANYUASIN</h4>
    <?php if ($tgl_mulai != '' && $tgl_selesai != '') : ?>
        <p style="text-align: center;">Periode: <?= date('d/m/Y', strtotime($tgl_mulai)); ?> s/d <?= date('d/m/Y', strtotime($tgl_selesai)); ?></p>
    <?php endif; ?>
    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal & Jam</th>
                <th>Nama Lengkap</th>
                <th>No. HP</th>
                <th>Instansi / Asal</th>
                <th>Loket Tujuan</th>
                <th>Keperluan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) : 
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>'<?= date('d/m/Y H:i', strtotime($row['created_at'])); ?> WIB</td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td>'<?= htmlspecialchars($row['no_hp']); ?></td>
                <td><?= htmlspecialchars($row['instansi']); ?></td>
                <td><?= htmlspecialchars($row['bidang_tujuan']); ?></td>
                <td><?= htmlspecialchars($row['keperluan']); ?></td>
            </tr>
            <?php 
                endwhile;
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Tidak ada data tamu.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>