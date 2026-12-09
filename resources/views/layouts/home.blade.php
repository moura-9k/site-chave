<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Início') | SENAI Chaves</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/control.css') }}?v={{ filemtime(public_path('css/control.css')) }}">
</head>
<body class="home-page">
    <header class="home-header">
        <a class="home-brand" href="{{ route('dashboard') }}" aria-label="SENAI Controle de Chaves - Início">
            <span>SENAI</span><i></i><small>CHAVES</small>
        </a>
        <nav class="home-nav" aria-label="Navegação principal">
            <a class="home-nav-link active" href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Início</a>
            <a class="home-nav-link" href="{{ route('usuarios.index') }}"><i class="fa-solid fa-users"></i> Usuários</a>
            <a class="home-nav-link" href="{{ route('chaves.index') }}"><i class="fa-solid fa-key"></i> Chaves</a>
            <a class="home-nav-link" href="{{ route('emprestimos.index') }}"><i class="fa-solid fa-clipboard-list"></i> Empréstimos</a>
        </nav>
        <div class="home-account">
            <span>Olá, <strong>{{ explode(' ', auth()->user()->name)[0] }}</strong></span>
            <a class="home-profile-link" href="{{ route('profile.photo.edit') }}" aria-label="Abrir minha foto de perfil" title="Minha foto de perfil">
                @if (auth()->user()->profile_photo_path)
                    <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="">
                @else
                    <span>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                @endif
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="home-account-button" type="submit" aria-label="Sair da conta" title="Sair da conta">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </header>

    <main class="home-main">
        @include('partials.alerts')
        @yield('content')
    </main>

    <footer class="home-footer">SENAI 2026 &middot; Sistema de Controle de Chaves</footer>
</body>
</html>
