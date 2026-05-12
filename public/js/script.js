async function changeTheme(temp, heatIndex) {

    const body = document.body;

    const themeBadge = document.getElementById('theme-badge');

    // Limpiar temas anteriores
    body.classList.remove(
        'hot-theme',
        'beach-theme',
        'cold-theme'
    );

    let themeClass = '';
    let badgeText = '';
    let badgeColor = '';

    if (heatIndex > 32 || temp > 30) {

        themeClass = 'hot-theme';
        badgeText = '🔥 CALOR EXTREMO';
        badgeColor = '#ff5722';

        loadParticles('hot');

    }
    else if (temp >= 22 && temp <= 30) {

        themeClass = 'beach-theme';
        badgeText = '🏖️ CLIMA PLAYA';
        badgeColor = '#00b4d8';

        loadParticles('beach');

    }
    else {

        themeClass = 'cold-theme';
        badgeText = '❄️ CLIMA INVERNAL';
        badgeColor = '#4fc3f7';

        loadParticles('cold');

    }

    body.classList.add(themeClass);

    if(themeBadge){

        themeBadge.textContent = badgeText;

        themeBadge.style.backgroundColor = badgeColor;

        themeBadge.style.color = 'white';
    }
}

