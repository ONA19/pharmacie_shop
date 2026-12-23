<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medi Express — Pharmacie en ligne & Livraison</title>
    <style>
        :root {
            --bg: #f4f7f6;
            --surface: #ffffff;
            --surface-soft: #f8faf9;
            --border: #dce4e1;
            --text: #14221e;
            --muted: #5a6d67;
            --brand: #0f766e;
            --brand-dark: #0d5e58;
            --brand-soft: #e6f4f1;
            --accent: #0284c7;
            --amber: #b45309;
            --amber-bg: #fef3c7;
            --red: #b91c1c;
            --red-bg: #fee2e2;
            --green: #15803d;
            --green-bg: #dcfce7;
            --blue: #1d4ed8;
            --blue-bg: #dbeafe;
            --slate: #475569;
            --slate-bg: #f1f5f9;
            --radius: 14px;
            --shadow: 0 1px 2px rgba(20, 34, 30, 0.04), 0 8px 24px rgba(20, 34, 30, 0.05);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.45;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .topbar-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
        }
        .brand h1 {
            margin: 0;
            font-size: 19px;
            letter-spacing: -0.02em;
        }
        .brand p {
            margin: 0;
            font-size: 12.5px;
            color: var(--muted);
        }
        .api-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .chip-link {
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--brand-dark);
            background: var(--brand-soft);
            padding: 7px 12px;
            border-radius: 999px;
            border: 1px solid #cce7e2;
            transition: background 0.15s;
        }
        .chip-link:hover { background: #d5ede8; }

        .container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 24px;
            display: grid;
            gap: 22px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--green-bg); color: var(--green); border-color: #bbf7d0; }
        .alert-error { background: var(--red-bg); color: var(--red); border-color: #fecaca; }
        .alert ul { margin: 6px 0 0 18px; padding: 0; font-weight: 400; }

        .kpis {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
        }
        .kpi {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }
        .kpi-label {
            font-size: 12.5px;
            color: var(--muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .kpi-value {
            margin-top: 6px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .kpi-sub {
            margin-top: 4px;
            font-size: 12.5px;
            color: var(--muted);
        }
        .kpi-warn .kpi-value { color: var(--amber); }
        .kpi-brand .kpi-value { color: var(--brand); }

        .grid-2 {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 22px;
            align-items: start;
        }
        @media (max-width: 980px) {
            .grid-2 { grid-template-columns: 1fr; }
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .card-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }
        .card-subtitle {
            margin: 2px 0 0;
            font-size: 12.5px;
            color: var(--muted);
        }
        .card-body { padding: 18px 20px; }

        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .medications-table {
            table-layout: fixed;
            min-width: 1120px;
        }
        .medications-table th:nth-child(1), .medications-table td:nth-child(1) { width: 72px; }
        .medications-table th:nth-child(2), .medications-table td:nth-child(2) { width: 105px; }
        .medications-table th:nth-child(3), .medications-table td:nth-child(3) { width: 180px; }
        .medications-table th:nth-child(4), .medications-table td:nth-child(4) { width: 120px; }
        .medications-table th:nth-child(5), .medications-table td:nth-child(5) { width: 125px; }
        .medications-table th:nth-child(6), .medications-table td:nth-child(6) { width: 125px; }
        .medications-table th:nth-child(7), .medications-table td:nth-child(7) { width: 115px; }
        .medications-table th:nth-child(8), .medications-table td:nth-child(8) { width: 105px; }
        .medications-table th:nth-child(9), .medications-table td:nth-child(9) { width: 150px; }
        .medications-table td:nth-child(5),
        .medications-table td:nth-child(8) { white-space: nowrap; }
        .medications-table td.actions-cell { position: relative; white-space: normal; }
        .medication-actions { width: 100%; }
        .medication-actions summary { display: inline-block; list-style: none; }
        .medication-actions summary::-webkit-details-marker { display: none; }
        .medication-actions[open] .medication-edit-form {
            position: absolute;
            z-index: 30;
            right: 16px;
            top: 48px;
            width: 560px;
            max-width: calc(100vw - 48px);
            padding: 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
        }
        .order-actions { position: relative; min-width: 0; }
        .order-actions summary { display: inline-block; list-style: none; }
        .order-actions summary::-webkit-details-marker { display: none; }
        .order-actions[open] .order-edit-form {
            position: absolute;
            z-index: 30;
            right: 16px;
            top: 48px;
            width: 560px;
            max-width: calc(100vw - 48px);
            padding: 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
        }
        th {
            text-align: left;
            padding: 11px 16px;
            background: var(--surface-soft);
            color: var(--muted);
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #edf2f0;
            vertical-align: top;
        }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fbfdfc; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-green { background: var(--green-bg); color: var(--green); }
        .badge-amber { background: var(--amber-bg); color: var(--amber); }
        .badge-red { background: var(--red-bg); color: var(--red); }
        .badge-blue { background: var(--blue-bg); color: var(--blue); }
        .badge-slate { background: var(--slate-bg); color: var(--slate); }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .form-grid .full { grid-column: 1 / -1; }
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
        }
        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 4px;
        }
        input, select, textarea {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
        }
        .check-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            padding-top: 6px;
        }
        .check-row input { width: auto; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: none;
            border-radius: 9px;
            padding: 9px 15px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, transform 0.05s;
            white-space: nowrap;
        }
        .btn:active { transform: translateY(1px); }
        .btn-primary { background: var(--brand); color: #fff; }
        .btn-primary:hover { background: var(--brand-dark); }
        .btn-secondary { background: var(--slate-bg); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .btn-danger:hover { background: #fecaca; }
        .btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 7px; }

        .inline-form {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }
        .inline-form select, .inline-form input {
            width: auto;
            min-width: 130px;
            padding: 5px 8px;
            font-size: 12px;
        }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; }
        .muted { color: var(--muted); font-size: 12.5px; }
        .empty { padding: 28px; text-align: center; color: var(--muted); font-size: 13.5px; }
        .search-bar { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .search-bar input { width: 220px; padding: 7px 10px; font-size: 13px; }

        .admin-footer {
            margin-top: 32px;
            background: var(--surface);
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
        }
        .admin-footer-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 24px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 24px;
        }
        @media (max-width: 780px) {
            .admin-footer-inner { grid-template-columns: 1fr; }
        }
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 8px;
        }
        .footer-brand .brand-mark {
            width: 30px;
            height: 30px;
            font-size: 16px;
            border-radius: 9px;
            box-shadow: none;
        }
        .footer-title {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 10px;
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 6px;
        }
        .footer-links a {
            color: var(--muted);
            text-decoration: none;
            transition: color 0.15s;
        }
        .footer-links a:hover { color: var(--brand); }
        .footer-bottom {
            max-width: 1320px;
            margin: 0 auto;
            padding: 14px 24px;
            border-top: 1px solid #edf2f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--green-bg);
            color: var(--green);
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 600;
        }
        .status-pill::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <div class="brand-mark">+</div>
                <div>
                    <h1>Medi Express</h1>
                    <p>Pharmacie en ligne &amp; gestion des livraisons à domicile</p>
                </div>
            </div>
            <nav class="api-links" aria-label="Navigation et Endpoints API">
                <a class="chip-link" href="{{ route('storefront.index') }}">Boutique client</a>
                <a class="chip-link" href="{{ route('storefront.track') }}">Suivi</a>
                <a class="chip-link" href="/api/v1/summary" target="_blank">API Summary</a>
                <span class="muted" style="padding:0 4px;">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('auth.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Déconnexion</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="kpis" aria-label="Indicateurs clés">
            <div class="kpi kpi-brand">
                <div class="kpi-label">Catalogue actif</div>
                <div class="kpi-value">{{ $stats['medications_count'] }}</div>
                <div class="kpi-sub">médicaments disponibles</div>
            </div>
            <div class="kpi {{ $stats['low_stock_count'] > 0 ? 'kpi-warn' : '' }}">
                <div class="kpi-label">Alertes stock bas</div>
                <div class="kpi-value">{{ $stats['low_stock_count'] }}</div>
                <div class="kpi-sub">sous le seuil critique</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Commandes en cours</div>
                <div class="kpi-value">{{ $stats['active_orders_count'] }}</div>
                <div class="kpi-sub">hors livrées et annulées</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Livraisons actives</div>
                <div class="kpi-value">{{ $stats['in_transit_count'] }}</div>
                <div class="kpi-sub">récupérées ou en transit</div>
            </div>
            <div class="kpi kpi-brand">
                <div class="kpi-label">Chiffre d'affaires</div>
                <div class="kpi-value">{{ number_format($stats['revenue_today'], 0, ',', ' ') }} FCFA</div>
                <div class="kpi-sub">commandes valides</div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Catalogue des médicaments</h2>
                    <p class="card-subtitle">Suivi des stocks, prix, ordonnances et dates de péremption</p>
                </div>
                <form method="GET" action="{{ route('medi-express.admin') }}" class="search-bar">
                    <input type="search" name="search" value="{{ $search }}" placeholder="Rechercher nom, DCI, SKU...">
                    <button type="submit" class="btn btn-secondary btn-sm">Filtrer</button>
                    @if ($search)
                        <a href="{{ route('medi-express.admin') }}" class="muted">Réinitialiser</a>
                    @endif
                </form>
            </div>
            <div class="table-wrap">
                <table class="medications-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>SKU</th>
                            <th>Médicament</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Ordonnance</th>
                            <th>Péremption</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($medications as $med)
                            <tr>
                                <td>
                                    @if ($med->image_url)
                                        <img src="{{ $med->image_url }}" alt="{{ $med->name }}" style="width:44px;height:44px;border-radius:8px;object-fit:cover;border:1px solid var(--border);display:block;">
                                    @else
                                        <div style="width:44px;height:44px;border-radius:8px;background:var(--brand-soft);color:var(--brand);display:grid;place-items:center;font-weight:800;">+</div>
                                    @endif
                                </td>
                                <td class="mono">{{ $med->sku }}</td>
                                <td>
                                    <strong>{{ $med->name }}</strong>
                                    @if ($med->generic_name || $med->form)
                                        <div class="muted">{{ $med->generic_name }} {{ $med->form ? '• '.$med->form : '' }}</div>
                                    @endif
                                </td>
                                <td><span class="badge badge-slate">{{ $med->category }}</span></td>
                                <td><strong>{{ number_format((float) $med->price, 0, ',', ' ') }} FCFA</strong></td>
                                <td>
                                    @if ($med->stock_quantity === 0)
                                        <span class="badge badge-red">Rupture (0)</span>
                                    @elseif ($med->isLowStock())
                                        <span class="badge badge-amber">Stock bas ({{ $med->stock_quantity }})</span>
                                    @else
                                        <span class="badge badge-green">{{ $med->stock_quantity }} unités</span>
                                    @endif
                                    <form method="POST" action="{{ route('medi-express.medications.stock', $med) }}" style="display:flex; gap:6px; align-items:center; margin-top:8px;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="stock_quantity" value="{{ $med->stock_quantity }}" min="0" max="1000000" aria-label="Quantité en stock" style="width:82px;">
                                        <button type="submit" class="btn btn-secondary btn-sm">OK</button>
                                    </form>
                                </td>
                                <td>
                                    @if ($med->requires_prescription)
                                        <span class="badge badge-amber">Requise</span>
                                    @else
                                        <span class="badge badge-green">Libre</span>
                                    @endif
                                    <form method="POST" action="{{ route('medi-express.medications.prescription', $med) }}" style="margin-top:8px;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="requires_prescription" onchange="this.form.submit()" aria-label="Ordonnance requise">
                                            <option value="0" @selected(! $med->requires_prescription)>Libre</option>
                                            <option value="1" @selected($med->requires_prescription)>Requise</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="muted">{{ $med->expires_at?->format('d/m/Y') ?? '—' }}</td>
                                <td class="actions-cell">
                                    <details class="medication-actions">
                                        <summary class="btn btn-secondary btn-sm" style="cursor:pointer;">Modifier</summary>
                                        <form method="POST" action="{{ route('medi-express.medications.update', $med) }}" enctype="multipart/form-data" class="medication-edit-form form-grid">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <label>SKU *</label>
                                                <input name="sku" value="{{ $med->sku }}" required>
                                            </div>
                                            <div>
                                                <label>Nom *</label>
                                                <input name="name" value="{{ $med->name }}" required>
                                            </div>
                                            <div>
                                                <label>Nom générique</label>
                                                <input name="generic_name" value="{{ $med->generic_name }}">
                                            </div>
                                            <div>
                                                <label>Catégorie *</label>
                                                <input name="category" value="{{ $med->category }}" required>
                                            </div>
                                            <div>
                                                <label>Dosage</label>
                                                <input name="dosage" value="{{ $med->dosage }}">
                                            </div>
                                            <div>
                                                <label>Forme</label>
                                                <input name="form" value="{{ $med->form }}">
                                            </div>
                                            <div>
                                                <label>Prix *</label>
                                                <input type="number" step="0.01" min="0.01" name="price" value="{{ $med->price }}" required>
                                            </div>
                                            <div>
                                                <label>Stock *</label>
                                                <input type="number" min="0" name="stock_quantity" value="{{ $med->stock_quantity }}" required>
                                            </div>
                                            <div>
                                                <label>Seuil stock bas</label>
                                                <input type="number" min="0" name="low_stock_threshold" value="{{ $med->low_stock_threshold }}">
                                            </div>
                                            <div>
                                                <label>Péremption</label>
                                                <input type="date" name="expires_at" value="{{ $med->expires_at?->format('Y-m-d') }}">
                                            </div>
                                            <div>
                                                <label>Fabricant</label>
                                                <input name="manufacturer" value="{{ $med->manufacturer }}">
                                            </div>
                                            <div>
                                                <label>Photo</label>
                                                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                                            </div>
                                            <div>
                                                <input type="hidden" name="requires_prescription" value="0">
                                                <label><input type="checkbox" name="requires_prescription" value="1" @checked($med->requires_prescription)> Ordonnance requise</label>
                                            </div>
                                            <div>
                                                <input type="hidden" name="is_active" value="0">
                                                <label><input type="checkbox" name="is_active" value="1" @checked($med->is_active)> Actif</label>
                                            </div>
                                            <div class="full">
                                                <button type="submit" class="btn btn-primary btn-sm">Enregistrer</button>
                                            </div>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('medi-express.medications.destroy', $med) }}" style="margin-top:8px;" onsubmit="return confirm('Supprimer ce médicament ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="empty">Aucun médicament trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Ordonnances</h2>
                    <p class="card-subtitle">Consultez et modifiez les informations et le statut des ordonnances</p>
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Médecin</th>
                            <th>Date</th>
                            <th>Médicaments</th>
                            <th>Fichier</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prescriptions as $prescription)
                            <tr>
                                <td>{{ $prescription->doctor_name ?: '—' }}</td>
                                <td class="muted">{{ $prescription->prescribed_at?->format('d/m/Y') ?: '—' }}</td>
                                <td>{{ $prescription->medications_text ?: '—' }}</td>
                                <td>
                                    @if ($prescription->file_path)
                                        <a href="{{ asset('storage/'.$prescription->file_path) }}" target="_blank" class="muted">
                                            {{ $prescription->original_filename ?: 'Voir le fichier' }}
                                        </a>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $prescriptionStatusLabel = match ($prescription->status) {
                                            'approved' => 'Approuvée',
                                            'rejected' => 'Rejetée',
                                            default => 'En attente',
                                        };
                                    @endphp
                                    {{ $prescriptionStatusLabel }}
                                </td>
                                <td>
                                    <details>
                                        <summary class="btn btn-secondary btn-sm" style="cursor:pointer;">Modifier</summary>
                                        <form method="POST" action="{{ route('medi-express.prescriptions.update', $prescription) }}" enctype="multipart/form-data" class="form-grid" style="margin-top:10px; min-width:520px;">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <label>Médecin</label>
                                                <input name="doctor_name" value="{{ $prescription->doctor_name }}" maxlength="150">
                                            </div>
                                            <div>
                                                <label>Date</label>
                                                <input type="date" name="prescribed_at" value="{{ $prescription->prescribed_at?->format('Y-m-d') }}">
                                            </div>
                                            <div class="full">
                                                <label>Médicaments prescrits</label>
                                                <textarea name="medications_text" rows="3" maxlength="2000">{{ $prescription->medications_text }}</textarea>
                                            </div>
                                            <div>
                                                <label>Fichier</label>
                                                <input type="file" name="prescription_file" accept=".jpg,.jpeg,.png,.pdf">
                                            </div>
                                            <div>
                                                <label>Statut</label>
                                                <select name="status" required>
                                                    <option value="pending" @selected($prescription->status === 'pending')>En attente</option>
                                                    <option value="approved" @selected($prescription->status === 'approved')>Approuvée</option>
                                                    <option value="rejected" @selected($prescription->status === 'rejected')>Rejetée</option>
                                                </select>
                                            </div>
                                            <div class="full">
                                                <button type="submit" class="btn btn-primary btn-sm">Enregistrer</button>
                                            </div>
                                        </form>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty">Aucune ordonnance enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="grid-2">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Nouvelle commande</h2>
                        <p class="card-subtitle">Vérifie et décrémente automatiquement le stock</p>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('medi-express.orders.store') }}" class="form-grid">
                        @csrf
                        <div>
                            <label for="customer_name">Nom du client *</label>
                            <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Ex. Amine Dupont" required>
                        </div>
                        <div>
                            <label for="customer_phone">Téléphone *</label>
                            <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="+33 6 12 34 56 78" required>
                        </div>
                        <div>
                            <label for="customer_email">Email</label>
                            <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="client@exemple.fr">
                        </div>
                        <div>
                            <label for="payment_method">Paiement *</label>
                            <select id="payment_method" name="payment_method" required>
                                @foreach ($paymentMethods as $method)
                                    <option value="{{ $method->value }}" @selected(old('payment_method') === $method->value)>{{ $method->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="delivery_address">Adresse de livraison *</label>
                            <input id="delivery_address" name="delivery_address" value="{{ old('delivery_address') }}" placeholder="24 Rue Pasteur" required>
                        </div>
                        <div>
                            <label for="delivery_city">Ville *</label>
                            <input id="delivery_city" name="delivery_city" value="{{ old('delivery_city', 'Paris') }}" required>
                        </div>
                        <div>
                            <label for="item_medication_id">Médicament *</label>
                            <select id="item_medication_id" name="items[0][medication_id]" required>
                                @foreach ($medications as $med)
                                    <option value="{{ $med->id }}" @disabled($med->stock_quantity === 0)>
                                        {{ $med->name }} — {{ number_format((float) $med->price, 0, ',', ' ') }} FCFA ({{ $med->stock_quantity }} disp.)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="item_quantity">Quantité *</label>
                            <input id="item_quantity" type="number" name="items[0][quantity]" min="1" max="100" value="{{ old('items.0.quantity', 1) }}" required>
                        </div>
                        <div class="full">
                            <label for="delivery_notes">Instructions de livraison</label>
                            <input id="delivery_notes" name="delivery_notes" value="{{ old('delivery_notes') }}" placeholder="Code d'immeuble, étage, créneau...">
                        </div>
                        <div class="full">
                            <button type="submit" class="btn btn-primary">Créer la commande</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Ajouter un médicament</h2>
                        <p class="card-subtitle">Validation complète côté serveur via FormRequest</p>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('medi-express.medications.store') }}" enctype="multipart/form-data" class="form-grid">
                        @csrf
                        <div class="full">
                            <label for="image">Photo du médicament (JPG, PNG, WebP)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div>
                            <label for="sku">Code SKU *</label>
                            <input id="sku" name="sku" value="{{ old('sku') }}" placeholder="MED-SPAS-80" required>
                        </div>
                        <div>
                            <label for="name">Nom *</label>
                            <input id="name" name="name" value="{{ old('name') }}" placeholder="Spasfon 80mg" required>
                        </div>
                        <div>
                            <label for="generic_name">Principe actif (DCI)</label>
                            <input id="generic_name" name="generic_name" value="{{ old('generic_name') }}" placeholder="Phloroglucinol">
                        </div>
                        <div>
                            <label for="category">Catégorie *</label>
                            <input id="category" name="category" value="{{ old('category') }}" placeholder="Antispasmodique" required>
                        </div>
                        <div>
                            <label for="price">Prix (FCFA) *</label>
                            <input id="price" type="number" step="1" min="1" name="price" value="{{ old('price') }}" placeholder="4200" required>
                        </div>
                        <div>
                            <label for="stock_quantity">Stock initial *</label>
                            <input id="stock_quantity" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', 25) }}" required>
                        </div>
                        <div>
                            <label for="form">Forme</label>
                            <input id="form" name="form" value="{{ old('form') }}" placeholder="Comprimé, Sirop...">
                        </div>
                        <div>
                            <label for="expires_at">Date de péremption</label>
                            <input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at') }}">
                        </div>
                        <div class="full check-row">
                            <input id="requires_prescription" type="checkbox" name="requires_prescription" value="1" @checked(old('requires_prescription'))>
                            <label for="requires_prescription" style="margin:0; font-weight:500; color:var(--text);">Ordonnance médicale requise</label>
                        </div>
                        <div class="full">
                            <button type="submit" class="btn btn-primary">Enregistrer le médicament</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Commandes &amp; suivi des livraisons</h2>
                    <p class="card-subtitle">Gérez les commandes, statuts et livraisons</p>
                </div>
                <form method="GET" action="{{ route('medi-express.admin') }}" class="inline-form">
                    <select name="status" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        @foreach ($orderStatuses as $status)
                            <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Commande</th>
                            <th>Client &amp; adresse</th>
                            <th>Articles</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Livraison</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            @php
                                $badgeClass = match($order->status->value) {
                                    'delivered' => 'badge-green',
                                    'cancelled' => 'badge-red',
                                    'out_for_delivery' => 'badge-blue',
                                    'preparing', 'confirmed' => 'badge-amber',
                                    default => 'badge-slate',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <strong class="mono">{{ $order->order_number }}</strong>
                                    <div class="muted">{{ $order->ordered_at?->format('d/m/Y H:i') }}</div>
                                    @if ($order->requires_prescription_verification)
                                        <span class="badge badge-amber" style="margin-top:4px;"></span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $order->customer_name }}</strong>
                                    <div class="muted">{{ $order->customer_phone }}</div>
                                    <div class="muted">{{ $order->delivery_address }}, {{ $order->delivery_city }}</div>
                                </td>
                                <td>
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->quantity }}× {{ $item->medication_name }}</div>
                                    @endforeach
                                </td>
                                <td>
                                    <strong>{{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA</strong>
                                    <div class="muted">{{ $order->payment_method->label() }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status->label() }}</span>
                                </td>
                                <td>
                                    @if ($order->delivery)
                                        <div class="mono">{{ $order->delivery->tracking_code }}</div>
                                        <div class="muted">{{ $order->delivery->courier_name }}</div>
                                        <form method="POST" action="{{ route('medi-express.deliveries.status', $order->delivery) }}" class="inline-form" style="margin-top:6px;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status">
                                                @foreach ($deliveryStatuses as $ds)
                                                    <option value="{{ $ds->value }}" @selected($order->delivery->status === $ds)>{{ $ds->label() }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-secondary btn-sm"></button>
                                        </form>
                                    @elseif (! in_array($order->status->value, ['delivered', 'cancelled'], true))
                                        <form method="POST" action="{{ route('medi-express.orders.delivery', $order) }}" class="inline-form">
                                            @csrf
                                            <select name="courier_id">
                                                @foreach ($couriers as $courier)
                                                    <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm"></button>
                                        </form>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if (! in_array($order->status->value, ['delivered', 'cancelled'], true))
                                        <form method="POST" action="{{ route('medi-express.orders.status', $order) }}" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status">
                                                @foreach ($orderStatuses as $os)
                                                    @if ($os !== $order->status && $order->status->canTransitionTo($os))
                                                        <option value="{{ $os->value }}">{{ $os->label() }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-secondary btn-sm">Statut</button>
                                        </form>
                                    @else
                                        <span class="muted">Clôturée</span>
                                    @endif
                                    <details class="order-actions" style="margin-top:8px;">
                                        <summary class="btn btn-secondary btn-sm" style="cursor:pointer;">Modifier</summary>
                                        <form method="POST" action="{{ route('medi-express.orders.details', $order) }}" class="order-edit-form form-grid">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <label>Nom du client *</label>
                                                <input name="customer_name" value="{{ $order->customer_name }}" required>
                                            </div>
                                            <div>
                                                <label>Téléphone *</label>
                                                <input name="customer_phone" value="{{ $order->customer_phone }}" required>
                                            </div>
                                            <div>
                                                <label>E-mail</label>
                                                <input type="email" name="customer_email" value="{{ $order->customer_email }}">
                                            </div>
                                            <div>
                                                <label>Adresse *</label>
                                                <input name="delivery_address" value="{{ $order->delivery_address }}" required>
                                            </div>
                                            <div>
                                                <label>Ville *</label>
                                                <input name="delivery_city" value="{{ $order->delivery_city }}" required>
                                            </div>
                                            <div>
                                                <label>Paiement</label>
                                                <select name="payment_method">
                                                    @foreach ($paymentMethods as $method)
                                                        <option value="{{ $method->value }}" @selected($order->payment_method === $method)>{{ $method->label() }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label>Statut paiement</label>
                                                <select name="payment_status">
                                                    @foreach (App\Enums\PaymentStatus::cases() as $paymentStatus)
                                                        <option value="{{ $paymentStatus->value }}" @selected($order->payment_status === $paymentStatus)>{{ $paymentStatus->label() }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="full">
                                                <button type="submit" class="btn btn-primary btn-sm">Enregistrer</button>
                                            </div>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('medi-express.orders.destroy', $order) }}" style="margin-top:8px;" onsubmit="return confirm('Supprimer cette commande ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty">Aucune commande enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="admin-footer" aria-label="Pied de page administration">
        <div class="admin-footer-inner">
            <div>
                <div class="footer-brand">
                    <span class="brand-mark">+</span>
                    <span>Medi-Express Admin</span>
                </div>
                <p style="margin:0; max-width:380px; line-height:1.55;">
                    Interface de gestion interne pour le catalogue médicaments, le traitement des commandes clients et le suivi des livraisons à domicile.
                </p>
            </div>
            <div>
                <div class="footer-title">Navigation</div>
                <ul class="footer-links">
                    <li><a href="{{ route('storefront.index') }}">Boutique client</a></li>
                    <li><a href="{{ route('storefront.track') }}">Suivi de commande</a></li>
                    <li><a href="{{ route('medi-express.admin') }}">Tableau de bord Admin</a></li>
                    <li><a href="/up" target="_blank">État du serveur (/up)</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-title">API REST v1</div>
                <ul class="footer-links">
                    <li><a href="/api/v1/summary" target="_blank">GET /api/v1/summary</a></li>
                    <li><a href="/api/v1/medications" target="_blank">GET /api/v1/medications</a></li>
                    <li><a href="/api/v1/orders" target="_blank">GET /api/v1/orders</a></li>
                    <li><a href="/api/v1/deliveries" target="_blank">GET /api/v1/deliveries</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} Medi-Express — Tous droits réservés.</span>
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <span class="mono">Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }}</span>
                <span class="status-pill">Système opérationnel</span>
            </div>
        </div>
    </footer>
</body>
</html>
