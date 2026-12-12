@use('Softtan\BladeEssentials\Support\I18n')
<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

<div class="input-group">
    <span class="input-group-text bg-light text-secondary border-end-0 px-2" title="{{ I18n::get('components.user_agent.os', ['name' => $parsed['os']]) }}" data-bs-toggle="tooltip">
        <x-misc.icone :icon="$parsed['os_icon']" class="fs-6" />
    </span>
    <span class="input-group-text bg-light text-secondary border-start-0 border-end-0 px-2" title="{{ I18n::get('components.user_agent.browser', ['name' => $parsed['browser']]) }}" data-bs-toggle="tooltip">
        <x-misc.icone :icon="$parsed['browser_icon']" class="fs-6" />
    </span>
    <input
        type="text"
        class="form-control bg-light text-dark {{ $inputClass }} {{ $hasError ? 'is-invalid' : '' }}"
        id="{{ $id }}"
        name="{{ $nameField }}"
        value="{{ $fullText }}"
        @readonly($readonly)
        @disabled($disabled)
        {{ $ariaAttributes() }}
        title="{{ $fullText }}"
        {{ $attributes }}
    />
</div>

@include('blade-essentials::field.partials.error')
