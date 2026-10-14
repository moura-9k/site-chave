@extends('layouts.app')

@section('title', 'Editar chave')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">INVENTÁRIO</p><h1>Editar chave</h1><p class="page-subtitle">Atualize as informações de {{ $chave->identificacao }}.</p></div>
        <a class="text-link back-link" href="{{ route('chaves.index') }}"><i class="fa-solid fa-arrow-left"></i> Voltar para chaves</a>
    </div>
    <section class="panel form-panel">
        <div class="panel-heading"><div><h2>Informações da chave</h2><p>Os campos marcados com <span class="required">*</span> são obrigatórios.</p></div></div>
        <form method="POST" action="{{ route('chaves.update', $chave) }}">
            @method('PUT')
            @include('chaves._form')
            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('chaves.index') }}">Cancelar</a>
                <button class="button button-primary" type="submit"><i class="fa-solid fa-check"></i> Salvar alterações</button>
            </div>
        </form>
    </section>
@endsection
