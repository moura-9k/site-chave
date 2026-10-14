@extends('layouts.app')

@section('title', 'Empréstimos')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">MOVIMENTAÇÕES</p><h1>Empréstimos</h1><p class="page-subtitle">Acompanhe as retiradas e devoluções de chaves.</p></div>
    </div>
    <section class="panel">
        @if ($emprestimos->isEmpty())
            <div class="empty-state">
                <span class="empty-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></span>
                <strong>Nenhum empréstimo registrado</strong>
                <p>As movimentações de chaves aparecerão aqui quando forem cadastradas.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Chave</th><th>Usuário</th><th>Data do empréstimo</th><th>Horário</th><th>Data de devolução</th><th>Status</th><th class="actions-heading">Ações</th></tr></thead>
                    <tbody>
                    @foreach ($emprestimos as $emprestimo)
                        <tr>
                            <td><strong>{{ $emprestimo->chave?->identificacao ?? $emprestimo->chave?->numero ?? 'Chave removida' }}</strong><span class="cell-muted">{{ $emprestimo->chave?->numero }}</span></td>
                            <td>{{ $emprestimo->funcionario?->nome ?? 'Usuário não informado' }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($emprestimo->data_retirada)->format('d/m/Y') }}</td>
                            <td>{{ substr($emprestimo->hora_retirada, 0, 5) }}</td>
                            <td>{{ $emprestimo->data_devolucao ? \Illuminate\Support\Carbon::parse($emprestimo->data_devolucao)->format('d/m/Y') : '—' }}</td>
                            <td><span @class(['status-pill', 'status-available' => $emprestimo->status === 'Devolvida', 'status-loaned' => $emprestimo->status === 'Em uso'])>{{ $emprestimo->status }}</span></td>
                            <td>
                                @if ($emprestimo->chave)
                                    <a class="icon-button" href="{{ route('chaves.show', $emprestimo->chave) }}" aria-label="Ver chave emprestada" title="Ver chave"><i class="fa-regular fa-eye"></i></a>
                                @else
                                    <span class="cell-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($emprestimos->hasPages())<div class="pagination-wrap">{{ $emprestimos->links('vendor.pagination.chaves') }}</div>@endif
        @endif
    </section>
@endsection
