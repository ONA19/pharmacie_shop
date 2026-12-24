<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Mot de passe oublié</h1>
            <p class="text-muted">Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-success">Envoyer le lien</button>
            </form>
        </div>
    </div>
</x-guest-layout>
