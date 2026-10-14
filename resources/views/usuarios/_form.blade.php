@csrf
<div class="form-grid">
    <div class="field">
        <label for="name">Nome completo <span class="required">*</span></label>
        <input id="name" name="name" value="{{ old('name', $usuario->name ?? '') }}" placeholder="Nome do usuário" autocomplete="name" required>
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="email">E-mail <span class="required">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $usuario->email ?? '') }}" placeholder="nome@senai.br" autocomplete="email" required>
        @error('email')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="role">Tipo / perfil <span class="required">*</span></label>
        <select id="role" name="role" required>
            @foreach (['Administrador', 'Funcionário'] as $role)
                <option value="{{ $role }}" @selected(old('role', $usuario->role ?? 'Funcionário') === $role)>{{ $role }}</option>
            @endforeach
        </select>
        @error('role')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="status">Status <span class="required">*</span></label>
        <select id="status" name="status" required>
            @foreach (['Ativo', 'Inativo'] as $status)
                <option value="{{ $status }}" @selected(old('status', $usuario->status ?? 'Ativo') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="password">Senha @if (! isset($usuario))<span class="required">*</span>@else<span class="label-note">deixe em branco para manter a atual</span>@endif</label>
        <input id="password" name="password" type="password" autocomplete="new-password" @required(! isset($usuario))>
        @error('password')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="password_confirmation">Confirmar senha @if (! isset($usuario))<span class="required">*</span>@endif</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(! isset($usuario))>
    </div>
</div>
