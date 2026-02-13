<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #2c7be5;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .company-info {
            text-align: right;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            color: #2c7be5;
            margin: 20px 0;
        }

        .client-info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #2c7be5;
            color: #fff;
            padding: 8px;
            border: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .totals {
            margin-top: 20px;
            width: 40%;
            float: right;
        }

        .totals td {
            padding: 6px;
        }

        .totals tr:last-child td {
            font-weight: bold;
            background: #f2f2f2;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>

<body>

<header>
    <img src="{{ public_path('images/logo.png') }}" height="60">
    <div class="company-info">
        <strong>AB Quincaillerie</strong><br>
        Tél : 05 22 62 22 06 / 06 41 61 84 64<br>
        Email : cap4vis@gmail.com
    </div>
</header>

<h2>FACTURE N° {{ $commande->id }}</h2>

<div class="client-info">
    <strong>Client :</strong> {{ $commande->client->nom ?? '—' }}<br>
    <strong>Téléphone :</strong> {{ $commande->client->telephone ?? '—' }}<br>
    <strong>Date :</strong> {{ $commande->created_at->format('d/m/Y H:i') }}
</div>

<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix Unitaire (MAD)</th>
            <th>Total (MAD)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commande->items as $item)
        <tr>
            <td>{{ $item->produit->designation }}</td>
            <td>{{ $item->quantite }}</td>
            <td>{{ number_format($item->prix_unitaire, 2) }}</td>
            <td>{{ number_format($item->prix_unitaire * $item->quantite, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<table class="totals">
    <tr>
        <td>Sous-total</td>
        <td>{{ number_format($subtotal, 2) }} MAD</td>
    </tr>
    <tr>
        <td>TVA (20%)</td>
        <td>{{ number_format($tax, 2) }} MAD</td>
    </tr>
    <tr>
        <td>Total TTC</td>
        <td>{{ number_format($total, 2) }} MAD</td>
    </tr>
</table>

<footer>
    Merci pour votre confiance – AB Quincaillerie
</footer>

</body>
</html>
