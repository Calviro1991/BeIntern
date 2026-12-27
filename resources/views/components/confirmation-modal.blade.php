{{-- ==========================================================
     BeIntern — COMPONENTE GLOBAL DE CONFIRMAÇÃO
     ========================================================== --}}

<div class="modal fade" id="beinternConfirmationModal" tabindex="-1" aria-labelledby="beinternConfirmationTitle"
    aria-describedby="beinternConfirmationMessage" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content beintern-confirmation-modal">

            {{-- Cabeçalho --}}
            <div class="modal-header border-0 pb-0">

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>

            </div>

            {{-- Conteúdo --}}
            <div class="modal-body text-center px-4 pb-4">

                {{-- Ícone da operação --}}
                <div id="beinternConfirmationIconWrapper"
                    class="beintern-confirmation-icon bg-danger-subtle text-danger mx-auto mb-3">
                    <i id="beinternConfirmationIcon" class="bi bi-trash3" aria-hidden="true"></i>
                </div>

                {{-- Título --}}
                <h5 class="fw-bold mb-3" id="beinternConfirmationTitle">
                    Confirmar operação
                </h5>

                {{-- Mensagem --}}
                <p class="text-body-secondary mb-3" id="beinternConfirmationMessage">
                    Tem a certeza de que pretende continuar?
                </p>

                {{-- Identificação do registo --}}
                <div id="beinternConfirmationRecord" class="bg-body-tertiary border rounded-3 p-3 mb-3 d-none">
                    <div id="beinternConfirmationRecordName" class="fw-semibold"></div>

                    <div id="beinternConfirmationRecordDetails" class="small text-body-secondary"></div>
                </div>

                {{-- Aviso complementar --}}
                <div id="beinternConfirmationWarning" class="alert alert-warning text-start small mb-0 d-none">
                    <div class="d-flex align-items-start gap-2">

                        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>

                        <span id="beinternConfirmationWarningText"></span>

                    </div>
                </div>

            </div>

            {{-- Botões de acção --}}
            <div class="modal-footer justify-content-center px-4">

                <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button" class="btn btn-danger flex-fill" id="beinternConfirmationButton">
                    <i class="bi bi-check-lg me-1" id="beinternConfirmationButtonIcon" aria-hidden="true"></i>

                    <span id="beinternConfirmationButtonText">
                        Confirmar
                    </span>
                </button>

            </div>

        </div>

    </div>
</div>
