@extends('layouts.app')

@section('content')
<h2>Ajouter produit</h2>

<form method="POST" action="{{ route('admin.produits.store') }}" enctype="multipart/form-data">
@csrf

<input type="text" name="name" placeholder="Nom produit" required><br><br>
<input type="number" name="stock" placeholder="Stock" required><br><br>
<input type="number" step="0.01" name="price" placeholder="Prix" required><br><br>
<input type="file" name="image"><br><br>

<button type="submit">Enregistrer</button>
</form>
@endsection
