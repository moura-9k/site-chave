<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($credentials['usuario'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $authenticated = Auth::attempt([
            $field => $credentials['usuario'],
            'password' => $credentials['password'],
            'status' => 'Ativo',
        ], $request->boolean('remember'));

        if (! $authenticated) {
            return back()->withErrors([
                'usuario' => 'Usuário ou senha inválidos.',
            ])->onlyInput('usuario');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function setup(): View|RedirectResponse
    {
        if (User::query()->exists()) {
            return redirect()->route('login');
        }

        return view('auth.setup');
    }

    public function storeFirstUser(Request $request): RedirectResponse
    {
        if (User::query()->exists()) {
            abort(404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            ...$data,
            'role' => 'Administrador',
            'status' => 'Ativo',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
