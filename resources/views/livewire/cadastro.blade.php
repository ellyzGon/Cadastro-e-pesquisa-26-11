<div>
    <nav class="navbar bg-muted-accent">
        <div class="container">
            <a class="navbar-brand"></a>
        </div>
    </nav>

    <div class="container mt-5 position-absolute top-50 start-50 translate-middle" style="max-width: 500px">

        <h3 class="text-center mb-4">Criar cadastro <i class="bi bi-person-check"></i></h3>

        @if (session()->has('sucesso'))
            <div class="alert alert-success">
                {{ session('sucesso') }}
            </div>
        @endif

        <form wire:submit="cadastrar">

            <div class="mb-3">
                <label>Nome</label>

                <input type="text" class="form-control @error('nome') is-invalid @enderror"
                    wire:model.live.debounce.500ms="nome">

                @error('nome')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>E-mail</label>

                <input type="email" class="form-control @error('email') is-invalid @enderror"
                    wire:model.live.debounce.500ms="email">

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <div class="mb-3">
                <label>Senha</label>

                <input type="password" class="form-control @error('senha') is-invalid @enderror"
                    wire:model.live.debounce.500ms="senha">

                @error('senha')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn-outline theme-accent w-100" wire:loading.attr="disabled"
                wire:target="cadastrar">

                <span wire:loading.remove wire:target="cadastrar">
                    Cadastrar
                </span>

                <span wire:loading wire:target="cadastrar">
                    Enviando...
                </span>

            </button>

        </form>
    </div>
</div>
