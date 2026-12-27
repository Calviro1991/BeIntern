
/* ==========================================================
   BeIntern — SISTEMA DE GESTÃO DE ESTÁGIOS COMUNITÁRIOS
   Gestão do layout administrativo
   ========================================================== */


/* ==========================================================
   01. NAVEGAÇÃO LATERAL RESPONSIVA
   ========================================================== */

function initializeSidebar() {

    const body = document.body;

    const sidebar = document.querySelector('.beintern-sidebar');

    const toggle = document.getElementById(
        'beintern-sidebar-toggle'
    );

    const closeButton = document.getElementById(
        'beintern-sidebar-close'
    );

    const wrapper = document.querySelector(
        '.beintern-admin-wrapper'
    );

    if (!sidebar || !toggle) {
        return;
    }

    // Impedir inicializações duplicadas.

    if (sidebar.dataset.initialized === 'true') {
        return;
    }

    sidebar.dataset.initialized = 'true';

    const mobileBreakpoint = window.matchMedia(
        '(max-width: 991.98px)'
    );

    const openClass = 'beintern-sidebar-open';

    const focusableSelector = [
        'a[href]',
        'button:not([disabled])',
        'input:not([disabled])',
        'select:not([disabled])',
        'textarea:not([disabled])',
        '[tabindex]:not([tabindex="-1"])'
    ].join(',');

    let previousFocus = null;


    /* ======================================================
       01.1. BACKDROP DO MENU LATERAL
       ====================================================== */

    let backdrop = document.querySelector(
        '.beintern-sidebar-backdrop'
    );

    if (!backdrop) {

        backdrop = document.createElement('div');

        backdrop.className = 'beintern-sidebar-backdrop';

        backdrop.setAttribute('aria-hidden', 'true');

    }

    // Manter o backdrop no mesmo contexto
    // de empilhamento da Sidebar.

    (wrapper || body).appendChild(backdrop);


    /* ======================================================
       01.2. ESTADO DO MENU
       ====================================================== */

    function isOpen() {

        return body.classList.contains(openClass);

    }

    function getFocusableElements() {

        return Array.from(
            sidebar.querySelectorAll(focusableSelector)
        ).filter(element => {

            return element.getClientRects().length > 0
                && getComputedStyle(element).visibility !== 'hidden';

        });

    }


    /* ======================================================
       01.3. ACTUALIZAÇÃO DO BOTÃO HAMBÚRGUER
       ====================================================== */

    function updateToggle(expanded) {

        toggle.setAttribute(
            'aria-expanded',
            String(expanded)
        );

        const label = expanded
            ? 'Fechar menu de navegação'
            : 'Abrir menu de navegação';

        toggle.setAttribute('aria-label', label);

        toggle.setAttribute('title', label);

        const icon = toggle.querySelector('i');

        if (icon) {

            icon.classList.toggle(
                'bi-list',
                !expanded
            );

            icon.classList.toggle(
                'bi-x-lg',
                expanded
            );

        }

    }


    /* ======================================================
       01.4. ABRIR MENU LATERAL
       ====================================================== */

    function openSidebar() {

        if (!mobileBreakpoint.matches || isOpen()) {
            return;
        }

        previousFocus = document.activeElement;

        body.classList.add(openClass);

        sidebar.inert = false;

        sidebar.removeAttribute('aria-hidden');

        updateToggle(true);

        requestAnimationFrame(() => {

            if (!isOpen() || !mobileBreakpoint.matches) {
                return;
            }

            const elements = getFocusableElements();

            if (
                closeButton &&
                closeButton.getClientRects().length
            ) {

                closeButton.focus();

            } else {

                elements[0]?.focus();

            }

        });

    }


    /* ======================================================
       01.5. FECHAR MENU LATERAL
       ====================================================== */

    function closeSidebar(restoreFocus = true) {

        const wasOpen = isOpen();

        body.classList.remove(openClass);

        // Remover a classe da implementação anterior.

        body.classList.remove('sidebar-open');

        updateToggle(false);

        if (mobileBreakpoint.matches) {

            const focusInsideSidebar = sidebar.contains(
                document.activeElement
            );

            if (
                (wasOpen && restoreFocus) ||
                focusInsideSidebar
            ) {

                if (
                    restoreFocus &&
                    previousFocus?.isConnected &&
                    !sidebar.contains(previousFocus) &&
                    previousFocus.getClientRects().length
                ) {

                    previousFocus.focus();

                } else {

                    toggle.focus();

                }

            }

            sidebar.inert = true;

            sidebar.setAttribute(
                'aria-hidden',
                'true'
            );

        } else {

            sidebar.inert = false;

            sidebar.removeAttribute('aria-hidden');

        }

        previousFocus = null;

    }


    /* ======================================================
       01.6. ALTERNAR MENU LATERAL
       ====================================================== */

    function toggleSidebar() {

        if (!mobileBreakpoint.matches) {
            return;
        }

        if (isOpen()) {

            closeSidebar();

        } else {

            openSidebar();

        }

    }

    toggle.addEventListener(
        'click',
        toggleSidebar
    );

    closeButton?.addEventListener('click', () => {

        closeSidebar();

    });

    backdrop.addEventListener('click', () => {

        closeSidebar();

    });


    /* ======================================================
       01.7. NAVEGAÇÃO POR TECLADO
       ====================================================== */

    document.addEventListener('keydown', event => {

        if (!mobileBreakpoint.matches || !isOpen()) {
            return;
        }

        // Fechar através da tecla Escape.

        if (event.key === 'Escape') {

            event.preventDefault();

            closeSidebar();

            return;

        }

        if (event.key !== 'Tab') {
            return;
        }

        const elements = getFocusableElements();

        if (!elements.length) {

            event.preventDefault();

            return;

        }

        const first = elements[0];

        const last = elements[elements.length - 1];

        const active = document.activeElement;

        // Manter a navegação dentro do menu aberto.

        if (!sidebar.contains(active)) {

            event.preventDefault();

            first.focus();

        } else if (
            event.shiftKey &&
            active === first
        ) {

            event.preventDefault();

            last.focus();

        } else if (
            !event.shiftKey &&
            active === last
        ) {

            event.preventDefault();

            first.focus();

        }

    });


    /* ======================================================
       01.8. NAVEGAÇÃO ENTRE MÓDULOS
       ====================================================== */

    sidebar.addEventListener('click', event => {

        const link = event.target.closest(
            'a.beintern-sidebar-link[href]'
        );

        if (
            link &&
            mobileBreakpoint.matches &&
            isOpen()
        ) {

            closeSidebar();

        }

    });


    /* ======================================================
       01.9. ALTERAÇÃO DA DIMENSÃO DO ECRÃ
       ====================================================== */

    function synchronizeLayout() {

        closeSidebar(false);

        if (mobileBreakpoint.matches) {

            // Tablet e dispositivos móveis.

            sidebar.inert = true;

            sidebar.setAttribute(
                'aria-hidden',
                'true'
            );

        } else {

            // Desktop.

            sidebar.inert = false;

            sidebar.removeAttribute('aria-hidden');

        }

    }

    mobileBreakpoint.addEventListener(
        'change',
        synchronizeLayout
    );


    /* ======================================================
       01.10. ESTADO INICIAL
       ====================================================== */

    synchronizeLayout();

}


/* ==========================================================
   02. MODO DE ECRÃ INTEIRO
   ========================================================== */

function initializeFullscreen() {

    const button = document.getElementById(
        'beintern-fullscreen-toggle'
    );

    if (!button) {
        return;
    }

    if (button.dataset.initialized === 'true') {
        return;
    }

    button.dataset.initialized = 'true';

    const icon = button.querySelector('i');

    if (!document.fullscreenEnabled) {

        button.disabled = true;

        return;

    }


    /* ======================================================
       02.1. ALTERAR MODO DE ECRÃ INTEIRO
       ====================================================== */

    async function toggleFullscreen() {

        try {

            if (document.fullscreenElement) {

                await document.exitFullscreen();

            } else {

                await document.documentElement
                    .requestFullscreen();

            }

        } catch (error) {

            console.warn(
                '[BeIntern] Não foi possível alterar o modo de ecrã inteiro.',
                error
            );

        }

    }


    /* ======================================================
       02.2. ACTUALIZAR ESTADO DO BOTÃO
       ====================================================== */

    function synchronizeFullscreen() {

        const isFullscreen = Boolean(
            document.fullscreenElement
        );

        if (icon) {

            icon.classList.remove(
                'bi-fullscreen',
                'bi-arrows-fullscreen',
                'bi-fullscreen-exit'
            );

            icon.classList.add(
                isFullscreen
                    ? 'bi-fullscreen-exit'
                    : 'bi-arrows-fullscreen'
            );

        }

        const label = isFullscreen
            ? 'Sair do ecrã inteiro'
            : 'Activar ecrã inteiro';

        button.setAttribute('title', label);

        button.setAttribute('aria-label', label);

        button.setAttribute(
            'aria-pressed',
            String(isFullscreen)
        );

    }

    button.addEventListener(
        'click',
        toggleFullscreen
    );

    document.addEventListener(
        'fullscreenchange',
        synchronizeFullscreen
    );

    synchronizeFullscreen();

}


/* ==========================================================
   03. INICIALIZAÇÃO GLOBAL DO LAYOUT
   ========================================================== */

function initializeLayout() {

    initializeSidebar();

    initializeFullscreen();

}


/* ==========================================================
   04. CARREGAMENTO DO DOCUMENTO
   ========================================================== */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initializeLayout,
        { once: true }
    );

} else {

    initializeLayout();

}
