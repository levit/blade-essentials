{{-- Diálogo de avisos, perguntas e campo único (resources/js/dialog.js). Uma vez por página. --}}
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true" aria-labelledby="{{ $id }}-title"
    aria-describedby="{{ $id }}-message" data-be-dialog
    data-alert-title="{{ $alertTitle }}" data-confirm-title="{{ $confirmTitle }}" data-prompt-title="{{ $promptTitle }}"
    data-ok-label="{{ $okLabel }}" data-confirm-label="{{ $confirmLabel }}" data-cancel-label="{{ $cancelLabel }}"
    {{ $attributes }}>
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" data-dialog-form>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="{{ $id }}-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ $closeLabel }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0 text-break" id="{{ $id }}-message" data-dialog-message></p>
                <div class="mt-3 d-none" data-dialog-field>
                    <label class="small mb-1 d-none" data-dialog-label></label>
                </div>
            </div>
            <div class="modal-footer" data-dialog-buttons></div>
        </form>
    </div>
</div>
@essentialsScript('dialog')
