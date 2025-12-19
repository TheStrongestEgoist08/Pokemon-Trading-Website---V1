document.addEventListener('DOMContentLoaded', () => {
    const popupBanner = document.getElementById('popup-banner');
    if (popupBanner) {
        popupBanner.style.display = 'block';
        setTimeout(() => {
            popupBanner.style.display = 'none';
        }, 3000);
    }
});

