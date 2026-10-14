@extends('layouts.app')

@section('title', 'Empréstimos')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">MOVIMENTAÇÕES</p><h1>Empréstimos</h1><p class="page-subtitle">Registre retiradas e acompanhe as devoluções de chaves.</p></div>
    </div>
    @error('emprestimo')<div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></div>@enderror

    <section class="panel form-panel" style="margin-bottom: 22px">
        <div class="panel-heading"><div><h2>Novo empréstimo</h2><p>Selecione uma chave disponível e o funcionário responsável.</p></div></div>
        @if ($chavesDisponiveis->isEmpty() || $funcionarios->isEmpty())
            <p class="empty-state">{{ $chavesDisponiveis->isEmpty() ? 'Não há chaves disponíveis para emprestar.' : 'Cadastre um funcionário antes de registrar o empréstimo.' }}</p>
        @else
            <form method="POST" action="{{ route('emprestimos.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="id_chave">Chave <span class="required">*</span></label>
                        <select id="id_chave" name="id_chave" required>
                            <option value="">Selecione uma chave</option>
                            @foreach ($chavesDisponiveis as $chave)
                                <option value="{{ $chave->id_chave }}" @selected(old('id_chave') == $chave->id_chave)>{{ $chave->identificacao }} — nº {{ $chave->numero }}</option>
                            @endforeach
                        </select>
                        @error('id_chave')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="id_funcionario">Funcionário <span class="required">*</span></label>
                        <select id="id_funcionario" name="id_funcionario" required>
                            <option value="">Selecione um funcionário</option>
                            @foreach ($funcionarios as $funcionario)
                                <option value="{{ $funcionario->id_funcionario }}" @selected(old('id_funcionario') == $funcionario->id_funcionario)>{{ $funcionario->nome }}</option>
                            @endforeach
                        </select>
                        @error('id_funcionario')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="data_retirada">Data para retirar <span class="required">*</span></label>
                        <input id="data_retirada" name="data_retirada" type="date" min="{{ now()->format('Y-m-d') }}" value="{{ old('data_retirada', now()->format('Y-m-d')) }}" required>
                        @error('data_retirada')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="hora_retirada">Horário para retirar <span class="required">*</span></label>
                        <input id="hora_retirada" name="hora_retirada" type="time" value="{{ old('hora_retirada', now()->format('H:i')) }}" required>
                        @error('hora_retirada')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="form-actions"><button class="button button-primary" type="submit"><i class="fa-solid fa-key"></i> Registrar empréstimo</button></div>
            </form>
        @endif
    </section>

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
                    <thead><tr><th>Chave</th><th>Funcionário</th><th>Data do empréstimo</th><th>Horário</th><th>Data de devolução</th><th>Status</th><th class="actions-heading">Ações</th></tr></thead>
                    <tbody>
                    @foreach ($emprestimos as $emprestimo)
                        <tr>
                            <td><strong>{{ $emprestimo->chave?->identificacao ?? $emprestimo->chave?->numero ?? 'Chave removida' }}</strong><span class="cell-muted">{{ $emprestimo->chave?->numero }}</span></td>
                            <td>{{ $emprestimo->funcionario?->nome ?? 'Funcionário não informado' }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($emprestimo->data_retirada)->format('d/m/Y') }}</td>
                            <td>{{ substr($emprestimo->hora_retirada, 0, 5) }}</td>
                            <td>{{ $emprestimo->data_devolucao ? \Illuminate\Support\Carbon::parse($emprestimo->data_devolucao)->format('d/m/Y') . ' às ' . substr($emprestimo->hora_devolucao, 0, 5) : '—' }}</td>
                            <td><span @class(['status-pill', 'status-available' => $emprestimo->status === 'Devolvida', 'status-loaned' => $emprestimo->status === 'Em uso'])>{{ $emprestimo->status }}</span></td>
                            <td>
                                @if ($emprestimo->chave)
                                    <a class="icon-button" href="{{ route('chaves.show', $emprestimo->chave) }}" aria-label="Ver chave emprestada" title="Ver chave"><i class="fa-regular fa-eye"></i></a>
                                @endif
                                @if ($emprestimo->status === 'Em uso')
                                    <form method="POST" action="{{ route('emprestimos.devolver', $emprestimo) }}" style="display:inline">
                                        @csrf @method('PATCH')
                                        <button class="button button-secondary" type="submit">Registrar devolução</button>
                                    </form>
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
