document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-toggle-password]');
    if (!toggle) {
        return;
    }

    const input = document.getElementById(toggle.dataset.togglePassword);
    if (!input) {
        return;
    }

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(isHidden));
    toggle.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    toggle.querySelector('[data-eye-open]')?.classList.toggle('hidden', isHidden);
    toggle.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !isHidden);
});
