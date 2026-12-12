@php
    $resolvedSrc = $resolvedSrc ?? $src;
    $inlineStyle = $inlineStyle ?? '';
@endphp

<img src="{{ $resolvedSrc }}"
     alt="{{ $alt }}"
     @if($width) width="{{ $width }}" @endif
     @if($height) height="{{ $height }}" @endif
     @if($lazy) loading="lazy" @endif
     @if($fallbackText)
         data-has-fallback="true"
     @endif
     {{ $attributes->merge(['style' => $inlineStyle]) }} />
@if($fallbackText)
    <span class="d-none {{ $attributes->get('class') }}">{{ $fallbackText }}</span>
@endif

@if($fallbackText)
    @once
        @php
            $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
        @endphp
        @push('scripts')
            {{-- Fallback sem onerror inline (CSP): troca a imagem quebrada pelo texto alternativo --}}
            <script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif>
                (function () {
                    function showFallback(img) {
                        img.style.display = 'none';
                        if (img.nextElementSibling) {
                            img.nextElementSibling.classList.remove('d-none');
                        }
                    }

                    document.addEventListener('error', function (event) {
                        const target = event.target;
                        if (target && target.tagName === 'IMG' && target.dataset.hasFallback === 'true') {
                            showFallback(target);
                        }
                    }, true);

                    // Imagens que falharam antes deste script carregar (o evento error não é reemitido)
                    document.querySelectorAll('img[data-has-fallback="true"]').forEach(function (img) {
                        if (img.complete && img.naturalWidth === 0) {
                            showFallback(img);
                        }
                    });
                })();
            </script>
        @endpush
    @endonce
@endif
