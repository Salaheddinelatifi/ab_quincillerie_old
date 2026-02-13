@extends('layouts.app')

@section('content')
<h2>Dashboard Produits</h2>

<a href="{{ route('produits.create') }}" style="margin-bottom:15px; display:inline-block; padding:8px 15px; background:#2f7b45; color:white; border-radius:6px;">➕ Ajouter Produit</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <thead>
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Stock</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produits as $produit)
        <tr>
            <td>
                @if($produit->image)
                    <img src="{{ asset('img/produits/'.$produit->image) }}" style="width:60px; height:60px; object-fit:cover;">
                @else
                    —
                @endif
            </td>
            <td>{{ $produit->name }}</td>
            <td>{{ $produit->stock }}</td>
            <td>{{ $produit->price }} MAD</td>
            <td>
                <a href="{{ route('produits.edit', $produit->id) }}" style="padding:5px 10px; background:#f0ad4e; color:white; border-radius:4px;">Modifier</a>
                <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ce produit?')" style="padding:5px 10px; background:#d9534f; color:white; border:none; border-radius:4px;">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
