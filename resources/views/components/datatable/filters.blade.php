@use('Softtan\BladeEssentials\Support\I18n')
@php  
    $hasSlotSearch = isset($slot) && str_contains((string)$slot, 'name="search"');
    $deveExibirBusca = $mostrarBuscaTexto && !$hasSlotSearch;

    if (!isset($statusOptions)) {
        $statusOptions = [];
        foreach ($statuses ?? [] as $status) {
            if (is_object($status) && method_exists($status, 'label')) {
                $statusOptions[$status->value ?? $status->name] = $status->label();
            } elseif (is_string($status) || is_int($status)) {
                $statusOptions[$status] = (string) $status;
            }
        }
    }

@endphp

<x-box.content id="{{ $DivFilterId }}" class="mt-2" style="display: {{ $displayStyle }}" :hasRow="false" bodyClass="p-3" bottom_space="mb-3">

    <x-form.form :action="$action" method="GET">
        
        <x-box.row class="align-items-end g-2 g-md-3" bottomSpace="mb-0">
        
            @if($deveExibirBusca)
                <x-box.col sizeMd="3">
                    <x-field.input nameField="search" :label="I18n::get('components.datatable.filters.search')" inputType="search" :value="request('search')" :useOldValue="false" />
                </x-box.col>
            @endif

            @if(!empty($statusOptions))
                <x-box.col sizeMd="3">
                    <x-field.select nameField="status" :label="I18n::get('components.datatable.filters.status')" :placeholder="I18n::get('components.datatable.filters.all_status')" :options="$statusOptions" :value="request('status')"/>
                </x-box.col>
            @endif

            @if($mostrarDataInicial)
                <x-box.col sizeMd="2">
                    <x-field.datepicker nameField="date_from" :label="I18n::get('components.datatable.filters.date_from')" :value="request('date_from')" :useOldValue="false" />
                </x-box.col>
            @endif

            @if($mostrarDataFinal)
                <x-box.col sizeMd="2">
                    <x-field.datepicker nameField="date_to" :label="I18n::get('components.datatable.filters.date_to')" :value="request('date_to')" :useOldValue="false" />
                </x-box.col>
            @endif

            {{ $slot }}

            <x-box.col sizeMd="auto" class="ms-auto d-flex align-items-end gap-2 pb-0">
                <x-field.button 
                    nameButton="applyFilters" 
                    :label="I18n::get('components.datatable.filters.filter')"
                    type="submit" 
                    icon="filter" 
                    iconLibrary="bootstrap" 
                    color="primary" 
                    size="md"
                    :tooltip="I18n::get('components.datatable.filters.filter_tooltip')"
                    class="me-0"
                />
                <x-field.button 
                    nameButton="clearFilters" 
                    :label="I18n::get('components.datatable.filters.clear')"
                    type="link" 
                    icon="x-circle" 
                    iconLibrary="bootstrap" 
                    color="secondary" 
                    size="md"
                    :tooltip="I18n::get('components.datatable.filters.clear_tooltip')"
                    :route="$resolvedClearRoute"
                    class="me-0"
                />
            </x-box.col>

        </x-box.row>
        
    </x-form.form>

</x-box.content>

{{-- Toggle do painel: desative via config('blade-essentials.datatable.filters_toggle_script')
     quando a aplicação já tem um controlador global (dois handlers abrem e fecham no mesmo clique). --}}
@if(\Softtan\BladeEssentials\Support\AssetSupport::config('datatable.filters_toggle_script'))
    @php
        $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
    @endphp
    @once
        @push('scripts')
            <script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif>
                document.addEventListener("DOMContentLoaded", function () {

                    const urlParams = new URLSearchParams(window.location.search);
                    const toggleBtn = document.getElementById(@js($ButtonToggleId));
                    const filterSection = document.getElementById(@js($DivFilterId));
                    const toggleBtnIcon = toggleBtn?.querySelector('i');
                    const hasActiveFilters = Array.from(urlParams.keys()).some(k => k !== 'page' && urlParams.get(k) !== '');

                    if (toggleBtn && filterSection) {

                        if (hasActiveFilters) {
                            filterSection.style.display = 'block';
                            toggleBtn.classList.replace('btn-outline-primary', 'btn-primary');
                        }

                        toggleBtn.addEventListener('click', function () {
                            const isVisible = filterSection.style.display !== 'none';
                            filterSection.style.display = isVisible ? 'none' : 'block';

                            toggleBtn.classList.toggle('btn-outline-primary', isVisible);
                            toggleBtn.classList.toggle('btn-primary', !isVisible);

                            if (!isVisible && typeof feather !== 'undefined') {
                                feather.replace();
                            }
                        });
                    }
                });
            </script>
        @endpush
    @endonce
@endif
