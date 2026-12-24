<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Confirmation requise</h1>
            <p class="text-muted">Cette zone est protégée. Confirmez votre mot de passe.</p>
            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-success">Confirmer</button>
            </form>
        </div>
    </div>
</x-guest-layout>
