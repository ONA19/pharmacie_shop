<section class="card-body">
    <h2 class="h5">Informations du profil</h2>
    <p class="text-muted">Mettre à jour le nom et l'adresse e-mail du compte.</p>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')
        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="form-text">Adresse non vérifiée. <button form="send-verification" type="submit" class="btn btn-link btn-sm p-0 align-baseline">Renvoyer le lien</button></div>
            @endif
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        @if (session('status') === 'profile-updated')
            <span class="text-success ms-2">Profil enregistré.</span>
        @endif
    </form>
</section>
