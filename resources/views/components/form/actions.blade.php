<x-box.col sizeMd="auto" {{ $attributes ?? '' }}>
    @foreach ($buttons() as $button)
        @php($route = $resolveButtonRoute($button))

        <x-field.button 
            :nameButton="$button->getName()" 
            :label="$button->getLabel()" 
            :icon="$button->getIcon()"
            :color="$button->getStyle()->getClassButton()" 
            :type="$button->getType()->value" 
            :route="$route ?? ''" 
            :routeMethod="$formMethod()"
            :tooltip="$button->getTooltip() ?? ''" 
            :isDisabled="$button->isDisabled()"
            :shortcut="$button->getShortcut()"
        />
    @endforeach
</x-box.col>
