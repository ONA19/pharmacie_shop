<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Commande {{ $order->order_number }} — Medi Express</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f4f7f6;
            color: #14221e;
            padding: 32px 16px;
        }
        .card {
            max-width: 680px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dce4e1;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(20, 34, 30, 0.06);
        }
        .check {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            display: grid;
            place-items: center;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 14px;
        }
        h1 { margin: 0 0 6px; font-size: 24px; }
        .muted { color: #5a6d67; font-size: 14px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 700; color: #0f766e; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px; }
        th { text-align: left; padding: 9px 10px; background: #f8faf9; color: #5a6d67; border-bottom: 1px solid #dce4e1; font-size: 12px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #edf2f0; }
        .right { text-align: right; }
        .rx { background: #fef3c7; color: #92400e; padding: 11px 14px; border-radius: 10px; font-size: 13px; margin: 14px 0; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; background: #f8faf9; padding: 14px 16px; border-radius: 12px; font-size: 13.5px; }
        .actions { display: flex; gap: 10px; margin-top: 22px; flex-wrap: wrap; }
        .btn { text-decoration: none; padding: 10px 16px; border-radius: 10px; font-weight: 700; font-size: 13.5px; }
        .btn-primary { background: #0f766e; color: #fff; }
        .btn-secondary { background: #f1f5f9; color: #14221e; border: 1px solid #dce4e1; }
    </style>
</head>
<body>
    <div class="card">
        <div class="check">✓</div>
        <h1>Commande confirmée !</h1>
        <p class="muted">
            Numéro de commande : <span class="mono">{{ $order->order_number }}</span>
            @if ($order->customer_email)
                <br>Un e-mail de confirmation a été préparé pour <strong>{{ $order->customer_email }}</strong>.
            @endif
        </p>

        @if ($order->requires_prescription_verification)
            <div class="rx">
                <strong>Ordonnance à vérifier :</strong> un pharmacien contrôlera votre ordonnance avant le départ du livreur.
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Médicament</th>
                    <th class="right">Qté</th>
                    <th class="right">Prix unit.</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->medication_name }}</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right">{{ number_format((float) $item->unit_price, 0, ',', ' ') }} FCFA</td>
                        <td class="right"><strong>{{ number_format((float) $item->line_total, 0, ',', ' ') }} FCFA</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="right" style="font-size: 14px; margin-bottom: 18px;">
            <div>Sous-total : {{ number_format((float) $order->subtotal, 0, ',', ' ') }} FCFA</div>
            <div>Livraison : {{ number_format((float) $order->delivery_fee, 0, ',', ' ') }} FCFA</div>
            <div style="font-size: 18px; font-weight: 800; color: #0f766e; margin-top: 4px;">
                Total : {{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA
            </div>
        </div>

        <div class="info-grid">
            <div>
                <div class="muted">Client &amp; livraison</div>
                <strong>{{ $order->customer_name }}</strong><br>
                {{ $order->customer_phone }}<br>
                {{ $order->delivery_address }}, {{ $order->delivery_city }}
            </div>
            <div>
                <div class="muted">Statut &amp; paiement</div>
                <strong>{{ $order->status->label() }}</strong><br>
                {{ $order->payment_method->label() }}
            </div>
        </div>

        <div class="actions">
            <a class="btn btn-primary" href="{{ route('storefront.track', ['code' => $order->order_number]) }}">Suivre cette commande</a>
            <a class="btn btn-secondary" href="{{ route('storefront.index') }}">Retour à la boutique</a>
        </div>
    </div>
</body>
</html>
