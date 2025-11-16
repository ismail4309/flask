// assets/modals.js

/**
 * Kullanıcıya bir onay penceresi (modal) gösterir.
 *
 * @param {string} message Gösterilecek mesaj.
 * @param {function} onConfirm Kullanıcı 'Evet' butonuna tıkladığında çalışacak olan callback fonksiyonu.
 */
function showConfirmationModal(message, onConfirm) {
    // Mevcut bir modal varsa, yeniden oluşturma
    if (document.getElementById('confirmation-modal')) {
        return;
    }

    // Modal HTML'ini oluştur
    const modalHTML = `
        <div id="confirmation-modal" class="modal-overlay">
            <div class="modal-content">
                <h2 class="modal-title">Emin misiniz?</h2>
                <p class="modal-message">${message}</p>
                <div class="modal-actions">
                    <button id="modal-cancel-btn" class="modal-button">Hayır</button>
                    <button id="modal-confirm-btn" class="modal-button">Evet</button>
                </div>
            </div>
        </div>
    `;

    // Modal'ı body'e ekle
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    const modal = document.getElementById('confirmation-modal');
    const confirmBtn = document.getElementById('modal-confirm-btn');
    const cancelBtn = document.getElementById('modal-cancel-btn');
    const overlay = modal; // The overlay is the modal itself

    // Modal'ı göster
    setTimeout(() => {
        modal.classList.add('active');
    }, 10); // Kısa bir gecikme, CSS geçişinin çalışmasını sağlar

    // Kapatma fonksiyonu
    const closeModal = () => {
        modal.classList.remove('active');
        // Geçiş tamamlandıktan sonra modal'ı DOM'dan kaldır
        modal.addEventListener('transitionend', () => {
            modal.remove();
        }, { once: true });
    };

    // Olay dinleyicileri
    confirmBtn.addEventListener('click', () => {
        if (typeof onConfirm === 'function') {
            onConfirm(); // Callback'i çalıştır
        }
        closeModal();
    });

    cancelBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            closeModal();
        }
    });
}

// Silme linkleri/butonları için olay dinleyicisi ekle
// `data-confirm-message` ve `data-confirm-url` veya `data-confirm-form` attributelarına sahip
// elemanlar için çalışır.
document.addEventListener('DOMContentLoaded', () => {
    document.body.addEventListener('click', (e) => {
        const target = e.target.closest('[data-confirm-message]');

        if (target) {
            e.preventDefault(); // Varsayılan eylemi (örn: linke gitme) engelle

            const message = target.dataset.confirmMessage;
            const url = target.dataset.confirmUrl;
            const formId = target.dataset.confirmForm;

            showConfirmationModal(message, () => {
                if (url) {
                    // Eğer bir URL varsa, o adrese yönlendir
                    window.location.href = url;
                } else if (formId) {
                    // Eğer bir form ID'si varsa, o formu gönder
                    const form = document.getElementById(formId);
                    if (form) {
                        form.submit();
                    } else {
                        console.error(`Form with id "${formId}" not found.`);
                    }
                }
            });
        }
    });
});
