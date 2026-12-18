(() => {
  const profileKey = 'moorasa-user-profile';

  const readProfile = () => {
    try {
      return JSON.parse(localStorage.getItem(profileKey)) || {};
    } catch {
      return {};
    }
  };

  const writeProfile = (profile) => {
    localStorage.setItem(profileKey, JSON.stringify(profile));
  };

  // BARU: tampilkan foto profil yang tersimpan pada seluruh halaman Profile.
  const applyProfileAvatar = (avatar) => {
    if (!avatar) return;

    document.querySelectorAll('[data-profile-avatar]').forEach((image) => {
      image.src = avatar;
    });
  };

  const profileForm = document.getElementById('profile-form');

  if (profileForm) {
    const nameInput = document.getElementById('profile-name');
    const emailInput = document.getElementById('profile-email');
    const phoneInput = document.getElementById('profile-phone');
    const birthdateInput = document.getElementById('profile-birthdate');
    const genderInput = document.getElementById('profile-gender');
    const bioInput = document.getElementById('profile-bio');
    const saveButton = document.getElementById('profile-save');
    // BARU: input gambar tersembunyi untuk foto profil.
    const avatarInput = document.getElementById('profile-avatar-input');
    const avatarArea = document.querySelector('.profile-photo-edit');
    const avatarCameraButton = document.querySelector('.profile-photo-camera');
    const savedProfile = readProfile();

    nameInput.value = savedProfile.name || '';
    emailInput.value = savedProfile.email || '';
    phoneInput.value = savedProfile.phone || '';
    birthdateInput.value = savedProfile.birthdate || '';
    genderInput.value = savedProfile.gender || '';
    bioInput.value = savedProfile.bio || '';
    applyProfileAvatar(savedProfile.avatar);

    // BARU: foto dan ikon kamera sama-sama membuka pemilih gambar.
    avatarArea.addEventListener('click', (event) => {
      if (event.target.closest('.profile-photo-camera')) return;

      avatarInput.click();
    });

    avatarCameraButton.addEventListener('click', () => {
      avatarInput.click();
    });

    // BARU: pratinjau dan simpan foto sebagai Base64 di localStorage.
    avatarInput.addEventListener('change', () => {
      const [selectedFile] = avatarInput.files;

      if (!selectedFile) return;

      if (!selectedFile.type.startsWith('image/')) {
        alert('Pilih file gambar untuk foto profil.');
        avatarInput.value = '';
        return;
      }

      if (selectedFile.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        avatarInput.value = '';
        return;
      }

      const reader = new FileReader();

      reader.addEventListener('load', () => {
        const updatedProfile = {
          ...readProfile(),
          avatar: reader.result
        };

        writeProfile(updatedProfile);
        applyProfileAvatar(reader.result);
      });

      reader.readAsDataURL(selectedFile);
    });

    if (savedProfile.complete === true) {
      // Perintah mengunci ditaruh di sini.
      [nameInput, emailInput, phoneInput, birthdateInput].forEach((input) => {
        input.readOnly = true;
      });
      genderInput.disabled = true;
      profileForm.classList.add('is-profile-locked');
    }





    const updateSaveState = () => {
      saveButton.disabled = !(nameInput.value.trim() && emailInput.value.trim() && phoneInput.value.trim() && birthdateInput.value.trim() && genderInput.value.trim());
    };

    [nameInput, emailInput, phoneInput, birthdateInput, genderInput, bioInput]
    .forEach((input) => {
      input.addEventListener('change', updateSaveState);
      input.addEventListener('input', updateSaveState);
    });

    updateSaveState();

    saveButton.addEventListener('click', () => {
      if (saveButton.disabled) return;

      writeProfile({
        complete: true,
        name: savedProfile.complete ? savedProfile.name : nameInput.value.trim(),
        email: savedProfile.complete ? savedProfile.email : emailInput.value.trim(),
        phone: savedProfile.complete ? savedProfile.phone : phoneInput.value.trim(),
        birthdate: savedProfile.complete ? savedProfile.birthdate : birthdateInput.value.trim(),
        gender: savedProfile.complete ? savedProfile.gender : genderInput.value.trim(),
        bio: bioInput.value,
        // BARU: pertahankan foto profil yang telah dipilih.
        avatar: readProfile().avatar || ''
      });

      window.location.href = 'profile.html';
    });
  }

  const profile = readProfile();
  // BARU: gunakan foto tersimpan di halaman detail dan menu profil.
  applyProfileAvatar(profile.avatar);

  const fillText = (id, value) => {
    const element = document.getElementById(id);
    if (element) element.textContent = value || '-';
  };

  fillText('display-name', profile.name || 'Pengguna MooRasa');
  fillText('display-email', profile.email);
  fillText('info-name', profile.name);
  fillText('info-email', profile.email);
  fillText('info-phone', profile.phone);
  fillText('info-birthdate', profile.birthdate);
  fillText('info-gender', profile.gender);
  fillText('info-bio', profile.bio);
  fillText('menu-name', profile.name || 'Pengguna MooRasa');
  fillText('menu-email', profile.email);

  const logoutButton = document.getElementById('logout-button');

  if (logoutButton) {
    const logoutModal = document.getElementById('logout-modal');
    const cancelLogout = document.getElementById('cancel-logout');
    const confirmLogout = document.getElementById('confirm-logout');

    logoutButton.addEventListener('click', () => {
      logoutModal.classList.remove('hidden');
    });

    cancelLogout.addEventListener('click', () => {
      logoutModal.classList.add('hidden');
    });

    logoutModal.addEventListener('click', (event) => {
      if (event.target === logoutModal) {
        logoutModal.classList.add('hidden');
      }
    });

    confirmLogout.addEventListener('click', () => {
      window.location.href = '../../LoginPage/html/index.php';
    });
  }
})();
