<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Medi-Express</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        :root{
            --green:#00A651;--green-dark:#007A3D;--green-light:#E6F7EE;--green-mid:#B2DFC8;
            --bg:#F4F7F6;--card:#FFFFFF;--text:#1A2E22;--text2:#4A6455;--red:#B91C1C;--red-bg:#FEE2E2;
        }
        body{
            font-family:'DM Sans',sans-serif;
            background:linear-gradient(135deg,#007A3D 0%,#00A651 60%,#14B8A6 100%);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
            color:var(--text);
        }
        .card{
            background:var(--card);
            width:100%;
            max-width:420px;
            border-radius:18px;
            padding:32px;
            box-shadow:0 24px 60px rgba(0,0,0,0.18);
        }
        .brand{
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:20px;
            text-decoration:none;
            color:var(--text);
        }
        .brand-icon{
            width:40px;height:40px;border-radius:12px;background:var(--green-light);
            display:grid;place-items:center;color:var(--green);font-weight:800;font-size:22px;
        }
        .brand-name{font-family:'Sora',sans-serif;font-weight:700;font-size:1.25rem;}
        .brand-name span{color:var(--green);}
        h1{font-family:'Sora',sans-serif;font-size:1.35rem;margin-bottom:6px;}
        .sub{font-size:0.88rem;color:var(--text2);margin-bottom:22px;}
        .alert{
            background:var(--red-bg);color:var(--red);padding:10px 13px;border-radius:10px;
            font-size:0.85rem;margin-bottom:16px;border:1px solid #FECACA;
        }
        label{display:block;font-size:0.82rem;font-weight:600;margin-bottom:5px;}
        input[type="email"],input[type="password"]{
            width:100%;padding:11px 13px;border:1.5px solid #DCE4E1;border-radius:10px;
            font-size:0.95rem;font-family:inherit;outline:none;transition:border-color 0.15s,box-shadow 0.15s;
        }
        input:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(0,166,81,0.14);}
        .group{margin-bottom:15px;}
        .remember{display:flex;align-items:center;gap:8px;font-size:0.84rem;color:var(--text2);margin-bottom:18px;}
        .remember input{width:auto;accent-color:var(--green);}
        .btn{
            width:100%;padding:12px;border:none;border-radius:10px;background:var(--green);
            color:#fff;font-family:'Sora',sans-serif;font-size:0.95rem;font-weight:600;
            cursor:pointer;transition:background 0.15s;
        }
        .btn:hover{background:var(--green-dark);}
        .back{
            display:block;text-align:center;margin-top:16px;font-size:0.85rem;
            color:var(--text2);text-decoration:none;
        }
        .back:hover{color:var(--green-dark);}
    </style>
</head>
<body>
    <div class="card">
        <a href="{{ route('storefront.index') }}" class="brand">
            <span class="brand-icon">+</span>
            <span class="brand-name">Medi<span>-Express</span></span>
        </a>

        <h1>Connexion pharmacie</h1>
        <p class="sub">Réservée au personnel autorisé pour gérer les médicaments, commandes et livraisons.</p>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('auth.login.submit') }}">
            @csrf
            <div class="group">
                <label for="email">Adresse e-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@medi-express.local" required autofocus>
            </div>
            <div class="group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" placeholder="••••••••" required>
            </div>
            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Rester connecté
            </label>
            <button type="submit" class="btn">Se connecter</button>
        </form>

        <a href="{{ route('storefront.index') }}" class="back">← Retour à la boutique</a>

    </div>
</body>
</html>
