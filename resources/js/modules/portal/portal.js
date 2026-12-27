function initializePortal() {
    const search = document.querySelector('#socialSearch');

    const records = document.querySelectorAll('[data-social-record]');

    const status = document.querySelector('#socialSearchStatus');

    if (search) {
        search.addEventListener('input', () => {
            const normalize = value => value
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase();

            const query = normalize(search.value.trim());

            let total = 0;

            records.forEach(record => {
                const matches = normalize(record.textContent).includes(query);

                record.hidden = !matches;

                if (matches) total++;
            });

            if (status) {
                status.hidden = !query;

                status.textContent = total
                    ? `${total} resultado(s) encontrado(s)`
                    : 'Nenhum resultado encontrado.';
            }
        });
    }

    document.querySelectorAll('[data-share]').forEach(button => {
        button.addEventListener('click', async () => {
            const url = new URL(window.location.href);

            url.hash = button.dataset.share;

            if (navigator.share) {
                try {
                    await navigator.share({
                        title: 'BeIntern',
                        url: url.href,
                    });

                    return;
                } catch (error) {
                    if (error.name === 'AbortError') return;
                }
            }

            if (navigator.clipboard && window.isSecureContext) {
                try {
                    await navigator.clipboard.writeText(url.href);

                    button.textContent = 'Copiado';

                    return;
                } catch {}
            }

            window.prompt('Copie a ligação:', url.href);
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePortal);
} else {
    initializePortal();
}
