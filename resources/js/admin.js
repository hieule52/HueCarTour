// Admin panel initialization
document.addEventListener('DOMContentLoaded', () => {
    // Dropdown toggle helpers or notification dismissals
    const dismissBtns = document.querySelectorAll('[data-dismiss]');
    dismissBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.closest('.alert') || btn.parentElement;
            if (target) {
                target.remove();
            }
        });
    });
});
