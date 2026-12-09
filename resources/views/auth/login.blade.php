<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar | SENAI Chaves</title>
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
                <span class="visual-kicker"><i class="fa-solid fa-shield-halved"></i> GESTÃO SEGURA E SIMPLES</span>
                <h1>Organização que<br>abre caminhos.</h1>
                <p>Controle de chaves, empréstimos e acessos da sua unidade em um só lugar.</p>
                <div class="visual-key-art" aria-hidden="true"><i class="fa-solid fa-key"></i></div>
            </div>
            <span class="visual-footer">SENAI &middot; Educação profissional que transforma</span>
        </section>

        <section class="auth-form-side">
            <form class="auth-card" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="auth-heading">
                    <span class="auth-icon"><i class="fa-solid fa-arrow-right-to-bracket"></i></span>
                    <p class="eyebrow">BEM-VINDO DE VOLTA</p>
                    <h2>Acesse sua conta</h2>
                    <p>Entre com seu usuário e senha para continuar.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="status"><i class="fa-solid fa-circle-check"></i><span>{{ session('status') }}</span></div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i><span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="field">
                    <label for="usuario">Usuário ou e-mail</label>
                    <div class="input-icon">
                        <i class="fa-regular fa-user"></i>
                        <input id="usuario" name="usuario" type="text" value="{{ old('usuario') }}" placeholder="seu.usuario ou e-mail" autocomplete="username" required autofocus>
                    </div>
                    @error('usuario')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="password">Senha</label>
                    <div class="input-icon">
                        <i class="fa-solid fa-lock"></i>
                        <input id="password" name="password" type="password" placeholder="Digite sua senha" autocomplete="current-password" required>
                    </div>
                    @error('password')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <label class="remember-row"><input type="checkbox" name="remember" value="1"><span>Manter conectado</span></label>
                <button class="button button-primary button-block" type="submit">Entrar <i class="fa-solid fa-arrow-right"></i></button>
                <p class="register-hint">Ainda n&atilde;o tem uma conta? <a href="{{ route('register') }}">Cadastre-se</a></p>
                @if (! \App\Models\User::query()->exists())
                    <p class="setup-hint">Primeiro acesso? <a href="{{ route('setup') }}">Cadastre o administrador da unidade</a>.</p>
                @endif
                <p class="auth-footnote">Acesso restrito a usuários autorizados.</p>
            </form>
        </section>
    </main>
</body>
</html>
