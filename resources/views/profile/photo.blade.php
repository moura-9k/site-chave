@extends('layouts.app')

@section('title', 'Minha foto')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">MINHA CONTA</p><h1>Foto de perfil</h1><p class="page-subtitle">Adicione ou troque a imagem que aparece junto ao seu nome.</p></div>
    </div>

    <section class="panel profile-photo-panel">
        <div class="profile-photo-preview">
            @if (auth()->user()->profile_photo_path)
                <img class="profile-photo-large" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Foto de perfil de {{ auth()->user()->name }}">
            @else
                <span class="profile-photo-large profile-photo-initial">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            @endif
            <div class="profile-photo-info">
                <span class="profile-photo-label">FOTO ATUAL</span>
                <h2>{{ auth()->user()->name }}</h2>
                <p>JPG, PNG ou WEBP <span aria-hidden="true">&middot;</span> at&eacute; 2 MB</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="profile-photo-form">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="photo">Escolha uma nova imagem</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required>
                @error('photo')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="form-actions">
                @if (auth()->user()->profile_photo_path)
                    <button class="button button-secondary profile-photo-remove" type="submit" form="remove-profile-photo"><i class="fa-regular fa-trash-can"></i> Remover foto</button>
                @endif
                <button class="button button-primary" type="submit"><i class="fa-solid fa-upload"></i> Salvar foto</button>
            </div>
        </form>
        @if (auth()->user()->profile_photo_path)
            <form id="remove-profile-photo" method="POST" action="{{ route('profile.photo.destroy') }}" data-confirm="Remover sua foto de perfil?">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </section>
@endsection
