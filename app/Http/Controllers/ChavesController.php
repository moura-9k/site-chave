<?php

namespace App\Http\Controllers;

use App\Models\chaves;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ChavesController extends Controller
{
    public function index(Request $request): View
    {
        $chaves = chaves::query()
            ->when($request->filled('busca'), function ($query) use ($request) {
                $search = $request->string('busca')->toString();
                $query->where(function ($query) use ($search) {
                    $query->where('identificacao', 'like', "%{$search}%")
                        ->orWhere('local', 'like', "%{$search}%")
                        ->orWhere('numero', 'like', "%{$search}%")
                        ->orWhere('descricao', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('chaves.index', compact('chaves'));
    }

    public function create(): View
    {
        return view('chaves.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'identificacao' => ['required', 'string', 'max:50'],
            'local' => ['required', 'string', 'max:100'],
            'numero' => ['required', 'integer', 'between:1,2147483647', 'unique:chaves,numero'],
            'descricao' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['Disponível', 'Emprestada', 'Manutenção'])],
        ]);

        chaves::create([
            'identificacao' => $request->identificacao,
            'local' => $request->local,
            'numero' => (int) $request->numero,
            'descricao' => $request->descricao,
            'status' => $request->status
        ]);

        return redirect()
            ->route('chaves.index')
            ->with('sucesso', 'Chave cadastrada com sucesso!');
    }

    public function show(chaves $chave): View
    {
        return view('chaves.show', compact('chave'));
    }

    public function edit(chaves $chave): View
    {
        return view('chaves.edit', compact('chave'));
    }

    public function update(Request $request, chaves $chave): RedirectResponse
    {
        $data = $request->validate([
            'identificacao' => ['required', 'string', 'max:50'],
            'local' => ['required', 'string', 'max:100'],
            'numero' => ['required', 'integer', 'between:1,2147483647', Rule::unique('chaves', 'numero')->ignoreModel($chave)],
            'descricao' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['Disponível', 'Emprestada', 'Manutenção'])],
        ]);

        $chave->update($data);

        return redirect()->route('chaves.index')->with('sucesso', 'Chave atualizada com sucesso.');
    }

    public function destroy(chaves $chave): RedirectResponse
    {
        if ($chave->emprestimos()->where('status', 'Em uso')->exists()) {
            return back()->with('erro', 'Não é possível excluir uma chave com empréstimo em aberto.');
        }

        $chave->delete();

        return redirect()->route('chaves.index')->with('sucesso', 'Chave excluída com sucesso.');
    }
}