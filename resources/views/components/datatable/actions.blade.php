@if($hasActions())
<div class="d-flex gap-1 justify-content-end text-nowrap">
    @if($showView && $urlView)
        <x-field.button 
            :nameButton="'showItemButton-' . $buttonSuffix"
            :icon="$iconView"
            :iconLibrary="$resolvedLib" 
            class="border-0 p-1"
            color="primary"
            size="sm"
            :route="$urlView"
            :tooltip="$tooltipView"
            :title="$tooltipView"
            :alt="$tooltipView"
            type="link"
            :isDisabled="$isDisabled" />
    @endif

    @if($showEdit && $urlEdit)
        <x-field.button 
            :nameButton="'editItemButton-' . $buttonSuffix"
            :icon="$iconEdit"
            :iconLibrary="$resolvedLib"
            class="border-0 p-1"
            color="secondary"
            size="sm"
            :route="$urlEdit"
            :tooltip="$tooltipEdit"
            :title="$tooltipEdit"
            :alt="$tooltipEdit"
            type="link"
            :isDisabled="$isDisabled" />
    @endif

    @if($showDelete && $urlDelete)
        <x-field.button 
            :nameButton="'deleteItemButton-' . $buttonSuffix"
            :icon="$iconDelete"
            :iconLibrary="$resolvedLib"
            class="border-0 p-1"
            color="danger"
            size="sm"
            :route="$urlDelete"
            :tooltip="$tooltipDelete"
            :title="$tooltipDelete"
            :alt="$tooltipDelete"
            type="link"
            :isDisabled="$isDisabled" />
    @endif
</div>
@endif