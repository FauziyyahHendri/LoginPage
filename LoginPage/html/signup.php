<?php

session_start();

// KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db = "moorasa_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$pesan = "";

// PROSES SIGNUP
if (isset($_POST['daftar'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_pass'];

    // 1. Cek password
    if ($password !== $confirm_password) {

        $pesan = "Konfirmasi password tidak sesuai.";

    } else {

        // 2. Cek email apakah sudah terdaftar
        $query = "SELECT id FROM login WHERE email = ?";

        $stmt = mysqli_prepare($koneksi, $query);

        if (!$stmt) {
            die("Query gagal: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $pesan = "Email sudah terdaftar.";

        } else {

            mysqli_stmt_close($stmt);

            // 3. Hash password
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // 4. Simpan ke tabel login
            $query = "INSERT INTO login (email, password, role)
                      VALUES (?, ?, 'Pengguna')";

            $stmt = mysqli_prepare($koneksi, $query);

            if (!$stmt) {
                die("Query gagal: " . mysqli_error($koneksi));
            }

            mysqli_stmt_bind_param(
                $stmt,
                "ss",
                $email,
                $password_hash
            );

            // 5. Jalankan INSERT
            if (mysqli_stmt_execute($stmt)) {

                // 6. Buat session pengguna
                $_SESSION['user_id'] = mysqli_insert_id($koneksi);
                $_SESSION['email'] = $email;
                $_SESSION['role'] = 'Pengguna';

                mysqli_stmt_close($stmt);

                // 7. Langsung ke dashboard
                header("Location: ../../motivation page/html/dashboard.html");
                exit();

            } else {

                $pesan = "Pendaftaran gagal: " .
                         mysqli_stmt_error($stmt);

            }

        }

        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
    }


    // Cek apakah email sudah terdaftar
    $query = "SELECT * FROM login WHERE email = ?";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);



    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);


    // Masukkan data ke database
    $query = "INSERT INTO login (email, password, role)
              VALUES (?, ?, 'Pengguna')";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $email,
        $password_hash
    );

    header("Location:../../motivation page/html/dashboard.html");

}

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moorasa - Sign Up</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="../css/signup.css">
    <!-- Akhir link css -->

    <!-- Link Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Akhir Link Bootstrap -->

    <!--link font judul-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <!-- AKhir Link Fint Judul -->

    <!--link font body-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <!-- Akhir Link Font Body -->

</head>
<body>

    <!-- Main Header -->
    <div class="phone-canvas">

        <!-- Sub Header -->
        <span class="logo-text">MooRasa</span>

            <div class="">
                <img src="../img/logo.png" class="logo" alt="Moorasa Icon">
            </div>

        <span class="form-label-custom">Buat Akun Anda</span>

        <form action="signup.php" method="POST">

            <div class="input-wrapper">
                <label for="email">Masukkan Email Anda</label>
                <input type="email" name="email" class="form-control" placeholder="Email" >
            </div>

            <div class="input-wrapper">
                <label for="password">Buat Kata Sandi Anda</label>
                <input type="password" name="password" class="form-control" placeholder="Password" >
            </div>

            <div class="input-wrapper">
                <label for="password">Konfirmasi Kata Sandi Anda</label>
                <input type="password" name="confirm_pass" class="form-control" placeholder="Confirm Password" >
            </div>

            <button type="submit" name="daftar" class="btn-card btn-custom btn-signup"> Buat Akun</button>

        </form>

        <p class="footer-link">
            Sudah memiliki Akun? <a href="login.html">Masuk</a>
        </p>
        <!-- Akhir Sub Header -->


    </div>
    <!-- Main Header -->

</body>
</html>