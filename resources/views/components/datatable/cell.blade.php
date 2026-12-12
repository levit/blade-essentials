@php
    $cellAttributes = array_filter([
        'colspan' => $colspan,
        'rowspan' => $rowspan,
        'data-sort' => $sort_data,
    ], fn ($value) => $value !== null);
@endphp

<td {{ $attributes->except(['sort_data', 'sortData'])->class([$alignmentClass, $class])->merge($cellAttributes) }}>
    {{ $slot }}
</td>