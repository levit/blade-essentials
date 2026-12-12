@php
    $buttons = $buttons();

    $routeMethod = 'POST';
    if ($form !== null) {
        try {
            // formmethod só aceita GET/POST; PUT/DELETE dependem do _method spoofing.
            $method = strtoupper($form->getMethod());
            $routeMethod = in_array($method, ['GET', 'POST'], true) ? $method : 'POST';
        } catch (\Throwable) {
            $routeMethod = 'POST';
        }
    }
@endphp

<x-box.col sizeMd="auto" {{ $attributes ?? '' }}>
    @foreach ($buttons as $button)
        @php($route = $resolveButtonRoute($button))

        <x-field.button 
            :nameButton="$button->getName()" 
            :label="$button->getLabel()" 
            :icon="$button->getIcon()"
            :color="$button->getStyle()->getClassButton()" 
            :type="$button->getType()->value" 
            :route="$route ?? ''" 
            :routeMethod="$routeMethod"
            :tooltip="$button->getTooltip() ?? ''" 
            :isDisabled="$button->isDisabled()"
            :shortcut="$button->getShortcut()"
        />
    @endforeach
</x-box.col>
