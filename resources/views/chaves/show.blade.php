@extends('layouts.app')

@section('title', 'Detalhes da chave')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">INVENTÁRIO</p><h1>Detalhes da chave</h1><p class="page-subtitle">Informações completas do item cadastrado.</p></div>
        <a class="text-link back-link" href="{{ route('chaves.index') }}"><i class="fa-solid fa-arrow-left"></i> Voltar para chaves</a>
    </div>
    <section class="panel detail-panel">
        <div class="detail-title">
            <span class="detail-key-icon"><i class="fa-solid fa-key"></i></span>
            <div><p class="eyebrow">CHAVE {{ $chave->numero }}</p><h2>{{ $chave->identificacao }}</h2></div>
            <span @class(['status-pill', 'status-available' => $chave->status === 'Disponível', 'status-loaned' => $chave->status === 'Emprestada', 'status-maintenance' => $chave->status === 'Manutenção'])>{{ $chave->status }}</span>
        </div>
        <dl class="detail-grid">
            <div><dt>Identificação</dt><dd>{{ $chave->identificacao }}</dd></div>
            <div><dt>Local</dt><dd>{{ $chave->local }}</dd></div>
            <div><dt>Número da chave</dt><dd>{{ $chave->numero }}</dd></div>
            <div><dt>Cadastrada em</dt><dd>{{ $chave->created_at?->format('d/m/Y') ?? '—' }}</dd></div>
            <div class="detail-full"><dt>Descrição</dt><dd>{{ $chave->descricao ?: 'Nenhuma descrição informada.' }}</dd></div>
        </dl>
        <div class="form-actions">
            <a class="button button-secondary" href="{{ route('chaves.index') }}">Voltar</a>
            <a class="button button-primary" href="{{ route('chaves.edit', $chave) }}"><i class="fa-regular fa-pen-to-square"></i> Editar chave</a>
        </div>
    </section>
@endsection
