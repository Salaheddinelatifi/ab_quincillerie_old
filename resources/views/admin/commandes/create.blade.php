@extends('layouts.app')

@section('content')
<h2>Ajouter commande</h2>

<form method="POST" action="{{ route('admin.commandes.store') }}">
    @csrf

    {{-- ================= CLIENT ================= --}}
    <h4>Client</h4>
    <div class="form-group">
        <label>Nom client</label>
        <input type="text" id="client_name" name="client_name" placeholder="Nom du client" value="{{ old('client_name') }}" required>

        {{-- مهم --}}
        <input type="hidden" name="client_id" id="client_id">

        <div id="client_list" class="list-group"></div>
    </div>

    <div class="form-group">
        <label>Téléphone</label>
        <input type="text" name="client_tel" placeholder="Téléphone" value="{{ old('client_tel') }}" required>
    </div>

    <hr>

    {{-- ================= PRODUITS ================= --}}
    <h4>Produits</h4>
    @foreach($produits as $produit)
        <div style="border:1px solid #ccc;padding:10px;margin-bottom:8px">
            <label>
                <input type="checkbox" name="items[{{ $produit->id }}][selected]" value="1">
                <strong>{{ $produit->name }}</strong>
            </label>
            <br>
            Prix: {{ number_format($produit->price, 2) }} MAD |
            Stock: {{ $produit->stock }}

            <input type="hidden" name="items[{{ $produit->id }}][produit_id]" value="{{ $produit->id }}">

            <br><br>
            Quantité:
            <input type="number" name="items[{{ $produit->id }}][quantity]" min="1" value="1" style="width:80px">
        </div>
    @endforeach

    <hr>

    {{-- ================= TVA ================= --}}
    <label>
        <input type="checkbox" name="tva" value="1">
        Appliquer TVA 20%
    </label>

    <br><br>

    <button type="submit" class="btn btn-success">Enregistrer commande</button>
</form>

{{-- ================= AUTOCOMPLETE CLIENT ================= --}}
<script>
document.getElementById('client_name').addEventListener('keyup', function () {
    let query = this.value;

    if (query.length < 2) {
        document.getElementById('client_list').innerHTML = '';
        return;
    }

    fetch('/clients/search?q=' + query)
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(client => {
                html += `
                    <a href="#"
                       class="list-group-item list-group-item-action"
                       onclick="selectClient(${client.id}, '${client.nom}', '${client.telephone ?? ''}')">
                        ${client.nom} - ${client.telephone ?? ''}
                    </a>
                `;
            });
            document.getElementById('client_list').innerHTML = html;
        });
});

function selectClient(id, name, tel) {
    document.getElementById('client_name').value = name;
    document.getElementById('client_id').value = id;
    document.querySelector('input[name="client_tel"]').value = tel;
    document.getElementById('client_list').innerHTML = '';
}
</script>
@endsection
