
<?php
include 'koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama          = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp         = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $instansi      = mysqli_real_escape_string($koneksi, $_POST['instansi']);
    $bidang_tujuan = mysqli_real_escape_string($koneksi, $_POST['bidang_tujuan']);
    $keperluan     = mysqli_real_escape_string($koneksi, $_POST['keperluan']);

    // Validasi Sisi Server (Backend Verification)
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        $pesan = "<div class='alert alert-danger mb-4'>Gagal menyimpan: Nama lengkap hanya boleh berisi huruf dan spasi.</div>";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $no_hp)) {
        $pesan = "<div class='alert alert-danger mb-4'>Gagal menyimpan: Nomor telepon harus berupa angka dan minimal 10 digit.</div>";
    } else {
        $query = "INSERT INTO tamu (nama, no_hp, instansi, bidang_tujuan, keperluan) 
                  VALUES ('$nama', '$no_hp', '$instansi', '$bidang_tujuan', '$keperluan')";

        if (mysqli_query($koneksi, $query)) {
            $pesan = "<div class='alert alert-custom-success mb-4'>✓ Data berhasil disimpan. Terima kasih telah mengisi buku tamu!</div>";
        } else {
            $pesan = "<div class='alert alert-danger mb-4'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital - Mal Pelayan Publik Kabupaten Banyuasin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar Atas Pilihan Mode -->
<nav class="navbar navbar-expand-lg text-white" style="background-color: #7F1D1D;">
    <div class="container">
        <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2" href="index.php">
            <img src="logo.png" alt="Logo" style="height: 30px;">
            Buku Tamu Mal Pelayan Publik Kabupaten Banyuasin
        </a>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-danger btn-sm fw-bold">Isi Buku Tamu</a>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login Admin</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            
            <div class="card card-custom shadow-sm">
                <div class="card-header card-header-custom p-4 text-center">
                    <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                        <img src="logo.png" alt="Logo Kabupaten Banyuasin" class="logo-instansi">
                    </div>
                    <div class="judul-aplikasi">BUKU TAMU DIGITAL</div>
                    <div class="subjudul-aplikasi">Mal Pelayanan Publik</div>
                    <div class="subjudul-aplikasi">Kabupaten Banyuasin</div>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    <?php if ($pesan != "") echo $pesan; ?>

                    <form id="formBukuTamu" action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label form-label-custom">Nama Lengkap</label>
                            <input 
                                type="text" 
                                id="nama"
                                name="nama" 
                                class="form-control form-control-custom" 
                                placeholder="Masukkan nama lengkap" 
                                required
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">No. Telepon / WhatsApp</label>
                            <input 
                                type="tel" 
                                id="no_hp"
                                name="no_hp" 
                                class="form-control form-control-custom" 
                                placeholder="08xxxxxxxxxx" 
                                maxlength="15"
                                required
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Instansi / Asal</label>
                            <input type="text" name="instansi" class="form-control form-control-custom" placeholder="Contoh: Masyarakat Umum / PT. ABC" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Tujuan / Loket Layanan</label>
                            <select name="bidang_tujuan" class="form-select form-select-custom" required>
                                <option value="">-- Pilih Tujuan / Loket Layanan --</option>
                                <option value="PTSP PBG dan SLF">PTSP PBG dan SLF</option>
                                <option value="Bapenda 1">Bapenda 1</option>
                                <option value="BPJS Kesehatan">BPJS Kesehatan</option>
                                <option value="BPN/ATR">BPN/ATR</option>
                                <option value="Dinas Lingkungan Hidup Banyuasin">Dinas Lingkungan Hidup Banyuasin</option>
                                <option value="PTSP Nakes">PTSP Nakes</option>
                                <option value="Bapenda 2">Bapenda 2</option>
                                <option value="Dinas Sosial Kab.banyuasin">Dinas Sosial Kab.banyuasin</option>
                                <option value="Polres Banyuasin">Polres Banyuasin</option>
                                <option value="Counter 22">Counter 22</option>
                                <option value="PTSP Jasa Usaha">PTSP Jasa Usaha</option>
                                <option value="PDAM">PDAM</option>
                                <option value="Pengadilan Agama Pangkalan Balai">Pengadilan Agama Pangkalan Balai</option>
                                <option value="Khusus Disabilitas">Khusus Disabilitas</option>
                                <option value="Counter 23">Counter 23</option>
                                <option value="Pengadilan Negeri Pangkalan Balai">Pengadilan Negeri Pangkalan Balai</option>
                                <option value="PLN">PLN</option>
                                <option value="KP2KP">KP2KP</option>
                                <option value="Dinas PUPR Banyuasin">Dinas PUPR Banyuasin</option>
                                <option value="Dinas Kesehatan Banyuasin">Dinas Kesehatan Banyuasin</option>
                                <option value="Dukcapil">Dukcapil</option>
                                <option value="BPJS Ketenagakerjaan">BPJS Ketenagakerjaan</option>
                                <option value="Kejaksaan Negeri Banyuasin">Kejaksaan Negeri Banyuasin</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-custom">Keperluan / Alasan Kunjungan</label>
                            <textarea name="keperluan" class="form-control form-control-custom" rows="3" placeholder="Jelaskan keperluan Anda..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-simpan w-100">SIMPAN DATA TAMU</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('formBukuTamu').addEventListener('submit', function(e) {
    const nama = document.getElementById('nama').value.trim();
    const noHp = document.getElementById('no_hp').value.trim();

    // Validasi Nama Lengkap
    const regexNama = /^[a-zA-Z\s]+$/;
    if (!regexNama.test(nama)) {
        alert('Nama lengkap hanya boleh menggunakan huruf dan spasi!');
        e.preventDefault();
        return;
    }

    // Validasi Minimal 10 Digit No Telepon
    if (noHp.length < 10) {
        alert('Nomor telepon/WhatsApp minimal harus 10 digit angka!');
        e.preventDefault();
        return;
    }
});
</script>

</body>
</html>

```