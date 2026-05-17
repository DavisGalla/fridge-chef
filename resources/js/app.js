import './bootstrap';

// Toast notification system
window.showToast = function(message, type = 'info', duration = 3500) {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const icons = { success: '✓', error: '✕', info: 'ℹ' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type]}</span><span>${message}</span>`;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => toast.remove(), 300);
    }, duration);
};

// Ingredient chip removal
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-ingredient')) {
        const chip = e.target.closest('[data-ingredient]');
        if (chip) chip.remove();
        updateHiddenIngredients();
    }
});

function updateHiddenIngredients() {
    const chips = document.querySelectorAll('[data-ingredient]');
    const hidden = document.getElementById('ingredients-hidden');
    if (hidden) {
        hidden.value = Array.from(chips).map(c => c.dataset.ingredient).join(',');
    }
}
