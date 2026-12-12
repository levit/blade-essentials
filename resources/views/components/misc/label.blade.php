@php
    $hasContent = \Softtan\BladeEssentials\Support\StringSupport::hasValue($labelText) || $slot->isNotEmpty();
@endphp

@if ($hasContent)
    <label @if($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => $defaultClass]) }}>
        {{ (isset($slot) && $slot->isNotEmpty()) ? $slot : $labelText }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>
@endif
