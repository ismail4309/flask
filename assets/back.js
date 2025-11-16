// assets/back.js

document.addEventListener('DOMContentLoaded', function() {
    const backButton = document.getElementById('back-button');

    if (backButton) {
        backButton.addEventListener('click', () => {
            // Referrer'ı kontrol et (bir önceki sayfa)
            const referrer = document.referrer;

            // Eğer referrer boşsa, login sayfasını içeriyorsa veya hiç geçmiş yoksa
            // dashboard'a yönlendir. Bu, kullanıcıyı login sayfasına geri göndermeyi önler.
            if (!referrer || referrer.includes('/pages/login.php') || window.history.length <= 1) {
                // Projenin kök dizinini dinamik olarak bul
                const baseURL = window.location.pathname.substring(0, window.location.pathname.indexOf('/pages/'));
                window.location.href = baseURL + '/pages/dashboard.php';
            } else {
                // Aksi takdirde, bir önceki sayfaya git
                window.history.back();
            }
        });
    }
});
