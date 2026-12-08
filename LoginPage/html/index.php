<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moorasa Web</title>

    <!-- Lnik CSS -->
    <link rel="stylesheet" href="../css/welcome.css">
    <!-- Akhir Link CSS -->

    <!--link bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Akhir Link Bootstrap -->

    <!--link font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Akhir Link Font -->

    <!-- Link Title font -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <!-- Akhir Link Tittle Font -->

    <!--link font body-->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <!-- Akhir Link Font Body -->
    
</head>
<body>

    <!-- Main Header -->
    <div class="phone-canvas">
        
        <!-- Sub Header -->
        <div id="splash-screen">
            <img src="../img/logo.png" class="illustration" alt="logo">
            <span class="logo-text">MooRasa</span>
        </div>

        <div id="welcome-screen">
            <img src="../img/logo.png" class="illustration" >
            <h1 class="logo-text" style="font-size: 2rem; margin-bottom: 30px;">MooRasa</h1>

            <div class="btn-card">
                <button class="btn-custom btn-login">
                <a href="../html/login.php ?role=Pengguna">
                    Pengguna
                </a>
                
                <button class="btn-custom btn-signup"> 
                <a href="../html/login.php?role=Psikolog">
                Psikolog
                </a>

            </div>
           
        </div>
        <!-- Akhir Sub Header -->

    </div>
    <!-- Akhir Main Header -->

<script>
    // Logika Transisi Sederhana
    window.onload = () => {
        const splash = document.getElementById('splash-screen');
        const welcome = document.getElementById('welcome-screen');

        // Tampilkan Splash selama 2 detik, lalu pindah ke Welcome Screen
        setTimeout(() => {
            splash.classList.add('hidden');
            welcome.classList.add('visible');
        }, 2000);
    };
</script>

</body>
</html>