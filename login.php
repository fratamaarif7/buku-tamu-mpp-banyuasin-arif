<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung lempar ke halaman admin
if (isset($_SESSION['login'])) {
    header("Location: admin.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek username dan password langsung ke database
    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $row['username'];
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Buku Tamu MPP Banyuasin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar Menu Atas -->
<nav class="navbar navbar-expand-lg text-white" style="background-color: #7F1D1D;">
    <div class="container">
        <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2" href="index.php">
            <img src="logo.png" alt="Logo" style="height: 30px;">
            Buku Tamu MPP Banyuasin
        </a>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm">Isi Buku Tamu</a>
            <a href="login.php" class="btn btn-danger btn-sm fw-bold">Login Admin</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-custom shadow-sm">
                <div class="card-header card-header-custom p-4 text-center">
                    <div class="judul-aplikasi">LOGIN ADMIN</div>
                    <div class="subjudul-aplikasi">Khusus Pegawai / Petugas MPP</div>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($error != "") : ?>
                        <div class="alert alert-danger py-2"><?= $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label form-label-custom">Username</label>
                            <input type="text" name="username" class="form-control form-control-custom" placeholder="Masukkan username" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label form-label-custom">Password</label>
                            <input type="password" name="password" class="form-control form-control-custom" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-simpan w-100">MASUK KE DASHBOARD</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>