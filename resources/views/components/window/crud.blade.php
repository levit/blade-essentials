@php
    $form = $form ?? ($component->form ?? null);

    if (!isset($form)) {
        throw new \InvalidArgumentException("A variável 'form' deve ser fornecida para construção do formulário.");
    }

    if (!($form instanceof \Softtan\BladeEssentials\Support\Forms\FormBuilder)) {
        throw new \InvalidArgumentException("A variável 'form' deve ter uma instância de uma classe do tipo Softtan\BladeEssentials\Support\Forms\FormBuilder.");
    }
@endphp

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