<div @if($id) id="{{ $id }}" @endif @class([
    'row',
    $bottom_space => !empty($bottom_space),
    $class => !empty($class),
]) {{ $attributes->except(['bottom_space', 'bottom-space', 'bottomSpace']) }}>
    {{ $slot }}
</div>