@extends('layouts.app')

@section('content')
<h2>Nos Produits</h2>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px;">
@foreach($produits as $p)
<div style="border:1px solid #ddd;padding:10px">
    <img src="{{ $p->image ? asset('img/produits/'.$p->image) : asset('img/no-image.png') }}" style="width:100%;height:150px;object-fit:cover">
    <h4>{{ $p->name }}</h4>
    <p>{{ $p->price }} MAD</p>
</div>
@endforeach
</div>
@endsection
