/**
 * BeIntern - Formulário de utilizadores
 * Pré-visualização da fotografia de perfil.
 */

function initializeUserForms() {
    document.querySelectorAll('.beintern-user-form').forEach((form) => {
        const input = form.querySelector('input[name="avatar"]');
        const preview = form.querySelector('[data-uf-photo-preview]');
        const placeholder = form.querySelector('[data-uf-photo-placeholder]');

        if (!input || !preview || !placeholder) {
            return;
        }

        const originalSrc = preview.getAttribute('src');
        let objectUrl = null;

        input.addEventListener('change', () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }

            const file = input.files?.[0];

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
            ];

            if (
                file &&
                allowedTypes.includes(file.type) &&
                file.size <= 2 * 1024 * 1024
            ) {
                objectUrl = URL.createObjectURL(file);
                preview.src = objectUrl;
                preview.hidden = false;
                placeholder.hidden = true;

                return;
            }

            if (originalSrc) {
                preview.src = originalSrc;
                preview.hidden = false;
                placeholder.hidden = true;
            } else {
                preview.removeAttribute('src');
                preview.hidden = true;
                placeholder.hidden = false;
            }
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeUserForms);
} else {
    initializeUserForms();
}
