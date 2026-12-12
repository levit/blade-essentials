<div
    @class(['modal', 'fade' => $fade])
    id="{{ $id }}"
    tabindex="-1"
    aria-labelledby="{{ $labelId }}"
    aria-hidden="true"
    @if(!is_null($bsBackdrop)) data-bs-backdrop="{{ $bsBackdrop }}" @endif
    @if(!is_null($bsKeyboard)) data-bs-keyboard="{{ $bsKeyboard }}" @endif
    {{ $attributes }}
>
    <div @class([
        'modal-dialog',
        $sizeClass => !empty($sizeClass),
        'modal-dialog-centered' => $centered,
        'modal-dialog-scrollable' => $scrollable,
        $dialogClass => !empty($dialogClass),
    ]) id="{{ $dialogId }}">
        <x-modal.content
            :id="$contentId"
            :labelId="$labelId"
            :title="$title"
            :titleClass="$titleClass"
            :icon="$icon"
            :iconColor="$iconColor"
            :iconClass="$iconClass"
            :color="$color"
            :headerClass="$headerClass"
            :bodyClass="$bodyClass"
            :footerClass="$footerClass"
            :contentClass="$contentClass"
            :showHeader="$showHeader"
            :dismissible="$dismissible"
            :closeLabel="$closeLabel"
            :rawBody="$rawBody"
            :formAction="$formAction"
            :formMethod="$formMethod"
            :formEnctype="$formEnctype"
            :cancelLabel="$cancelLabel"
            :cancelColor="$cancelColor"
            :cancelIcon="$cancelIcon"
            :submitLabel="$submitLabel"
            :submitColor="$submitColor"
            :submitIcon="$submitIcon"
        >
            @if(isset($header) && $header->isNotEmpty())
                <x-slot:header>{{ $header }}</x-slot:header>
            @endif

            @if(isset($titleSlot) && $titleSlot->isNotEmpty())
                <x-slot:titleSlot>{{ $titleSlot }}</x-slot:titleSlot>
            @endif

            @if(isset($actions) && $actions->isNotEmpty())
                <x-slot:actions>{{ $actions }}</x-slot:actions>
            @endif

            {{ $slot }}

            @if(isset($footer) && $footer->isNotEmpty())
                <x-slot:footer>{{ $footer }}</x-slot:footer>
            @endif
        </x-modal.content>
    </div>
</div>
