@use('Softtan\BladeEssentials\Support\I18n')
<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

<div class="input-group">
    <span class="input-group-text bg-light text-secondary border-end-0 px-2" title="{{ $title }}" data-bs-toggle="tooltip">
        <x-misc.icone :icon="$icon" class="fs-6" />
    </span>
    <input
        type="text"
        class="form-control bg-light text-dark font-monospace {{ $inputClass }} {{ $hasError ? 'is-invalid' : '' }}"
        id="{{ $id }}"
        name="{{ $nameField }}"
        value="{{ $displayIp }}"
        @readonly($readonly)
        @disabled($disabled)
        {{ $ariaAttributes() }}
        title="{{ $title }}"
        {{ $attributes }}
    />
    @if($isLocal)
        <span class="input-group-text bg-light text-muted small px-2 border-start-0" title="{{ I18n::get('components.ip.server_title') }}">
            {{ I18n::get('components.ip.server') }}
        </span>
    @elseif(!empty($geoUrl))
        <x-misc.link :href="$geoUrl" target="_blank" rel="noopener noreferrer" class="input-group-text bg-light text-muted px-2 border-start-0" title="{{ I18n::get('components.ip.geo_link') }}" data-bs-toggle="tooltip">
            <x-misc.icone icon="bi-box-arrow-up-right" style="font-size: 0.8em;" />
        </x-misc.link>
    @endif
</div>

@include('blade-essentials::field.partials.error')
