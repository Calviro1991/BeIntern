function initializeCommunityPresence() {

    const counters = document.querySelectorAll(
        '[data-community-online]'
    );

    const presence = document.querySelector(
        'meta[name="beintern-community-presence"]'
    );

    const csrf = document.querySelector(
        'meta[name="csrf-token"]'
    );

    async function heartbeat() {

        if (!presence || !csrf) return;

        if (document.visibilityState !== 'visible') return;

        try {
            await fetch(presence.content, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf.content,
                },
            });
        } catch {
            // O portal mantém-se disponível.
        }
    }

    async function updateOnlineCount() {

        if (!counters.length) return;

        try {
            const response = await fetch(
                counters[0].dataset.onlineUrl,
                {
                    headers: {
                        'Accept': 'application/json',
                    },
                    cache: 'no-store',
                }
            );

            if (!response.ok) {
                throw new Error('Contagem indisponível');
            }

            const data = await response.json();

            counters.forEach(counter => {
                counter.textContent = data.count ?? '—';
            });
        } catch {
            counters.forEach(counter => {
                counter.textContent = '—';
            });
        }
    }

    async function refresh() {
        await heartbeat();
        await updateOnlineCount();
    }

    refresh();

    setInterval(refresh, 30000);

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            refresh();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initializeCommunityPresence
    );
} else {
    initializeCommunityPresence();
}
