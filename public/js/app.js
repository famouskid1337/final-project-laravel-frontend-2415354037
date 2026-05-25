/* ERP System - Main JavaScript */

document.addEventListener('DOMContentLoaded', function () {

    // ============================================
    // SIDEBAR TOGGLE
    // ============================================
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main-content');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            if (mainContent) mainContent.classList.toggle('collapsed');
            localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
        });
    }

    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        sidebar?.classList.add('collapsed');
        mainContent?.classList.add('collapsed');
    }

    // ============================================
    // ACTION POPUP MENU
    // ============================================
    let activePopup = null;

    document.addEventListener('click', function (e) {
        const actionBtn = e.target.closest('.action-btn');

        // Close active popup if clicking outside
        if (!actionBtn && activePopup) {
            closeAllPopups();
            return;
        }

        if (actionBtn) {
            e.stopPropagation();
            const popup = actionBtn.closest('.action-cell').querySelector('.action-popup');
            if (!popup) return;

            const isOpen = popup.classList.contains('open');
            closeAllPopups();

            if (!isOpen) {
                popup.classList.add('open');
                activePopup = popup;

                // Position the popup relative to button
                const btnRect = actionBtn.getBoundingClientRect();
                const popupRect = popup.getBoundingClientRect();
                const viewportWidth = window.innerWidth;

                // Check if popup would overflow right edge
                if (btnRect.right + 170 > viewportWidth) {
                    popup.style.right = '0';
                    popup.style.left = 'auto';
                } else {
                    popup.style.left = '0';
                    popup.style.right = 'auto';
                }
            }
        }
    });

    function closeAllPopups() {
        document.querySelectorAll('.action-popup.open').forEach(p => p.classList.remove('open'));
        activePopup = null;
    }

    // Close on escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAllPopups();
    });

    // ============================================
    // MODAL SYSTEM
    // ============================================
    function openModal(modalId) {
        const overlay = document.getElementById(modalId);
        if (overlay) {
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(modalId) {
        const overlay = document.getElementById(modalId);
        if (overlay) {
            overlay.classList.remove('open');
            document.body.style.overflow = '';
            const form = overlay.querySelector('form');
            if (form) form.reset();
            overlay.querySelectorAll('.form-error').forEach(el => el.textContent = '');
            overlay.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }
    }

    document.querySelectorAll('[data-modal-open]').forEach(btn => {
        btn.addEventListener('click', function () {
            openModal(this.dataset.modalOpen);
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', function () {
            closeModal(this.dataset.modalClose);
        });
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
            if (e.target === this) closeModal(this.id);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach(overlay => {
                closeModal(overlay.id);
            });
        }
    });

    // ============================================
    // DELETE CONFIRM
    // ============================================
    document.querySelectorAll('[data-confirm-delete]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this record?')) {
                e.preventDefault();
            }
        });
    });

    // ============================================
    // AUTO DISMISS ALERTS
    // ============================================
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-4px)';
            alert.style.transition = 'all 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 4000);
    });

});