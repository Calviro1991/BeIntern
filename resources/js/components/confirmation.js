import { Modal } from 'bootstrap';

/* ==========================================================
   BeIntern — SISTEMA GLOBAL DE CONFIRMAÇÃO
   ========================================================== */

function initializeConfirmationModal() {

    const modalElement = document.getElementById(
        'beinternConfirmationModal'
    );

    if (!modalElement) {
        return;
    }

    const modal = Modal.getOrCreateInstance(modalElement);

    const elements = {
        title: document.getElementById('beinternConfirmationTitle'),
        message: document.getElementById('beinternConfirmationMessage'),

        iconWrapper: document.getElementById(
            'beinternConfirmationIconWrapper'
        ),

        icon: document.getElementById('beinternConfirmationIcon'),

        record: document.getElementById('beinternConfirmationRecord'),

        recordName: document.getElementById(
            'beinternConfirmationRecordName'
        ),

        recordDetails: document.getElementById(
            'beinternConfirmationRecordDetails'
        ),

        warning: document.getElementById(
            'beinternConfirmationWarning'
        ),

        warningText: document.getElementById(
            'beinternConfirmationWarningText'
        ),

        button: document.getElementById(
            'beinternConfirmationButton'
        ),

        buttonIcon: document.getElementById(
            'beinternConfirmationButtonIcon'
        ),

        buttonText: document.getElementById(
            'beinternConfirmationButtonText'
        ),
    };

    let pendingForm = null;
    let pendingSubmitter = null;
    let previousFocus = null;

    const confirmedForms = new WeakSet();

    /* ======================================================
       CONFIGURAÇÕES POR TIPO DE OPERAÇÃO
       ====================================================== */

    const variants = {

        danger: {
            color: 'danger',
            icon: 'bi-trash3',
            buttonIcon: 'bi-trash3',
            buttonText: 'Sim, eliminar',
        },

        warning: {
            color: 'warning',
            icon: 'bi-exclamation-triangle',
            buttonIcon: 'bi-check-lg',
            buttonText: 'Sim, continuar',
        },

        success: {
            color: 'success',
            icon: 'bi-check-circle',
            buttonIcon: 'bi-check-lg',
            buttonText: 'Sim, confirmar',
        },

        primary: {
            color: 'primary',
            icon: 'bi-question-circle',
            buttonIcon: 'bi-check-lg',
            buttonText: 'Confirmar',
        },

        info: {
            color: 'info',
            icon: 'bi-info-circle',
            buttonIcon: 'bi-check-lg',
            buttonText: 'Continuar',
        },
    };


    /* ======================================================
       CONFIGURAR E APRESENTAR O MODAL
       ====================================================== */

    function showConfirmation(form, submitter) {

        const data = form.dataset;

        const variant = Object.hasOwn(
            variants,
            data.confirmVariant
        )
            ? variants[data.confirmVariant]
            : variants.primary;

        pendingForm = form;
        pendingSubmitter = submitter;
        previousFocus = document.activeElement;

        const title = data.confirmTitle
            || 'Confirmar operação';

        const message = data.confirmMessage
            || 'Tem a certeza de que pretende continuar?';

        const recordName = data.confirmRecord || '';
        const recordDetails = data.confirmDetails || '';
        const warning = data.confirmWarning || '';

        const buttonText = data.confirmButton
            || variant.buttonText;

        const icon = data.confirmIcon
            || variant.icon;

        // Configurar conteúdo textual.

        elements.title.textContent = title;
        elements.message.textContent = message;

        // Configurar ícone.

        elements.iconWrapper.className = [
            'beintern-confirmation-icon',
            `bg-${variant.color}-subtle`,
            `text-${variant.color}`,
            'mx-auto',
            'mb-3',
        ].join(' ');

        elements.icon.className = `bi ${icon}`;

        // Configurar identificação do registo.

        elements.recordName.textContent = recordName;
        elements.recordDetails.textContent = recordDetails;

        elements.record.classList.toggle(
            'd-none',
            !recordName && !recordDetails
        );

        // Configurar aviso complementar.

        elements.warningText.textContent = warning;

        elements.warning.classList.toggle(
            'd-none',
            !warning
        );

        // Configurar botão de confirmação.

        elements.button.className = [
            'btn',
            `btn-${variant.color}`,
            'flex-fill',
        ].join(' ');

        elements.buttonIcon.className =
            `bi ${variant.buttonIcon} me-1`;

        elements.buttonText.textContent = buttonText;

        elements.button.disabled = false;

        modal.show();
    }


    /* ======================================================
       INTERCEPTAR FORMULÁRIOS
       ====================================================== */

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.matches('form[data-confirm]')) {
            return;
        }

        // Permitir apenas a submissão já confirmada.

        if (confirmedForms.has(form)) {
            return;
        }

        event.preventDefault();

        if (pendingForm) {
            return;
        }

        showConfirmation(
            form,
            event.submitter || null
        );
    });


    /* ======================================================
       CONFIRMAR E SUBMETER O FORMULÁRIO
       ====================================================== */

    elements.button.addEventListener('click', function () {

        if (!pendingForm || elements.button.disabled) {
            return;
        }

        const form = pendingForm;
        const submitter = pendingSubmitter;

        elements.button.disabled = true;

        elements.buttonText.textContent = 'A processar...';

        elements.buttonIcon.className =
            'spinner-border spinner-border-sm me-2';

        try {

            confirmedForms.add(form);

            if (
                submitter &&
                submitter.form === form &&
                !submitter.disabled
            ) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }

        } finally {

            confirmedForms.delete(form);

            modal.hide();
        }
    });


    /* ======================================================
       ACESSIBILIDADE E REPOSIÇÃO DO ESTADO
       ====================================================== */

    modalElement.addEventListener(
        'shown.bs.modal',
        function () {

            const cancelButton = modalElement.querySelector(
                '.modal-footer [data-bs-dismiss="modal"]'
            );

            cancelButton?.focus();
        }
    );

    modalElement.addEventListener(
        'hidden.bs.modal',
        function () {

            pendingForm = null;
            pendingSubmitter = null;

            elements.button.disabled = false;

            if (previousFocus?.isConnected) {
                previousFocus.focus();
            }

            previousFocus = null;
        }
    );
}


/* ==========================================================
   INICIALIZAÇÃO
   ========================================================== */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initializeConfirmationModal
    );

} else {

    initializeConfirmationModal();
}