@extends($layout ?? 'blade-essentials::layouts.app')

@section('title', $form->getTitle())

@section('content')

    <x-window.header :caption="$form->getTitle()" :icon="$form->getCaptionIcon()" />

    <x-window.content>        

        <x-form.form id="crudFormPrincipal" data-crud-form="true" :method="$form->getMethod()" :enctype="$form->getEnctype()" :csrf="$form->needsCsrf()">
            
            {{ $slot }}

        </x-form.form>

    </x-window.content>

    @once
        @push('scripts')
            @essentialsScript('crud-focus')
        @endpush
    @endonce

@endsection