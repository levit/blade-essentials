<x-modal
    :name="$name ?? null"
    :id="$id"
    :dialogId="$dialogId"
    :contentId="$contentId"
    :labelId="$labelId"
    :title="$title"
    :titleClass="$titleClass"
    :icon="$icon"
    :iconColor="$iconColor"
    :iconClass="$iconClass"
    :size="$size"
    :centered="$centered"
    :scrollable="$scrollable"
    :fade="$fade"
    :static="$static"
    :backdrop="$backdrop"
    :keyboard="$keyboard"
    :color="$color"
    :headerClass="$headerClass"
    :bodyClass="$bodyClass"
    :footerClass="$footerClass"
    :contentClass="$contentClass"
    :dialogClass="$dialogClass"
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
    {{ $attributes }}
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
</x-modal>
