<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro | SENAI Chaves</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/control.css') }}?v={{ filemtime(public_path('css/control.css')) }}">
</head>
<body class="auth-page">
    <main class="auth-layout">
        <section class="auth-visual">
            <a class="brand brand-light" href="{{ route('login') }}">
                <span class="brand-mark">SENAI</span><span class="brand-caption">CONTROLE DE CHAVES</span>
            </a>
            <div class="auth-visual-content">
                <span class="visual-kicker"><i class="fa-solid fa-shield-halved"></i> GEST&Atilde;O SEGURA E SIMPLES</span>
                <h1>Organiza&ccedil;&atilde;o que<br>abre caminhos.</h1>
                <p>Pe&ccedil;a seu acesso para acompanhar o controle de chaves da sua unidade.</p>
                <div class="visual-key-art" aria-hidden="true"><i class="fa-solid fa-key"></i></div>
            </div>
            <span class="visual-footer">SENAI &middot; Educa&ccedil;&atilde;o profissional que transforma</span>
        </section>

        <section class="auth-form-side">
            <form class="auth-card" method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="auth-heading">
                    <span class="auth-icon"><i class="fa-solid fa-user-plus"></i></span>
                    <p class="eyebrow">NOVO ACESSO</p>
                    <h2>Crie sua conta</h2>
                    <p>Depois do cadastro, um administrador precisa liberar seu acesso.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $errors->first() }}</span></div>
                @endif

                <div class="field">
                    <label for="name">Nome completo</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                    @error('email')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="password">Senha</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                    @error('password')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirmar senha</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
                <button class="button button-primary button-block" type="submit">Solicitar cadastro <i class="fa-solid fa-arrow-right"></i></button>
                <p class="register-hint"><a href="{{ route('login') }}">Voltar para entrar</a></p>
            </form>
        </section>
    </main>
</body>
</html>
