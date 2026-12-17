<?php
session_start();
include 'koneksi.php';

// Proteksi: Jika belum login, lempar ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Logika Filter Tanggal
$tgl_mulai   = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';

if ($tgl_mulai != '' && $tgl_selesai != '') {
    // Jika admin memilih rentang tanggal
    $query = "SELECT * FROM tamu 
              WHERE DATE(created_at) BETWEEN '$tgl_mulai' AND '$tgl_selesai' 
              ORDER BY id DESC";
} else {
    // Tampilkan semua data jika tidak disaring
    $query = "SELECT * FROM tamu ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Data Tamu - MPP Banyuasin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Sembunyikan elemen navigasi dan tombol saat dicetak/PDF */
        @media print {
            .btn-cetak, .header-admin-action, .navbar, .card-filter {
                display: none !important;
            }
            .card-custom {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</head>
<body>

<!-- Navbar Admin -->
<nav class="navbar navbar-expand-lg text-white" style="background-color: #7F1D1D;">
    <div class="container">
        <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2" href="admin.php">
            <img src="logo.png" alt="Logo" style="height: 30px;">
            Dashboard Admin - MPP Banyuasin
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">Halo, <b><?= $_SESSION['username']; ?></b></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    
    <!-- Card Filter Tanggal (Tidak akan ikut ter-print) -->
    <div class="card shadow-sm border-0 mb-4 card-filter">
        <div class="card-body p-3 bg-white rounded">
            <form action="" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label form-label-custom mb-1">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control form-control-custom" value="<?= $tgl_mulai; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label form-label-custom mb-1">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control form-control-custom" value="<?= $tgl_selesai; ?>" required>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-simpan w-100">🔍 Filter Data</button>
                    <?php if ($tgl_mulai != '' || $tgl_selesai != '') : ?>
                        <a href="admin.php" class="btn btn-secondary px-3">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Card Data Tamu -->
    <div class="card card-custom shadow-sm mb-4">
        <div class="card-header card-header-custom p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="logo.png" alt="Logo Kabupaten Banyuasin" class="logo-instansi">
                    <div>
                        <div class="judul-aplikasi">REKAP DATA TAMU DIGITAL</div>
                        <div class="subjudul-aplikasi">
                            Mal Pelayanan Publik Kab. Banyuasin
                            <?php if ($tgl_mulai != '' && $tgl_selesai != '') : ?>
                                <br><small class="text-warning">Periode: <?= date('d/m/Y', strtotime($tgl_mulai)); ?> s/d <?= date('d/m/Y', strtotime($tgl_selesai)); ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="header-admin-action d-flex gap-2">
    <a href="export_excel.php?tgl_mulai=<?= $tgl_mulai; ?>&tgl_selesai=<?= $tgl_selesai; ?>" class="btn btn-success px-4 font-weight-bold">
        📊 Export Excel
    </a>
    <button onclick="window.print()" class="btn btn-secondary px-3" title="Cetak langsung lewat printer">
        🖨️ Cetak
    </button>
</div>
        
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead style="background-color: #7F1D1D; color: white;">
                        <tr>
                            <th class="py-3 px-3">No</th>
                            <th class="py-3">Tanggal & Jam</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">No. HP</th>
                            <th class="py-3">Instansi / Asal</th>
                            <th class="py-3">Loket Tujuan</th>
                            <th class="py-3">Keperluan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) : 
                        ?>
                        <tr>
                            <td class="fw-bold px-3"><?= $no++; ?></td>
                            <td>
                                <small class="text-muted">
                                    <?= date('d/m/Y', strtotime($row['created_at'])); ?><br>
                                    <b><?= date('H:i', strtotime($row['created_at'])); ?> WIB</b>
                                </small>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['no_hp']); ?></td>
                            <td><?= htmlspecialchars($row['instansi']); ?></td>
                            <td>
                                <span class="badge" style="background-color: #FEF2F2; color: #7F1D1D; border: 1px solid #FECACA;">
                                    <?= htmlspecialchars($row['bidang_tujuan']); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['keperluan']); ?></td>
                        </tr>
                        <?php 
                            endwhile;
                        } else {
                            echo "<tr><td colspan='7' class='text-center py-4 text-muted'>Tidak ada data tamu pada tanggal tersebut.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

</body>
</html>