/* ==========================================================
   BeIntern — SISTEMA DE GESTÃO DE SALAS DE REUNIÃO
   Pesquisa dinâmica global
   ========================================================== */

function initializeLiveSearch() {

    const containers = document.querySelectorAll(
        '[data-live-search]'
    );

    containers.forEach(function (container) {

        const form = container.querySelector(
            '[data-search-form]'
        );

        const results = container.querySelector(
            '[data-search-results]'
        );

        const loading = container.querySelector(
            '[data-search-loading]'
        );

        const errorMessage = container.querySelector(
            '[data-search-error]'
        );

        if (!form || !results) {
            return;
        }

        let debounceTimer = null;
        let activeRequest = null;
        let requestVersion = 0;


        /* ==================================================
           01. CONSTRUIR URL DA PESQUISA
           ================================================== */

        function buildSearchUrl() {

            const url = new URL(
                form.action,
                window.location.origin
            );

            const formData = new FormData(form);

            url.search = '';

            for (const [key, value] of formData.entries()) {

                if (typeof value === 'string' && value.trim() !== '') {

                    url.searchParams.append(
                        key,
                        value.trim()
                    );
                }
            }

            // Regressar à primeira página quando os filtros mudam.

            url.searchParams.delete('page');

            return url;
        }


        /* ==================================================
           02. ESTADO DE CARREGAMENTO
           ================================================== */

        function setLoading(isLoading) {

            results.setAttribute(
                'aria-busy',
                String(isLoading)
            );

            results.classList.toggle(
                'beintern-search-loading',
                isLoading
            );

            loading?.classList.toggle(
                'd-none',
                !isLoading
            );
        }


        /* ==================================================
           03. TRATAMENTO DE ERROS
           ================================================== */

        function showError(message = '') {

            if (!errorMessage) {
                return;
            }

            errorMessage.textContent = message;

            errorMessage.classList.toggle(
                'd-none',
                !message
            );
        }


        /* ==================================================
           04. EXECUTAR PESQUISA ASSÍNCRONA
           ================================================== */

        async function executeSearch(url) {

            activeRequest?.abort();

            const controller = new AbortController();

            activeRequest = controller;

            const currentVersion = ++requestVersion;

            setLoading(true);
            showError();

            try {

                const response = await fetch(url, {

                    method: 'GET',

                    headers: {
                        'Accept': 'text/html',
                        'X-Requested-With': 'XMLHttpRequest',
                    },

                    credentials: 'same-origin',

                    signal: controller.signal,

                });

                // Tratar sessões expiradas ou redireccionamentos.

                if (response.redirected) {

                    window.location.assign(response.url);

                    return;
                }

                if (!response.ok) {

                    throw new Error(
                        `Erro HTTP: ${response.status}`
                    );
                }

                const html = await response.text();

                if (currentVersion !== requestVersion) {
                    return;
                }

                const parser = new DOMParser();

                const responseDocument = parser.parseFromString(
                    html,
                    'text/html'
                );

                const responseContainer = Array.from(
                    responseDocument.querySelectorAll(
                        '[data-live-search]'
                    )
                ).find(element => element.id === container.id);

                const newResults = responseContainer?.querySelector(
                    '[data-search-results]'
                );

                if (!newResults) {

                    throw new Error(
                        'Não foi possível localizar os resultados.'
                    );
                }

                // Actualizar apenas a área dos resultados.

                results.innerHTML = newResults.innerHTML;

                // Manter os filtros na URL sem recarregar a página.

                window.history.replaceState(
                    null,
                    '',
                    url.toString()
                );

            } catch (error) {

                if (
                    error.name === 'AbortError' ||
                    currentVersion !== requestVersion
                ) {
                    return;
                }

                console.error(
                    'BeIntern — Erro na pesquisa dinâmica:',
                    error
                );

                showError(
                    'Não foi possível actualizar os resultados. Tente novamente.'
                );

            } finally {

                if (currentVersion === requestVersion) {

                    setLoading(false);

                    activeRequest = null;
                }
            }
        }


        /* ==================================================
           05. DEBOUNCE DA PESQUISA
           ================================================== */

        function scheduleSearch() {

            clearTimeout(debounceTimer);

            // Invalidar pedidos anteriores imediatamente.

            requestVersion++;

            activeRequest?.abort();

            activeRequest = null;

            setLoading(true);

            debounceTimer = setTimeout(function () {

                executeSearch(buildSearchUrl());

            }, 350);
        }


        /* ==================================================
           06. PESQUISA DURANTE A DIGITAÇÃO
           ================================================== */

        form.addEventListener('input', function (event) {

            if (event.target.matches('[data-search-input]')) {

                scheduleSearch();
            }
        });


        /* ==================================================
           07. ALTERAÇÃO AUTOMÁTICA DOS FILTROS
           ================================================== */

        form.addEventListener('change', function (event) {

            if (event.target.matches('[data-search-filter]')) {

                clearTimeout(debounceTimer);

                executeSearch(buildSearchUrl());
            }
        });


        /* ==================================================
           08. SUBMISSÃO TRADICIONAL DO FORMULÁRIO
           ================================================== */

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            clearTimeout(debounceTimer);

            executeSearch(buildSearchUrl());
        });


        /* ==================================================
           09. PAGINAÇÃO DINÂMICA
           ================================================== */

        results.addEventListener('click', function (event) {

            const link = event.target.closest(
                '.pagination a[href]'
            );

            if (!link) {
                return;
            }

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey ||
                event.button !== 0
            ) {
                return;
            }

            const url = new URL(
                link.href,
                window.location.origin
            );

            if (url.origin !== window.location.origin) {
                return;
            }

            event.preventDefault();

            clearTimeout(debounceTimer);

            executeSearch(url);
        });


        /* ==================================================
           10. LIMPAR PESQUISA E FILTROS
           ================================================== */

        container.addEventListener('click', function (event) {

            const resetButton = event.target.closest(
                '[data-search-reset]'
            );

            if (!resetButton) {
                return;
            }

            event.preventDefault();

            clearTimeout(debounceTimer);

            form.querySelectorAll(
                '[data-search-input], [data-search-filter]'
            ).forEach(function (field) {

                field.value = '';
            });

            executeSearch(buildSearchUrl());

            form.querySelector(
                '[data-search-input]'
            )?.focus();
        });

    });
}


/* ==========================================================
   11. INICIALIZAÇÃO
   ========================================================== */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initializeLiveSearch
    );

} else {

    initializeLiveSearch();
}