@extends('layouts.app')

@section('title', 'Chaves')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">INVENTÁRIO</p><h1>Chaves cadastradas</h1><p class="page-subtitle">Gerencie e acompanhe as chaves da sua unidade.</p></div>
        <a class="button button-primary" href="{{ route('chaves.create') }}"><i class="fa-solid fa-plus"></i> Cadastrar nova chave</a>
    </div>
    <section class="panel">
        <form class="table-toolbar" method="GET" action="{{ route('chaves.index') }}">
            <div class="search-field"><i class="fa-solid fa-magnifying-glass"></i><input type="search" name="busca" value="{{ request('busca') }}" placeholder="Pesquisar por identificação, local ou número"></div>
            <select name="status" aria-label="Filtrar por status">
                <option value="">Todos os status</option>
                @foreach (['Disponível', 'Emprestada', 'Manutenção'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="button button-secondary" type="submit"><i class="fa-solid fa-filter"></i> Filtrar</button>
            @if (request()->hasAny(['busca', 'status']))<a class="button button-quiet" href="{{ route('chaves.index') }}">Limpar</a>@endif
        </form>
        @if ($chaves->isEmpty())
            <div class="empty-state">
                <span class="empty-icon"><i class="fa-solid fa-key"></i></span>
                <strong>{{ request()->hasAny(['busca', 'status']) ? 'Nenhuma chave encontrada' : 'Seu inventário está vazio' }}</strong>
                <p>{{ request()->hasAny(['busca', 'status']) ? 'Altere os filtros ou tente outro termo.' : 'Cadastre a primeira chave para começar a organizar seu inventário.' }}</p>
                @unless (request()->hasAny(['busca', 'status']))<a class="button button-primary" href="{{ route('chaves.create') }}"><i class="fa-solid fa-plus"></i> Cadastrar nova chave</a>@endunless
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Identificação</th><th>Local</th><th>Número</th><th>Descrição</th><th>Status</th><th class="actions-heading">Ações</th></tr></thead>
                    <tbody>
                    @foreach ($chaves as $chave)
                        <tr>
                            <td>
                                <div class="key-cell">
                                    <span class="key-avatar key-avatar-{{ $chave->id % 4 }}" aria-hidden="true"><i class="fa-solid fa-key"></i></span>
                                    <strong>{{ $chave->identificacao }}</strong>
                                </div>
                            </td>
                            <td>{{ $chave->local }}</td>
                            <td><span class="number-tag">{{ $chave->numero }}</span></td>
                            <td class="description-cell">{{ $chave->descricao ?: '—' }}</td>
                            <td>
                                <span @class(['status-pill', 'status-available' => $chave->status === 'Disponível', 'status-loaned' => $chave->status === 'Emprestada', 'status-maintenance' => $chave->status === 'Manutenção'])>{{ $chave->status }}</span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="icon-button" href="{{ route('chaves.show', $chave) }}" aria-label="Visualizar {{ $chave->identificacao }}" title="Visualizar"><i class="fa-regular fa-eye"></i></a>
                                    <a class="icon-button" href="{{ route('chaves.edit', $chave) }}" aria-label="Editar {{ $chave->identificacao }}" title="Editar"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <form method="POST" action="{{ route('chaves.destroy', $chave) }}" data-confirm="Excluir esta chave?">
                                        @csrf @method('DELETE')
                                        <button class="icon-button danger-button" type="submit" aria-label="Excluir {{ $chave->identificacao }}" title="Excluir"><i class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($chaves->hasPages())<div class="pagination-wrap">{{ $chaves->links('vendor.pagination.chaves') }}</div>@endif
        @endif
    </section>
@endsection
