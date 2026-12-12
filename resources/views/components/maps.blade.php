@use('Softtan\BladeEssentials\Support\I18n')
@php
    $currentLat = $numericLatitude;
    $currentLng = $numericLongitude;
@endphp

{{-- Inclusão de Estilos do Leaflet (Open-Source e 100% Gratuito) --}}
@once
    @push('styles')
        @if ($leafletCss = \Softtan\BladeEssentials\Support\AssetSupport::url('leaflet.css'))
            <link @essentialsNonce rel="stylesheet" href="{{ $leafletCss }}"
                @if ($leafletCssSri = \Softtan\BladeEssentials\Support\AssetSupport::integrity('leaflet.css')) integrity="{{ $leafletCssSri }}" crossorigin="" @endif />
        @endif
        <style @essentialsNonce>
            .leaflet-container {
                font-family: inherit;
                background-color: #f8f9fa;
            }

            .maps-component-card {
                position: relative;
                overflow: hidden;
            }

            .maps-component-overlay {
                transition: all 0.3s ease;
            }
        </style>
    @endpush
@endonce

@php
    $mapsConfig = [
        'id' => $id,
        'containerId' => $containerId,
        'loaderId' => $id . '_loader',
        'statusId' => $statusId,
        'addressInfoId' => $addressInfoId,
        'externalLinkId' => $externalLinkId,
        'zoom' => (int) $zoom,
        'locked' => (bool) $locked,
        'lat' => $currentLat,
        'lng' => $currentLng,
        'address' => $addressData,
        'syncFields' => (object) $syncFields,
        'tileUrl' => (string) (\Softtan\BladeEssentials\Support\AssetSupport::url('leaflet.tiles') ?? 'https://tile.openstreetmap.org/{z}/{x}/{y}.png'),
        'imagesUrl' => rtrim((string) \Softtan\BladeEssentials\Support\AssetSupport::url('leaflet.images'), '/') . '/',
    ];
@endphp

<div id="{{ $id }}_wrapper" data-be-maps="{{ json_encode($mapsConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) }}" @class([
    'maps-component-card',
    'w-100 h-100 d-flex flex-column' => $height === '100%',
    $class => !empty($class),
]) {{ $attributes ?? '' }}>
    {{-- Container do Mapa Leaflet --}}
    <div id="{{ $containerId }}"
        style="height: {{ $height }}; width: {{ $width }}; min-height: 260px; border-radius: 0.375rem; border: 1px solid #dee2e6; z-index: 1;"
        @class([
            'shadow-sm bg-light position-relative',
            'flex-grow-1' => $height === '100%',
        ])>
        {{-- Loader Inicial --}}
        <div id="{{ $id }}_loader" class="position-absolute top-50 start-50 translate-middle text-center"
            style="z-index: 999; pointer-events: none;">
            <div class="spinner-border spinner-border-sm text-primary me-1" role="status"></div>
            <span class="small text-muted fw-semibold">{{ I18n::get('components.maps.loading') }}</span>
        </div>
    </div>

    {{-- Barra de Ferramentas / Rodapé do Mapa --}}
    @if ($showToolbar)
        <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 px-1 gap-2 small">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <x-misc.badge :id="$statusId" color="light" class="text-muted border py-1 px-2">
                    <x-misc.icone icon="bi-geo-alt" color="primary" class="me-1" />{{ I18n::get('components.maps.waiting') }}
                </x-misc.badge>
                <span id="{{ $addressInfoId }}" class="text-muted small d-none d-md-inline"></span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <x-field.button type="button" color="secondary" class="py-0 px-2" icon="bi-arrow-clockwise"
                    :label="I18n::get('components.maps.reload')" :tooltip="I18n::get('components.maps.reload_tooltip')"
                    data-be-maps-reload="{{ $id }}" />

                @if ($showExternalLink)
                    <x-misc.link id="{{ $externalLinkId }}" href="https://www.openstreetmap.org" target="_blank"
                        rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-0 px-2"
                        title="{{ I18n::get('components.maps.fullscreen') }}">
                        <x-misc.icone icon="bi-box-arrow-up-right" class="me-1" />OpenStreetMap
                    </x-misc.link>
                @endif
            </div>
        </div>
    @endif
</div>

{{-- Inclusão de Scripts do Leaflet e Motor de Georreferenciamento --}}
@once
    @push('scripts')
        @if ($leafletJs = \Softtan\BladeEssentials\Support\AssetSupport::url('leaflet.js'))
            <script @essentialsNonce src="{{ $leafletJs }}"
                @if ($leafletJsSri = \Softtan\BladeEssentials\Support\AssetSupport::integrity('leaflet.js')) integrity="{{ $leafletJsSri }}" crossorigin="" @endif></script>
        @endif
    @endpush
@endonce

@once
    @push('scripts')
        @essentialsScript('maps')
    @endpush
@endonce
