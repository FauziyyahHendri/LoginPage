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