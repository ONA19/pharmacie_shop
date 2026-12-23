<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte — Medi-Express</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}body{font-family:'DM Sans',sans-serif;background:#f4f7f6;color:#1a2e22}.top{background:#007a3d;color:#fff;padding:16px 24px}.top-inner{max-width:1100px;margin:auto;display:flex;justify-content:space-between;align-items:center}.top a{color:#fff;text-decoration:none}.wrap{max-width:1100px;margin:32px auto;padding:0 20px}.grid{display:grid;grid-template-columns:280px 1fr;gap:22px}.card{background:#fff;border-radius:14px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.07)}.avatar{width:120px;height:120px;border-radius:50%;object-fit:cover;background:#e6f7ee;margin:0 auto 14px;display:grid;place-items:center;font:700 3rem 'Sora',sans-serif;color:#007a3d}.center{text-align:center}.name{font-family:'Sora',sans-serif;font-weight:700;font-size:1.1rem}.muted{color:#64748b;font-size:.84rem}.stats{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:18px}.stat{background:#f4f7f6;border-radius:10px;padding:14px;text-align:center}.stat strong{display:block;font:700 1.35rem 'Sora',sans-serif;color:#00a651}.group{margin-bottom:14px}.group label{display:block;font-weight:600;font-size:.82rem;margin-bottom:5px}.input{width:100%;padding:10px 12px;border:1.5px solid #dce4e1;border-radius:9px;font:inherit}.two{display:grid;grid-template-columns:1fr 1fr;gap:12px}.btn{border:0;border-radius:9px;background:#00a651;color:#fff;padding:10px 16px;font-weight:700;cursor:pointer}.btn-secondary{background:#edf3f0;color:#007a3d}.alert{background:#dcfce7;color:#166534;padding:10px 12px;border-radius:9px;margin-bottom:16px}.order{border:1px solid #e2e8e4;border-radius:10px;padding:14px;margin-top:10px}.order-head{display:flex;justify-content:space-between;gap:12px}.badge{background:#fff3e6;color:#9a6700;border-radius:20px;padding:4px 9px;font-size:.75rem;font-weight:700}.section-title{font-family:'Sora',sans-serif;font-size:1.05rem;margin-bottom:16px}@media(max-width:760px){.grid,.two{grid-template-columns:1fr}.top-inner{gap:12px}.wrap{margin-top:20px}}
    </style>
</head>
<body>
<header class="top">
    <div class="top-inner">
        <a href="{{ route('storefront.index') }}"><strong>Medi-Express</strong></a>
        <a href="{{ route('storefront.index') }}">← Retour à la boutique</a>
    </div>
</header>
<main class="wrap">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <div class="grid">
        <aside class="card center">
            @if($user->avatar_path)
                <img class="avatar" src="{{ Storage::url($user->avatar_path) }}" alt="Photo de {{ $user->name }}">
            @else
                <div class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            @endif
            <div class="name">{{ $user->name }}</div>
            <div class="muted">{{ $user->email }}</div>
            <form method="POST" action="{{ route('account.photo') }}" enctype="multipart/form-data" style="margin-top:16px">
                @csrf @method('PATCH')
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required style="width:100%;font-size:.78rem">
                <button class="btn btn-secondary" type="submit" style="margin-top:8px;width:100%">Changer la photo</button>
            </form>
            <div class="stats">
                <div class="stat"><strong>{{ $orders->count() }}</strong>Commandes</div>
                <div class="stat"><strong>{{ $pendingOrdersCount }}</strong>En attente</div>
            </div>
        </aside>

        <section>
            <div class="card">
                <h2 class="section-title">Informations personnelles</h2>
                <form method="POST" action="{{ route('account.update') }}">
                    @csrf @method('PATCH')
                    <div class="group">
                        <label for="name">Nom complet</label>
                        <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="two">
                        <div class="group"><label>Téléphone</label><input class="input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                        <div class="group"><label>Adresse</label><input class="input" name="address" value="{{ old('address', $user->address) }}"></div>
                    </div>
                    <div class="two">
                        <div class="group"><label>Nouveau mot de passe</label><input class="input" type="password" name="password" minlength="8" autocomplete="new-password"></div>
                        <div class="group"><label>Confirmer le mot de passe</label><input class="input" type="password" name="password_confirmation" minlength="8" autocomplete="new-password"></div>
                    </div>
                    @if ($errors->any())
                        <div class="alert" style="background:#fee2e2;color:#991b1b">{{ $errors->first() }}</div>
                    @endif
                    <button class="btn" type="submit">Enregistrer</button>
                </form>
            </div>

            <div class="card" style="margin-top:22px">
                <h2 class="section-title">Mes commandes</h2>
                @forelse($orders as $order)
                    <div class="order">
                        <div class="order-head">
                            <div><strong>{{ $order->order_number }}</strong><div class="muted">{{ optional($order->ordered_at)->format('d/m/Y H:i') }}</div></div>
                            <span class="badge">{{ $order->status->label() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="muted">Vous n’avez pas encore passé de commande.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
</body>
</html>
