(() => {
  const parameters = new URLSearchParams(window.location.search);
  const rewardStatus = parameters.get('status') || 'belum';

  const missions = [
    { name: 'Login ke aplikasi hari ini', points: 1 },
    { name: 'Tambah suasana hati hari ini', points: 1 },
    { name: 'Lengkapi profil anda', points: 2 },
    { name: 'Buat 3 catatan baru', points: 3 },
    { name: 'Bagikan link ke teman', points: 1 },
    { name: 'Tulis catatan minimal 50 kata', points: 5 },
    { name: 'Gunakan fitur penenang', points: 1 },
    { name: 'Dapatkan streak 7 hari', points: 6 },
    { name: 'Menyelesaikan misi harian', points: 4 }
  ];

  const statusConfiguration = {
    belum: {
      stars: 30,
      claimedMissions: [],
      rewardsAvailable: false,
      adDisabled: false
    },
    siap: {
      stars: 30,
      claimedMissions: [],
      rewardsAvailable: true,
      adDisabled: false
    },
    sudah: {
      stars: 54,
      claimedMissions: missions.map((mission, index) => index),
      rewardsAvailable: false,
      adDisabled: true
    }
  };

  const initialConfiguration = statusConfiguration[rewardStatus] || statusConfiguration.belum;
  let currentStars = initialConfiguration.stars;
  let claimedMissions = [...initialConfiguration.claimedMissions];
  let selectedMissionIndex = null;

  const missionList = document.getElementById('mission-list');
  const starTotal = document.getElementById('star-total');
  const watchAd = document.getElementById('watch-ad');
  const rewardModal = document.getElementById('reward-modal');
  const claimedPoints = document.getElementById('claimed-points');
  const continueButton = document.getElementById('reward-continue');

  const isClaimed = (index) => claimedMissions.includes(index);

  const rewardButton = (mission, index) => {
    if (isClaimed(index)) {
      return '<span class="mission-claimed">Sudah terklaim</span>';
    }

    const availableClass = initialConfiguration.rewardsAvailable ? ' is-blue available' : '';
    const disabledAttribute = initialConfiguration.rewardsAvailable ? '' : 'disabled';

    return `
      <button class="mission-reward${availableClass}" type="button" ${disabledAttribute}
        data-mission-index="${index}" aria-label="Klaim hadiah ${mission.points} bintang">
        <img src="../../design-assets/star.png" alt="">
        <span>+${mission.points}</span>
      </button>
    `;
  };

  const renderMissions = () => {
    starTotal.textContent = currentStars;
    missionList.innerHTML = missions
      .map(
        (mission, index) => `
          <li>
            <span class="mission-name">${mission.name}</span>
            ${rewardButton(mission, index)}
          </li>
        `
      )
      .join('');
  };

  const openRewardModal = (index) => {
    selectedMissionIndex = index;
    claimedPoints.textContent = `+${missions[index].points}`;
    rewardModal.classList.remove('hidden');
  };

  const closeRewardModal = () => {
    rewardModal.classList.add('hidden');
    selectedMissionIndex = null;
  };

  renderMissions();

  if (initialConfiguration.adDisabled) {
    watchAd.classList.add('is-disabled');
    watchAd.disabled = true;
  }

  missionList.addEventListener('click', (event) => {
    const rewardButtonElement = event.target.closest('.mission-reward.available');

    if (!rewardButtonElement) return;

    openRewardModal(Number(rewardButtonElement.dataset.missionIndex));
  });

  continueButton.addEventListener('click', () => {
    if (selectedMissionIndex === null) return;

    currentStars += missions[selectedMissionIndex].points;
    claimedMissions.push(selectedMissionIndex);
    watchAd.classList.add('is-disabled');
    watchAd.disabled = true;

    if (claimedMissions.length === missions.length) {
      window.location.search = '?status=sudah';
      return;
    }

    renderMissions();
    closeRewardModal();
  });
})();
