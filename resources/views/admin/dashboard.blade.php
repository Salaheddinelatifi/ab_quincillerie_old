@extends('layouts.app')

@section('content')
<h2>Liste des produits</h2>

<a href="{{ route('admin.produits.create') }}" class="btn btn-success">
    + Ajouter produit
</a>

<a href="{{ route('admin.commandes.create') }}" class="btn btn-primary">
    + Ajouter commande
</a>


<table class="table">
    <thead>
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Stock</th>
            <th>Prix</th>
        </tr>
    </thead>
    <tbody>
    @foreach($produits as $produit)
        <tr>
            <td>
                <img src="{{ $produit->image 
                    ? asset('img/produits/'.$produit->image) 
                    : asset('img/no-image.png') }}" width="60">
            </td>
            <td>{{ $produit->name }}</td>
            <td>{{ $produit->stock }}</td>
            <td>{{ $produit->price }} MAD</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
