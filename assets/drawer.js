// assets/drawer.js

document.addEventListener('DOMContentLoaded', function() {
    const openDrawerBtn = document.getElementById('open-drawer-btn');
    const closeDrawerBtn = document.getElementById('close-drawer-btn');
    const drawerMenu = document.getElementById('drawer-menu');

    if (openDrawerBtn && drawerMenu) {
        openDrawerBtn.addEventListener('click', () => {
            drawerMenu.classList.remove('-translate-x-full');
        });
    }

    if (closeDrawerBtn && drawerMenu) {
        closeDrawerBtn.addEventListener('click', () => {
            drawerMenu.classList.add('-translate-x-full');
        });
    }

    // Also close drawer if clicking on the overlay
    if (drawerMenu) {
        drawerMenu.addEventListener('click', (event) => {
            if (event.target === drawerMenu) {
                drawerMenu.classList.add('-translate-x-full');
            }
        });
    }
});
