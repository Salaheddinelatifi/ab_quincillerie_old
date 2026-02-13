@extends('layouts.admin')

@section('content')
<div class="dashboard">

    <h1>📦 Dashboard Commandes</h1>

    <!-- Cards statistiques -->
    <div class="stats">
        <div class="card-stat">
            <h3>Total Commandes</h3>
            <p>{{ $total }}</p>
        </div>

        <div class="card-stat green">
            <h3>Commandes Aujourd’hui</h3>
            <p>{{ $totalToday }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="card-table">
        <h2>📋 Liste des commandes</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($commandes as $commande)
                <tr>
                    <td>#{{ $commande->id }}</td>
                    <td>{{ $commande->nom_client ?? 'Client' }}</td>
                    <td>{{ $commande->total ?? '0' }} MAD</td>
                    <td>{{ $commande->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('commandes.facture',$commande->id) }}" class="btn">
                            🧾 Facture
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
