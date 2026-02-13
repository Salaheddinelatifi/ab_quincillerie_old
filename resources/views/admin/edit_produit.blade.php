@extends('layouts.app')

@section('content')
<h2>Modifier Produit</h2>

<form action="{{ route('produits.update', $produit->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $produit->name }}" required>
    <input type="number" name="stock" value="{{ $produit->stock }}" required>
    <input type="number" step="0.01" name="price" value="{{ $produit->price }}" required>
    <button type="submit">Mettre à jour</button>
</form>
@endsection
