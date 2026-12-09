@extends('layouts.app')

@section('title', 'Usuários')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">ACESSOS</p><h1>Usuários</h1><p class="page-subtitle">Gerencie as pessoas com acesso ao sistema.</p></div>
        <a class="button button-primary" href="{{ route('usuarios.create') }}"><i class="fa-solid fa-plus"></i> Cadastrar usuário</a>
    </div>
    <section class="panel">
        @if ($usuarios->isEmpty())
            <div class="empty-state">
                <span class="empty-icon"><i class="fa-solid fa-users"></i></span>
                <strong>Nenhum usuário cadastrado</strong>
                <p>Adicione usuários para organizar os acessos ao sistema.</p>
                <a class="button button-primary" href="{{ route('usuarios.create') }}"><i class="fa-solid fa-plus"></i> Cadastrar usuário</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nome</th><th>E-mail</th><th>Tipo / perfil</th><th>Status</th><th class="actions-heading">Ações</th></tr></thead>
                    <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    @if ($usuario->profile_photo_path)
                                        <img class="mini-avatar" src="{{ asset('storage/' . $usuario->profile_photo_path) }}" alt="Foto de {{ $usuario->name }}">
                                    @else
                                        <span class="mini-avatar">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</span>
                                    @endif
                                    <strong>{{ $usuario->name }}</strong>@if ($usuario->is(auth()->user()))<span class="you-tag">Você</span>@endif
                                </div>
                            </td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->role }}</td>
                            <td><span @class(['status-pill', 'status-available' => $usuario->status === 'Ativo', 'status-inactive' => $usuario->status === 'Inativo'])>{{ $usuario->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="icon-button" href="{{ route('usuarios.edit', $usuario) }}" aria-label="Editar {{ $usuario->name }}" title="Editar"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" data-confirm="Excluir este usuário?">
                                        @csrf @method('DELETE')
                                        <button class="icon-button danger-button" type="submit" aria-label="Excluir {{ $usuario->name }}" title="Excluir"><i class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($usuarios->hasPages())<div class="pagination-wrap">{{ $usuarios->links('vendor.pagination.chaves') }}</div>@endif
        @endif
    </section>
@endsection
