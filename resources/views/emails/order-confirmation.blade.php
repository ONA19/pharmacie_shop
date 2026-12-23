<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Confirmation de commande</title>
</head>
<body style="font-family: 'Segoe UI', Arial, sans-serif; color: #14221e; background: #f4f7f6; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #dce4e1; border-radius: 12px; padding: 24px;">
        <h2 style="margin-top: 0; color: #0f766e;">Medi Express — Confirmation de commande</h2>
        <p>Bonjour <strong>{{ $order->customer_name }}</strong>,</p>
        <p>Votre commande <strong>{{ $order->order_number }}</strong> a bien été enregistrée.</p>

        @if ($order->requires_prescription_verification)
            <p style="background: #fef3c7; color: #92400e; padding: 10px 12px; border-radius: 8px; font-size: 13px;">
                <strong>Ordonnance requise :</strong> un pharmacien vérifiera votre ordonnance avant l'expédition.
            </p>
        @endif

        <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">
            <thead>
                <tr style="background: #f8faf9; border-bottom: 1px solid #dce4e1;">
                    <th style="text-align: left; padding: 8px;">Médicament</th>
                    <th style="text-align: center; padding: 8px;">Qté</th>
                    <th style="text-align: right; padding: 8px;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr style="border-bottom: 1px solid #edf2f0;">
                        <td style="padding: 8px;">{{ $item->medication_name }}</td>
                        <td style="text-align: center; padding: 8px;">{{ $item->quantity }}</td>
                        <td style="text-align: right; padding: 8px;">{{ number_format((float) $item->line_total, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="text-align: right; font-size: 14px; margin: 4px 0;">Sous-total : {{ number_format((float) $order->subtotal, 0, ',', ' ') }} FCFA</p>
        <p style="text-align: right; font-size: 14px; margin: 4px 0;">Livraison : {{ number_format((float) $order->delivery_fee, 0, ',', ' ') }} FCFA</p>
        <p style="text-align: right; font-size: 16px; font-weight: bold; color: #0f766e;">Total : {{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA</p>

        <hr style="border: none; border-top: 1px solid #dce4e1; margin: 18px 0;">
        <p style="font-size: 13px; color: #5a6d67;">
            <strong>Adresse de livraison :</strong> {{ $order->delivery_address }}, {{ $order->delivery_city }}<br>
            <strong>Mode de paiement :</strong> {{ $order->payment_method->label() }}
        </p>
    </div>
</body>
</html>
