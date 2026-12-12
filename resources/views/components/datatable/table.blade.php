@use('Softtan\BladeEssentials\Support\I18n')
@php
    $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
@endphp

@if($card)
<div class="card mt-2">
    <div class="card-body">
@endif
        <div class="{{ $responsiveClass }}" @if($responsiveStyle) style="{{ $responsiveStyle }}" @endif>
            <table id="{{ $id }}" {{ $attributes->class(['table table-bordered table-hover align-middle', $class]) }}>

                @if($columns !== [])
                    <thead @if($theadClass) class="{{ $theadClass }}" @endif>
                        <tr>
                            @foreach($columns as $column)
                                {{-- Texto é escapado; Htmlable (ou a chave 'html' do array) sai como está. --}}
                                <th {{ $column->attributes() }}>{{ $column->label() }}</th>
                            @endforeach
                        </tr>
                    </thead>
                @endif

                <tbody @if($tbodyId) id="{{ $tbodyId }}" @endif>
                    @if ($isEmpty)
                        <x-datatable.empty :colspan="count($columns) ?: 1" :message="$emptyMessage" />
                    @else
                        {{ $slot }}
                    @endif
                </tbody>

                @if(isset($footer))
                    <tfoot>
                        {{ $footer }}
                    </tfoot>
                @endif
            </table>
        </div>
        @if ($items instanceof \Illuminate\Contracts\Pagination\Paginator && $items->hasPages())
            <div class="card-footer bg-transparent border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 py-3 px-3">
                <div class="text-muted small">
                    @if ($items instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
                        {{-- Números escapados; só o texto da tradução (controlado pelo desenvolvedor) sai sem escape. --}}
                        {!! I18n::get('components.datatable.pagination', ['first' => '<strong>'.e($items->firstItem()).'</strong>', 'last' => '<strong>'.e($items->lastItem()).'</strong>', 'total' => '<strong>'.e($items->total()).'</strong>']) !!}
                    @else
                        {!! I18n::get('components.datatable.pagination_simple', ['first' => '<strong>'.e($items->firstItem()).'</strong>', 'last' => '<strong>'.e($items->lastItem()).'</strong>']) !!}
                    @endif
                </div>
                <div class="datatable-pagination">
                    {{ $items->links() }}
                </div>
            </div>
        @endif
@if($card)
    </div>
</div>
@endif

@if($jsDatatable)
{{-- Scripts do DataTable --}}
@once
    @php
        $dtCss = \Softtan\BladeEssentials\Support\AssetSupport::url('simple_datatables.css');
        $dtJs = \Softtan\BladeEssentials\Support\AssetSupport::url('simple_datatables.js');
    @endphp
    @if($dtCss)
        @push('styles')
            <link @essentialsNonce href="{{ $dtCss }}" rel="stylesheet" />
        @endpush
    @endif

    @push('scripts')
        @if($dtJs)
            <script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif src="{{ $dtJs }}" type="text/javascript"></script>
        @endif
        <script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif>
            document.addEventListener("DOMContentLoaded", function () {
                const dataTable = document.getElementById(@js($id));
                if (dataTable) {
                    const options = @json($defaultOptions);
                    const mergedOptions = Object.assign({}, options, @json($datatableOptions));
                    const dt = new simpleDatatables.DataTable(dataTable, mergedOptions);

                    const renderIcons = function () {
                        if (typeof feather !== 'undefined') {
                            feather.replace();
                        }
                    };

                    renderIcons();
                    dt.on('datatable.init', renderIcons);
                    dt.on('datatable.page', renderIcons);
                    dt.on('datatable.sort', renderIcons);
                    dt.on('datatable.search', renderIcons);
                    dt.on('datatable.perpage', renderIcons);
                }

                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            });
        </script>
    @endpush
@endonce
@endif
