<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Réinitialiser le mot de passe</h1>
            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmation</label>
                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required>
                </div>
                <button type="submit" class="btn btn-success">Réinitialiser</button>
            </form>
        </div>
    </div>
</x-guest-layout>
