<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\funcionario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FuncionarioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(funcionario::with('usuario')->orderBy('nome')->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'cargo' => ['nullable', 'string', 'max:50'],
            'user_id' => ['nullable', 'integer', 'exists:users,id', 'unique:funcionarios,user_id'],
        ]);

        return response()->json(funcionario::create($data), 201);
    }

    public function show(funcionario $funcionario): JsonResponse
    {
        return response()->json($funcionario->load('usuario'));
    }

    public function update(Request $request, funcionario $funcionario): JsonResponse
    {
        $data = $request->validate([
            'nome' => ['sometimes', 'required', 'string', 'max:100'],
            'cargo' => ['sometimes', 'nullable', 'string', 'max:50'],
            'user_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id', Rule::unique('funcionarios', 'user_id')->ignoreModel($funcionario, 'id_funcionario')],
        ]);

        $funcionario->update($data);
        return response()->json($funcionario->refresh()->load('usuario'));
    }

    public function destroy(funcionario $funcionario): JsonResponse
    {
        if ($funcionario->emprestimos()->where('status', 'Em uso')->exists()) {
            return response()->json(['message' => 'O funcionário possui empréstimo em aberto.'], 409);
        }

        $funcionario->delete();
        return response()->json(null, 204);
    }
}
