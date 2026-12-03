document.addEventListener('DOMContentLoaded', () => {
  const profileLink = document.querySelector('[data-profile-link]');

if (profileLink) {
        try {
            const profile = JSON.parse(localStorage.getItem('moorasa-user-profile')) || {};

            // Cek apakah profil benar-benar lengkap (true)
            if (profile.complete === true) {
                profileLink.href = '../profile/html/profile.php';
            } else {
                // Jika belum lengkap, arahkan ke halaman lengkapi profil
                profileLink.href = '../profile/html/lengkapi-profil.php'; // Sesuaikan dengan file HTML/PHP lengkapi profil Anda
            }
        } catch {
            // Jika terjadi error / data kosong, arahkan ke lengkapi profil
            profileLink.href = '../profile/html/lengkapi-profile';
        }
    }

  const dashboard = document.getElementById('dashboard');
  const touchOverlay = document.getElementById('touch-overlay');
  const motivationModal = document.getElementById('motivation-modal');
  const closeBtn = document.getElementById('close-btn');

  // =========================================================
  // MODE PENGEMBANGAN (ALWAYS SHOW ON REFRESH)
  // =========================================================
  
  // 1. Saat baru dimuat/refresh: Paksa dashboard blur & aktifkan overlay sentuhan
  dashboard.classList.add('blurred');
  touchOverlay.classList.remove('hidden');
  motivationModal.classList.add('hidden');

  // 2. Sentuhan Pertama: Hilangkan overlay & tampilkan pop-up motivasi
  touchOverlay.addEventListener('click', () => {
    touchOverlay.classList.add('hidden');
    motivationModal.classList.remove('hidden');
  });

  // 3. Klik Tombol [X]: Sembunyikan pop-up & buka blur dashboard
  closeBtn.addEventListener('click', () => {
    motivationModal.classList.add('hidden');
    dashboard.classList.remove('blurred');
  });
  
});
