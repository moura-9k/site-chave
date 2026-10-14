@extends('layouts.home')

@section('title', 'Início')

@section('content')
    <section class="home-intro">
        <p class="home-eyebrow">BEM-VINDO AO</p>
        <h1>Sistema de<br>Controle de Chaves</h1>
        <p class="home-description">Gerencie usuários, chaves e empréstimos de forma simples, rápida e segura. Uma solução moderna para o controle de acessos da instituição.</p>
        <span class="home-accent" aria-hidden="true"></span>
    </section>

    <section class="home-cards" aria-label="Acessos do sistema">
        <article class="home-card">
            <span class="home-card-icon"><i class="fa-solid fa-users"></i></span>
            <h2>Usuários</h2>
            <p>Cadastre, edite e gerencie os usuários do sistema, garantindo níveis de acesso e controle precisos de perfil.</p>
            <a class="home-card-link" href="{{ route('usuarios.index') }}">Acessar <i class="fa-solid fa-arrow-right"></i></a>
        </article>
        <article class="home-card">
            <span class="home-card-icon"><i class="fa-solid fa-key"></i></span>
            <h2>Chaves</h2>
            <p>Gerencie o cadastro, status, números e a disponibilidade em tempo real das chaves físicas da instituição.</p>
            <a class="home-card-link" href="{{ route('chaves.index') }}">Acessar <i class="fa-solid fa-arrow-right"></i></a>
        </article>
        <article class="home-card">
            <span class="home-card-icon"><i class="fa-regular fa-clipboard"></i></span>
            <h2>Empréstimos</h2>
            <p>Registre retiradas, devoluções e acompanhe o histórico completo de empréstimos de chaves de forma rápida.</p>
            <a class="home-card-link" href="{{ route('emprestimos.index') }}">Acessar <i class="fa-solid fa-arrow-right"></i></a>
        </article>
    </section>
@endsection
