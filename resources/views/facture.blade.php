@extends('layouts.app')

@section('content')
<h2>Facture #{{ $commande->id }}</h2>
<p>Client: {{ $commande->client->nom }} | Tel: {{ $commande->client->telephone }}</p>

<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Prix unitaire</th>
        <th>Total</th>
    </tr>
    @foreach($commande->items as $item)
    <tr>
        <td>{{ $item->produit->name }}</td>
        <td>{{ $item->quantite }}</td>
        <td>{{ number_format($item->prix_unitaire, 2) }} MAD</td>
        <td>{{ number_format($item->quantite * $item->prix_unitaire, 2) }} MAD</td>
    </tr>
    @endforeach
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
@endsection
