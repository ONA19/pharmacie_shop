<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Vérifiez votre adresse e-mail</h1>
            <p>Un lien de vérification a été envoyé à votre adresse. Consultez vos e-mails puis cliquez sur le lien.</p>
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">Un nouveau lien vient d'être envoyé.</div>
            @endif
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-success">Renvoyer le lien</button>
                </form>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">Déconnexion</button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
