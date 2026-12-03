<?php
session_start();
include '../../database/connect.php';

$user_id = $_SESSION['user_id'];

// PROSES SIMPAN PROFIL
if (isset($_POST['simpan'])) {

    $no_hp = $_POST['no_hp'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenkel = $_POST['jenkel'];
    $bio = $_POST['bio'];

    $insert = mysqli_query($koneksi, "
        INSERT INTO profile
        (user_id, no_hp, tanggal_lahir, jenkel, bio)
        VALUES
        ('$user_id', '$no_hp', '$tanggal_lahir', '$jenkel', '$bio')
    ");

    if ($insert) {
        echo "<script>
            alert('Profil berhasil disimpan!');
            window.location.href='lengkapi-profile.php';
        </script>";
        exit;
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}

$query = mysqli_query($koneksi, "
    SELECT login.email,
           profile.no_hp,
           profile.tanggal_lahir,
           profile.jenkel,
           profile.bio
    FROM login
    LEFT JOIN profile
    ON login.id = profile.user_id
    WHERE login.id = '$user_id'
");

$data = mysqli_fetch_assoc($query);
?>





<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MooRasa - Profil Pengguna</title>
  <link rel="stylesheet" href="../../bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../motivation%20page/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <main class="mobile-container profile-app">
    <header class="profile-header">
      <a class="profile-brand" href="../../motivation%20page/html/dashboard.html">
        <img src="../../design-assets/logo_besar.png" alt="">
        <span>MooRasa</span>
      </a>
      <h1>Profil Pengguna</h1>
      <a class="menu-button" href="menu-profile.html" aria-label="Buka menu profil">
        <img src="../../design-assets/menu-bar 1.png" alt="">
      </a>
    </header>

    <section class="profile-detail">
      <a class="profile-back" href="../../motivation%20page/html/dashboard.html" aria-label="Kembali">
        <img src="../../design-assets/arrow.png" alt="">
      </a>
      <div class="profile-photo detail-photo">
        <img src="../../design-assets/profil.jpg" alt="Foto profil">
      </div>
      <h2 id="display-name">Pengguna MooRasa</h2>
      <p id="display-email">-</p>
      <div class="profile-info">
        <div><span>Nama Pengguna</span><p id="info-name">-</p></div>
        <div><span>Email</span><p id="info-email">-</p></div>
        <div><span>No. Hp</span><p id="info-phone">-</p></div>
        <div><span>Tanggal Lahir</span><p id="info-birthdate">-</p></div>
        <div><span>Jenis Kelamin</span><p id="info-gender">-</p></div>
        <div><span>Bio</span><p id="info-bio">-</p></div>

      </div>
      <a class="profile-edit" href="lengkapi-profile.php">Edit Profil</a>
    </section>
  </main>
  <script src="../script.js"></script>
</body>
</html>