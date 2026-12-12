@use('Softtan\BladeEssentials\Support\I18n')
@php
    $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
@endphp

<div class="container-fluid my-2">
    <div class="row">
        <div class="col-12">
            
            {{-- 1. Mensagens de Sessão (Flash), resolvidas pela classe (Messages::flashMessages). --}}
            @foreach ($flashMessages() as $flash)
                <div class="alert alert-{{ $flash['class'] }} alert-dismissible auto-dismiss fade show border-start-lg" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="alert-icon-aside me-3 mt-2">
                            <x-misc.icone :icon="$flash['icon']" :color="$flash['class']" class="me-1" />
                        </div>
                        <div>
                            {{ $flash['message'] }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ I18n::get('components.common.close') }}"></button>
                </div>
            @endforeach

            {{-- 2. Erros de Validação do FormRequest ($errors) --}}
            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-start-lg" role="alert">
                    <div class="d-flex">
                        <div class="alert-icon-aside me-3">
                            <x-misc.icone icon="alert-circle" color="danger" class="me-1 mt-1" />
                        </div>
                        <div>
                            <div class="fw-700">{{ I18n::get('components.messages.errors_title') }}</div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ I18n::get('components.common.close') }}"></button>
                </div>
            @endif

        </div>
    </div>
</div>

@push('scripts')
<script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif>
    document.addEventListener('DOMContentLoaded', function() {
        const timeoutMs = @js((int) ($timeoutMs ?? 7000));
        const autoDismissAlerts = document.querySelectorAll('.alert-dismissible.auto-dismiss');
        
        autoDismissAlerts.forEach(function(alert) {
            setTimeout(function() {
                if (alert && window.bootstrap && window.bootstrap.Alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, timeoutMs);
        });
    });
</script>
@endpush
