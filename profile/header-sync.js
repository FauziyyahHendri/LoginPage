// BARU: menyamakan foto profil pada setiap header dari localStorage.
(() => {
  const profileKey = 'moorasa-user-profile';

  try {
    const profile = JSON.parse(localStorage.getItem(profileKey)) || {};

    if (!profile.avatar) return;

    document.querySelectorAll('[data-header-profile-avatar]').forEach((image) => {
      image.src = profile.avatar;
    });
  } catch {
    // Gunakan foto bawaan apabila data profil belum tersedia atau tidak valid.
  }
})();
