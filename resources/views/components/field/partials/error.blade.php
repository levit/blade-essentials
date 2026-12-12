{{--
    Mensagem de erro de validação de um campo.

    Usa as variáveis do componente que o inclui ($hasError, $errorMessage,
    $errorId, $showError). O id é o mesmo referenciado por aria-describedby
    em $ariaAttributes(). $errorClass permite trocar a classe do bloco.
--}}
@if(($hasError ?? false) && ($showError ?? true))
    <div id="{{ $errorId }}" class="{{ $errorClass ?? 'invalid-feedback d-block' }}">{{ $errorMessage }}</div>
@endif
