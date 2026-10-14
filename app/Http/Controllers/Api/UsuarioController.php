<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\funcionario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(User::query()->latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['Administrador', 'Operador', 'Funcionário'])],
            'status' => ['required', Rule::in(['Ativo', 'Inativo'])],
        ]);

        $data['password'] = Hash::make($data['password']);
        $usuario = User::create($data);
        if ($usuario->role === 'Funcionário') {
            funcionario::create(['user_id' => $usuario->id, 'nome' => $usuario->name]);
        }

        return response()->json($usuario, 201);
    }

    public function show(User $usuario): JsonResponse
    {
        return response()->json($usuario);
    }

    public function update(Request $request, User $usuario): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => ['sometimes', 'required', 'string', 'min:8'],
            'role' => ['sometimes', 'required', Rule::in(['Administrador', 'Operador', 'Funcionário'])],
            'status' => ['sometimes', 'required', Rule::in(['Ativo', 'Inativo'])],
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $usuario->update($data);

        if ($usuario->role === 'Funcionário') {
            funcionario::updateOrCreate(['user_id' => $usuario->id], ['nome' => $usuario->name]);
        }

        return response()->json($usuario->refresh());
    }

    public function destroy(User $usuario): JsonResponse
    {
        if ($usuario->is(request()->user())) {
            return response()->json(['message' => 'Não é possível excluir o usuário conectado.'], 409);
        }
        $usuario->delete();
        return response()->json(null, 204);
    }
}
