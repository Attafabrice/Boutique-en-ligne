@extends('layout')

@section('title', 'Commande confirmée')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="mb-3">Commande confirmée</h1>
            <p class="mb-1">
                Merci, votre commande <strong>#{{ $order->id }}</strong> a bien été enregistrée.
            </p>
            <p class="text-muted mb-4">
                Statut: {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </p>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">Voir le détail</a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">Mes commandes</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Continuer mes achats</a>
            </div>
        </div>
    </div>
@endsection

