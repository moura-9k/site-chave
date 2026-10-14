<?php

namespace App\Http\Controllers;

use App\Models\chaves;
use App\Models\emprestimo;
use App\Models\funcionario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmprestimosController extends Controller
{
    public function index(): View
    {
        return view('emprestimos.painel', [
            'emprestimos' => emprestimo::with(['funcionario', 'chave'])
                ->latest('data_retirada')
                ->paginate(10),
            'chavesDisponiveis' => chaves::where('status', 'Disponível')->orderBy('numero')->get(),
            'funcionarios' => funcionario::orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_chave' => ['required', 'integer', 'exists:chaves,id_chave'],
            'id_funcionario' => ['required', 'integer', 'exists:funcionarios,id_funcionario'],
            'data_retirada' => ['required', 'date', 'after_or_equal:today'],
            'hora_retirada' => ['required', 'date_format:H:i'],
        ]);

        DB::transaction(function () use ($data): void {
            $chave = chaves::whereKey($data['id_chave'])->lockForUpdate()->firstOrFail();

            if ($chave->status !== 'Disponível' || $chave->emprestimos()->where('status', 'Em uso')->exists()) {
                throw ValidationException::withMessages([
                    'id_chave' => 'Esta chave não está disponível para empréstimo.',
                ]);
            }

            $emprestimo = new emprestimo();
            $emprestimo->id_funcionario = $data['id_funcionario'];
            $emprestimo->id_chave = $chave->getKey();
            $emprestimo->data_retirada = $data['data_retirada'];
            $emprestimo->hora_retirada = $data['hora_retirada'];
            $emprestimo->status = 'Em uso';
            $emprestimo->save();

            $chave->status = 'Emprestada';
            $chave->save();
        });

        return redirect()->route('emprestimos.index')->with('sucesso', 'Empréstimo registrado com sucesso.');
    }

    public function devolver(emprestimo $emprestimo): RedirectResponse
    {
        DB::transaction(function () use ($emprestimo): void {
            $registro = emprestimo::whereKey($emprestimo->getKey())->lockForUpdate()->firstOrFail();

            if ($registro->status !== 'Em uso') {
                throw ValidationException::withMessages(['emprestimo' => 'Este empréstimo já foi devolvido.']);
            }

            $agora = now();
            $registro->data_devolucao = $agora->toDateString();
            $registro->hora_devolucao = $agora->format('H:i:s');
            $registro->status = 'Devolvida';
            $registro->save();

            $chave = chaves::whereKey($registro->id_chave)->lockForUpdate()->first();
            if ($chave) {
                $chave->status = 'Disponível';
                $chave->save();
            }
        });

        return redirect()->route('emprestimos.index')->with('sucesso', 'Devolução registrada com sucesso.');
    }
}
