@extends('layouts.app')

@section('title', 'Cadastro de Usuário')

@section('page-styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="container py-4">
<div class="row">
<div class="col-12 col-lg-8">
<h1 class="h3 mb-4">Cadastro de usuário</h1>
<form method="POST" action="{{ route('usuarios.store') }}">
@csrf
<div class="mb-3">
<label for="name" class="form-label">Nome completo</label>
<input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" autocomplete="name" required>
@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
<label for="email" class="form-label">E-mail</label>
<input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" required>
@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
<label for="role" class="form-label">Tipo / perfil</label>
<select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
@foreach (['Administrador', 'Funcionário'] as $role)
<option value="{{ $role }}" @selected(old('role', 'Funcionário') === $role)>{{ $role }}</option>
@endforeach
</select>
@error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
<label for="status" class="form-label">Status</label>
<select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
@foreach (['Ativo', 'Inativo'] as $status)
<option value="{{ $status }}" @selected(old('status', 'Ativo') === $status)>{{ $status }}</option>
@endforeach
</select>
@error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
<label for="password" class="form-label">Senha</label>
<input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-4">
<label for="password_confirmation" class="form-label">Confirmar senha</label>
<input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
</div>
<div class="d-flex gap-2">
<a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
<button type="submit" class="btn btn-primary">Cadastrar usuário</button>
</div>
</form>
</div>
</div>
</div>
@endsection
