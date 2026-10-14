@csrf
<div class="form-grid">
    <div class="field">
        <label for="identificacao">Identificação da chave <span class="required">*</span></label>
        <input id="identificacao" name="identificacao" value="{{ old('identificacao', $chave->identificacao ?? '') }}" placeholder="Ex.: Laboratório de informática" required>
        @error('identificacao')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="local">Local <span class="required">*</span></label>
        <input id="local" name="local" value="{{ old('local', $chave->local ?? '') }}" placeholder="Ex.: Bloco A, sala 12" required>
        @error('local')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="numero">Número da chave <span class="required">*</span></label>
        <input id="numero" name="numero" type="number" min="1" max="2147483647" step="1" value="{{ old('numero', $chave->numero ?? '') }}" placeholder="Ex.: 101" required>
        @error('numero')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field">
        <label for="status">Status <span class="required">*</span></label>
        <select id="status" name="status" required>
            @foreach (['Disponível', 'Emprestada', 'Manutenção'] as $status)
                <option value="{{ $status }}" @selected(old('status', $chave->status ?? 'Disponível') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <div class="field field-full">
        <label for="descricao">Descrição <span class="label-note">opcional</span></label>
        <textarea id="descricao" name="descricao" rows="4" maxlength="100" placeholder="Adicione detalhes para facilitar a identificação">{{ old('descricao', $chave->descricao ?? '') }}</textarea>
        @error('descricao')<small class="field-error">{{ $message }}</small>@enderror
    </div>
</div>
