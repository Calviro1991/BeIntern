document.addEventListener('click', event => {

    const button = event.target.closest(
        '[data-password-toggle]'
    );

    if (!button) {
        return;
    }

    const input = document.getElementById(
        button.getAttribute('aria-controls')
    );

    if (!input) {
        return;
    }

    const icon = button.querySelector('i');

    const isPassword = input.type === 'password';

    input.type = isPassword ? 'text' : 'password';

    if (icon) {
        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
    }

    const label = isPassword
        ? 'Ocultar palavra-passe'
        : 'Mostrar palavra-passe';

    button.setAttribute('aria-label', label);
    button.setAttribute('title', label);

});
