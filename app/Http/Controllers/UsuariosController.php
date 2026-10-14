<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\funcionario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuariosController extends Controller
{
    public function index(): View
    {
        return view('usuarios.index', [
            'usuarios' => User::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('usuarios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['Administrador', 'Operador', 'Funcionário'])],
            'status' => ['required', Rule::in(['Ativo', 'Inativo'])],
        ]);

        $data['password'] = Hash::make($data['password']);
        $usuario = User::create($data);

        if ($usuario->role === 'Funcionário') {
            funcionario::create([
                'user_id' => $usuario->id,
                'nome' => $usuario->name,
            ]);
        }

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário cadastrado com sucesso.');
    }

    public function edit(User $usuario): View
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['Administrador', 'Operador', 'Funcionário'])],
            'status' => ['required', Rule::in(['Ativo', 'Inativo'])],
        ]);

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $usuario->update($data);

        if ($usuario->role === 'Funcionário') {
            funcionario::updateOrCreate(
                ['user_id' => $usuario->id],
                ['nome' => $usuario->name]
            );
        }

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        if ($usuario->is(auth()->user())) {
            return back()->with('erro', 'Não é possível excluir o usuário conectado.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário excluído com sucesso.');
    }
}
