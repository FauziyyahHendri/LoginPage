<?php

session_start();
include '../../database/connect.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Cari user berdasarkan email DAN role
    $query = "SELECT * FROM login WHERE email = ? AND role = ?";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param($stmt, "ss", $email, $role);

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($hasil) == 1) {

        $user = mysqli_fetch_assoc($hasil);

        // Cek password
        if (password_verify($password, $user['password'])) {

            // Login berhasil
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../../motivation page/html/dashboard.html");
            exit();

        } else {

            echo "Password salah.";

        }

    } else {

        echo "Email atau role tidak sesuai.";

    }
}
?>




<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moorasa - Login</title>

    <!-- Link Bootstrop -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Akhir Link Bootstrap -->

    <!-- Link CSS -->
    <link rel="stylesheet" href="../css/login.css">
    <!-- Akhir Link CSS -->

    <!--link font judul-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <!-- Akhir Link Font Judul -->

    <!--link font body-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <!-- Akhir Link FOnt Body -->

</head>
<body>

    <!-- Body Fotur Login -->
    <div class="phone-canvas">

        <!-- Main Header -->
        <span class="logo-text">MooRasa</span>

            <div class="">
                <img src="../img/logo.png" alt="illustration" class="logo">
            </div>

        <span class="form-label-custom">Masuk Ke Akun Anda</span>
        <!-- Akhir Main Header -->

        <!-- Sub Header -->
        <form action="../../motivation page/html/dashboard.html" method="$_POST">

            <input type="hidden" name="role" id="role">

            <div class="input-wrapper">
                <label for="email">Masukkan Email Anda</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="input-wrapper">
                <label for="password">Masukkan Kata Sandi Anda</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Kata Sandi" required>
            </div>

            <button type="submit" name="login" class="btn-card btn-custom btn-login">
                Masuk
            </button>

            <div class="footer-link">
            Tidak memiliki akun? <a href="signup.php">Buat Akun</a>

            </div>

        </form>
        <!-- Akhir Sub Header -->
    
    </div>
    <!-- Akhir Main Header -->

    <!-- Script JS -->
    <script>
        const params = new URLSearchParams(window.location.search);
        const role = params.get('role');

        document.getElementById('role').value = role;
    </script>
    <!-- Akhir Script JS -->

    <!-- Link JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Akhir Link JS -->

</body>
</html>