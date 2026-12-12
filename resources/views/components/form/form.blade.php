<form name="{{ $name }}" id="{{ $id }}" @if($rawAction) action="{{ $rawAction }}" @endif method="{{ $htmlMethod }}" @if(!empty($enctype)) enctype="{{ $enctype }}" @endif {{ $attributes ?? '' }}>
    @if($hasCsrf && $htmlMethod !== 'GET')
        @csrf
    @endif

    @if($isSpoofed)
        @method($rawMethod)
    @endif

    {{ $slot }}
</form>