<div @if($id) id="{{ $id }}" @endif @class($gridClasses) {{ $attributes->except(['bottom_space', 'bottom-space', 'bottomSpace']) }}>
    {{ $slot }}
</div>