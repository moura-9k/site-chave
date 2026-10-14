<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Primeiro acesso | SENAI Chaves</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/control.css') }}">
</head>
<body class="auth-page">
    <main class="auth-layout">
        <section class="auth-visual">
            <a class="brand brand-light" href="{{ route('login') }}"><span class="brand-mark">SENAI</span><span class="brand-caption">CONTROLE DE CHAVES</span></a>
            <div class="auth-visual-content">
                <span class="visual-kicker"><i class="fa-solid fa-shield-halved"></i> CONFIGURAÇÃO INICIAL</span>
                <h1>Seu espaço.<br>Seu controle.</h1>
                <p>Crie a conta de administrador para configurar o sistema de controle de chaves da unidade.</p>
                <div class="visual-key-art" aria-hidden="true"><i class="fa-solid fa-key"></i></div>
            </div>
            <span class="visual-footer">SENAI &middot; Educação profissional que transforma</span>
        </section>
        <section class="auth-form-side">
            <form class="auth-card" method="POST" action="{{ route('setup.store') }}">
                @csrf
                <div class="auth-heading">
                    <span class="auth-icon"><i class="fa-solid fa-user-shield"></i></span>
                    <p class="eyebrow">PRIMEIRO ACESSO</p>
                    <h2>Criar administrador</h2>
                    <p>Esta configuração fica disponível somente enquanto não houver usuários cadastrados.</p>
                </div>
                @if ($errors->any())
                    <div class="alert alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><span>Revise os campos destacados.</span></div>
                @endif
                <div class="field">
                    <label for="name">Nome completo</label>
                    <div class="input-icon"><i class="fa-regular fa-user"></i><input id="name" name="name" value="{{ old('name') }}" placeholder="Seu nome" autocomplete="name" required></div>
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="email">E-mail</label>
                    <div class="input-icon"><i class="fa-regular fa-envelope"></i><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nome@senai.br" autocomplete="email" required></div>
                    @error('email')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="password">Senha <span class="label-note">mínimo de 8 caracteres</span></label>
                    <div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password" name="password" type="password" autocomplete="new-password" required></div>
                    @error('password')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirmar senha</label>
                    <div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                </div>
                <button class="button button-primary button-block" type="submit">Criar conta e acessar <i class="fa-solid fa-arrow-right"></i></button>
                <p class="auth-footnote"><a href="{{ route('login') }}">Voltar para o login</a></p>
            </form>
        </section>
    </main>
</body>
</html>
