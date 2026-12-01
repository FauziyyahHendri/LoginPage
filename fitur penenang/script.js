(() => {
  const parameters = new URLSearchParams(window.location.search);
  const selectedType = parameters.get('jenis') || 'alam';

  const soundData = {
    alam: {
      title: 'Suara Alam',
      image: '../img/suara alam.png',
      description: 'Pilih suara alam untuk menemani waktumu.',
      tracks: [
        'Hujan Menenangkan',
        'Ombak Pantai',
        'Hutan Pagi',
        'Aliran Sungai'
      ]
    },
    asmr: {
      title: 'Suara ASMR',
      image: '../img/suara asmr.png',
      description: 'Pilih suara ASMR yang paling nyaman untukmu.',
      tracks: [
        'Keyboard Lembut',
        'Bisikan Tenang',
        'Suara Kertas',
        'Ketukan Pelan'
      ]
    }
  };

  const activityData = {
    mindfulness: {
      title: 'Mindfulness',
      image: '../img/mindfulness.png',
      items: [
        'Latihan Pernapasan',
        'Meditasi Singkat',
        'Body Scan',
        'Jeda Kesadaran'
      ]
    },
    kreativitas: {
      title: 'Kreativitas',
      image: '../img/kreativitas.png',
      items: [
        'Menggambar Bebas',
        'Menulis Perasaan',
        'Mewarnai',
        'Membuat Kolase'
      ]
    },
    visual: {
      title: 'Visual Relaksasi',
      image: '../img/visual.png',
      items: [
        'Pemandangan Alam',
        'Animasi Menenangkan',
        'Warna Relaksasi',
        'Ruang Tenang'
      ]
    }
  };

  const createListItem = (item, isSound) => {
    const dataAttribute = isSound ? ` data-track="${item}"` : '';

    return `
      <button class="sound-item" type="button"${dataAttribute}>
        <span>${item}</span>
      </button>
    `;
  };

  const selectedSound = soundData[selectedType];

  if (selectedSound) {
    const header = document.getElementById('sound-header');
    const title = document.getElementById('sound-title');
    const description = document.getElementById('sound-description');
    const cover = document.getElementById('sound-cover');
    const list = document.getElementById('sound-list');
    const player = document.getElementById('player');
    const playerCover = document.getElementById('player-cover');
    const playerTitle = document.getElementById('player-title');
    const playerSubtitle = document.getElementById('player-subtitle');
    const toggleButton = document.getElementById('player-toggle');
    let isPlaying = false;

    header.textContent = selectedSound.title;
    title.textContent = selectedSound.title;
    description.textContent = selectedSound.description;
    cover.src = selectedSound.image;
    list.innerHTML = selectedSound.tracks
      .map((track) => createListItem(track, true))
      .join('');

    const updatePlayerButton = () => {
      const icon = isPlaying ? 'pause.png' : 'play.png';
      const label = isPlaying ? 'Jeda' : 'Putar';

      toggleButton.innerHTML = `<img src="../img/${icon}" alt="${label}">`;
      toggleButton.setAttribute('aria-label', `${label} suara`);
    };

    list.addEventListener('click', (event) => {
      const selectedTrack = event.target.closest('.sound-item');

      if (!selectedTrack) return;

      player.classList.remove('hidden');
      playerCover.src = selectedSound.image;
      playerTitle.textContent = selectedTrack.dataset.track;
      playerSubtitle.textContent = selectedSound.title;
      isPlaying = true;
      updatePlayerButton();
    });

    toggleButton.addEventListener('click', () => {
      isPlaying = !isPlaying;
      updatePlayerButton();
    });
  }

  const selectedActivity = activityData[selectedType];

  if (selectedActivity) {
    const title = document.getElementById('activity-title');
    const cover = document.getElementById('activity-cover');
    const list = document.getElementById('activity-list');

    title.textContent = selectedActivity.title;
    cover.src = selectedActivity.image;
    list.innerHTML = selectedActivity.items
      .map((item) => createListItem(item, false))
      .join('');
  }
})();
