<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\chaves;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChaveController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(chaves::query()->orderBy('numero')->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identificacao' => ['required', 'string', 'max:50'],
            'local' => ['required', 'string', 'max:100'],
            'numero' => ['required', 'integer', 'between:1,2147483647', 'unique:chaves,numero'],
            'descricao' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', Rule::in(['Disponível', 'Emprestada', 'Manutenção'])],
        ]);

        return response()->json(chaves::create($data), 201);
    }

    public function show(chaves $chave): JsonResponse
    {
        return response()->json($chave);
    }

    public function update(Request $request, chaves $chave): JsonResponse
    {
        $data = $request->validate([
            'identificacao' => ['sometimes', 'required', 'string', 'max:50'],
            'local' => ['sometimes', 'required', 'string', 'max:100'],
            'numero' => ['sometimes', 'required', 'integer', 'between:1,2147483647', Rule::unique('chaves', 'numero')->ignoreModel($chave)],
            'descricao' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', Rule::in(['Disponível', 'Emprestada', 'Manutenção'])],
        ]);

        if (isset($data['status']) && $data['status'] !== 'Emprestada' && $chave->emprestimos()->where('status', 'Em uso')->exists()) {
            return response()->json(['message' => 'A chave possui empréstimo em aberto.'], 409);
        }

        $chave->update($data);
        return response()->json($chave->refresh());
    }

    public function destroy(chaves $chave): JsonResponse
    {
        if ($chave->emprestimos()->where('status', 'Em uso')->exists()) {
            return response()->json(['message' => 'Não é possível excluir uma chave com empréstimo em aberto.'], 409);
        }

        $chave->delete();
        return response()->json(null, 204);
    }
}
