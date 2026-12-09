<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel') | SENAI Chaves</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @yield('page-styles')
    <link rel="stylesheet" href="{{ asset('css/control.css') }}?v={{ filemtime(public_path('css/control.css')) }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">SENAI</span>
                <span class="brand-caption">CONTROLE DE CHAVES</span>
            </a>

            <div class="nav-label">MENU PRINCIPAL</div>
            <nav class="side-nav" aria-label="Navegação principal">
                <a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>
                    <i class="fa-solid fa-house"></i><span>Início</span>
                </a>
                <a href="{{ route('usuarios.index') }}" @class(['nav-link', 'active' => request()->routeIs('usuarios.*')])>
                    <i class="fa-solid fa-users"></i><span>Usuários</span>
                </a>
                <a href="{{ route('chaves.index') }}" @class(['nav-link', 'active' => request()->routeIs('chaves.*')])>
                    <i class="fa-solid fa-key"></i><span>Chaves</span>
                </a>
                <a href="{{ route('emprestimos.index') }}" @class(['nav-link', 'active' => request()->routeIs('emprestimos.*')])>
                    <i class="fa-solid fa-arrow-right-arrow-left"></i><span>Empréstimos</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-note">
                    <i class="fa-regular fa-circle-check"></i>
                    <span>Ambiente de controle<br><strong>Unidade SENAI</strong></span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-link logout-link" type="submit">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i><span>Sair da conta</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="breadcrumb"><span>Painel</span><i class="fa-solid fa-chevron-right"></i><strong>@yield('title', 'Início')</strong></div>
                <div class="topbar-user">
                    <span class="topbar-user-name">{{ auth()->user()->name }}</span>
                    <a href="{{ route('profile.photo.edit') }}" class="avatar-link" aria-label="Alterar foto de perfil" title="Alterar foto de perfil">
                        @if (auth()->user()->profile_photo_path)
                            <img class="avatar" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Foto de {{ auth()->user()->name }}">
                        @else
                            <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                    </a>
                </div>
            </header>

            <main class="page-content">
                @include('partials.alerts')
                @yield('content')
            </main>
            <footer class="footer">SENAI &middot; Sistema de Controle de Chaves</footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="{{ asset('js/control.js') }}?v={{ filemtime(public_path('js/control.js')) }}" defer></script>
</body>
</html>
