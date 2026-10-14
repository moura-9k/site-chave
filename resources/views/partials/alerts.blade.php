@if (session('sucesso'))
    <div class="alert alert-success" role="status">
        <i class="fa-solid fa-circle-check"></i><span>{{ session('sucesso') }}</span>
    </div>
@endif
@if (session('erro'))
    <div class="alert alert-error" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i><span>{{ session('erro') }}</span>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>Revise os campos destacados e tente novamente.</span>
    </div>
@endif
