@extends('layouts.app')

@section('content')
<h2>Modifier Produit</h2>

<form method="POST" action="{{ route('produits.update', $produit->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
        <label>Nom Produit:</label>
        <input type="text" name="name" value="{{ $produit->name }}" required>
    </div>
    <div>
        <label>Stock:</label>
        <input type="number" name="stock" value="{{ $produit->stock }}" required min="0">
    </div>
    <div>
        <label>Prix (MAD):</label>
        <input type="number" name="price" value="{{ $produit->price }}" required step="0.01" min="0">
    </div>
    <div>
        <label>Image:</label>
        <input type="file" name="image" accept="image/*">
        @if($produit->image)
            <br><img src="{{ asset('img/produits/'.$produit->image) }}" style="width:100px; height:100px; object-fit:cover; margin-top:5px;">
        @endif
    </div>
    <button type="submit" style="margin-top:10px; padding:10px 20px; background:#2f7b45; color:white; border:none; border-radius:6px;">
        Enregistrer Modifications
    </button>
</form>
@endsection
