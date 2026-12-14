import './bootstrap';

// Auto-dismiss flash toast after 4 seconds
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('flash-toast');
    if (toast) {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 250ms ease';
            setTimeout(() => toast.remove(), 260);
        }, 4200);
    }
});
