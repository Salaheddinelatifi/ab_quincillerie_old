<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Facture #{{ $commande->id }}</title>
<style>
body { font-family: Arial, sans-serif; font-size:14px; color:#333; margin:0; padding:0; }
header { padding:10px 0; border-bottom:2px solid #4CAF50; }
h1 { margin:0; color:#4CAF50; }
.company-info { text-align:right; font-size:12px; color:#666; }
.invoice-details { margin:20px 0; }
table { width:100%; border-collapse:collapse; margin-bottom:20px; }
table th { background-color:#4CAF50; color:white; padding:10px; text-align:left; }
table td { border-bottom:1px solid #ddd; padding:8px; }
table tr:nth-child(even){background-color:#f9f9f9;}
.totals { float:right; width:300px; }
.totals table { border:none; }
.totals table td { border:none; padding:5px 10px; }
footer { text-align:center; font-size:12px; color:#999; border-top:1px solid #ccc; padding-top:10px; margin-top:20px; }
</style>
</head>
<body>
<header>
<h1>AB QUINCAILLERIE</h1>
<div class="company-info">
Adresse: Rue Exemple, Casablanca<br>
Télé: +212 6 XX XX XX XX<br>
Email: info@abquincaillerie.ma
</div>
</header>

<div class="invoice-details">
<h2>Facture #{{ $commande->id }}</h2>
<p>Date: {{ $commande->date->format('d/m/Y') }}</p>
<p>Client: {{ $commande->client->nom ?? 'Nom client' }}</p>
</div>

<table>
<thead>
<tr>
<th>Produit</th>
<th>Quantité</th>
<th>Prix Unitaire</th>
<th>Total</th>
</tr>
</thead>
<tbody>
@foreach($commande->items as $item)
<tr>
<td>{{ $item->produit->designation }}</td>
<td>{{ $item->quantite }}</td>
<td>{{ number_format($item->prix_unitaire,2) }} MAD</td>
<td>{{ number_format($item->prix_unitaire * $item->quantite,2) }} MAD</td>
</tr>
@endforeach
</tbody>
</table>

<div class="totals">
<table>
<tr><td>Sous-Total:</td><td>{{ number_format($commande->total_ht,2) }} MAD</td></tr>
<tr><td>TVA:</td><td>{{ number_format($commande->total_ttc - $commande->total_ht,2) }} MAD</td></tr>
<tr><td><strong>Total TTC:</strong></td><td><strong>{{ number_format($commande->total_ttc,2) }} MAD</strong></td></tr>
</table>
</div>

<footer>
Merci pour votre achat !<br>
AB QUINCAILLERIE - www.abquincaillerie.ma
</footer>
</body>
</html>
