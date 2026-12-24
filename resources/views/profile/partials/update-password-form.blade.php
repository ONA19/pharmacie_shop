<section class="card-body">
    <h2 class="h5">Changer le mot de passe</h2>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">Mot de passe actuel</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
            @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="update_password_password" class="form-label">Nouveau mot de passe</label>
            <input id="update_password_password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
            @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">Confirmation</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Changer le mot de passe</button>
        @if (session('status') === 'password-updated')
            <span class="text-success ms-2">Mot de passe changé.</span>
        @endif
    </form>
</section>
