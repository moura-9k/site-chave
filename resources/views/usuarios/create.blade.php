@extends('layouts.app')

@section('title', 'Cadastrar usuário')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">ACESSOS</p><h1>Cadastrar usuário</h1><p class="page-subtitle">Crie um novo acesso ao sistema de controle.</p></div>
        <a class="text-link back-link" href="{{ route('usuarios.index') }}"><i class="fa-solid fa-arrow-left"></i> Voltar para usuários</a>
    </div>
    <section class="panel form-panel">
        <div class="panel-heading"><div><h2>Dados do usuário</h2><p>Os campos marcados com <span class="required">*</span> são obrigatórios.</p></div></div>
        <form method="POST" action="{{ route('usuarios.store') }}">
            @include('usuarios._form')
            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
                <button class="button button-primary" type="submit"><i class="fa-solid fa-check"></i> Cadastrar usuário</button>
            </div>
        </form>
    </section>
@endsection
