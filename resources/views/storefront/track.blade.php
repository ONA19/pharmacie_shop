<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suivi de commande — Medi Express</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f4f7f6;
            color: #14221e;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #dce4e1;
        }
        .topbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .brand { text-decoration: none; color: inherit; font-weight: 800; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        .mark { width: 36px; height: 36px; border-radius: 10px; background: #0f766e; color: #fff; display: grid; place-items: center; font-size: 20px; }
        .nav { display: flex; gap: 8px; }
        .nav a { text-decoration: none; font-size: 13px; font-weight: 600; padding: 7px 12px; border-radius: 999px; color: #14221e; }
        .nav a.active { background: #e6f4f1; color: #0d5e58; }

        .container { max-width: 760px; margin: 32px auto; padding: 0 20px; }
        .card { background: #fff; border: 1px solid #dce4e1; border-radius: 18px; padding: 26px; box-shadow: 0 10px 28px rgba(20, 34, 30, 0.05); margin-bottom: 20px; }
        h1 { margin: 0 0 6px; font-size: 22px; }
        .muted { color: #5a6d67; font-size: 13.5px; }
        .search { display: flex; gap: 10px; margin-top: 16px; }
        .search input { flex: 1; padding: 11px 13px; border: 1px solid #dce4e1; border-radius: 10px; font-size: 14px; }
        .search button { background: #0f766e; color: #fff; border: none; border-radius: 10px; padding: 11px 18px; font-weight: 700; cursor: pointer; }
        .error { background: #fee2e2; color: #b91c1c; padding: 12px 14px; border-radius: 10px; font-size: 13.5px; margin-top: 14px; }
        .steps { display: flex; gap: 8px; flex-wrap: wrap; margin: 18px 0; }
        .step { flex: 1; min-width: 110px; text-align: center; padding: 9px 10px; border-radius: 10px; font-size: 12px; font-weight: 700; background: #f1f5f9; color: #64748b; }
        .step.done { background: #dcfce7; color: #15803d; }
        .step.current { background: #0f766e; color: #fff; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        ul { margin: 10px 0 0; padding-left: 18px; font-size: 14px; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('storefront.index') }}"><span class="mark">+</span> Medi Express</a>
            <nav class="nav">
                <a href="{{ route('storefront.index') }}">Boutique</a>
                <a class="active" href="{{ route('storefront.track') }}">Suivre ma commande</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h1>Suivre ma commande</h1>
            <p class="muted">Saisissez votre numéro de commande (ex. <span class="mono">ME-20261223-A1001</span>) ou votre code de suivi (<span class="mono">TRK-MX9001AB</span>).</p>
            <form method="GET" action="{{ route('storefront.track') }}" class="search">
                <input name="code" value="{{ $code }}" placeholder="ME-... ou TRK-..." required>
                <button type="submit">Rechercher</button>
            </form>

            @if ($notFound)
                <div class="error">Aucune commande trouvée pour « {{ $code }} ». Vérifiez le code saisi.</div>
            @endif
        </div>

        @if ($order)
            @php
                $flow = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'preparing' => 'Préparation', 'out_for_delivery' => 'En livraison', 'delivered' => 'Livrée'];
                $keys = array_keys($flow);
                $currentIndex = array_search($order->status->value, $keys, true);
            @endphp
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                    <div>
                        <strong class="mono" style="font-size:17px;">{{ $order->order_number }}</strong>
                        <div class="muted">{{ $order->customer_name }} • {{ $order->delivery_address }}, {{ $order->delivery_city }}</div>
                    </div>
                    <strong style="font-size:18px; color:#0f766e;">{{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA</strong>
                </div>

                @if ($order->status->value === 'cancelled')
                    <div class="error">Cette commande a été annulée.</div>
                @else
                    <div class="steps">
                        @foreach ($flow as $key => $label)
                            @php
                                $idx = array_search($key, $keys, true);
                                $cls = $currentIndex !== false && $idx < $currentIndex ? 'done' : ($idx === $currentIndex ? 'current' : '');
                            @endphp
                            <div class="step {{ $cls }}">{{ $label }}</div>
                        @endforeach
                    </div>
                @endif

                @if ($order->delivery)
                    <p class="muted">
                        <strong>Livreur :</strong> {{ $order->delivery->courier_name ?? 'Assigné' }}
                        @if ($order->delivery->courier_phone) ({{ $order->delivery->courier_phone }}) @endif
                        • Code de suivi : <span class="mono">{{ $order->delivery->tracking_code }}</span>
                        • Statut livraison : <strong>{{ $order->delivery->status->label() }}</strong>
                    </p>
                @endif

                <strong>Articles commandés :</strong>
                <ul>
                    @foreach ($order->items as $item)
                        <li>{{ $item->quantity }}× {{ $item->medication_name }} — {{ number_format((float) $item->line_total, 0, ',', ' ') }} FCFA</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </main>
</body>
</html>
