<section class="card-body">
    <h2 class="h5 text-danger">Supprimer le compte</h2>
    <p class="text-muted">Cette action est définitive.</p>
    <form method="POST" action="{{ route('profile.destroy') }}">
        @csrf
        @method('DELETE')
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe actuel</label>
            <input id="password" name="password" type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" required>
            @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer définitivement ce compte ?')">Supprimer</button>
    </form>
</section>
