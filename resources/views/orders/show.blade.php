@extends('layout')

@section('title', 'Détail de la commande')

@section('content')
<h1 class="mb-4">Commande #{{ $order->id }}</h1>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Date :</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Statut :</strong> 
            <span class="badge
                @if($order->status === 'en_attente') bg-warning
                @elseif($order->status === 'validee') bg-primary
                @elseif($order->status === 'expediee') bg-info
                @elseif($order->status === 'livree') bg-success
                @elseif($order->status === 'annulee') bg-danger
                @endif">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </p>
        <p><strong>Moyen de paiement :</strong>
            @switch($order->payment_method)
                @case('wave') Wave @break
                @case('mtn') MTN Mobile Money @break
                @case('orange') Orange Money @break
                @case('card') Carte bancaire @break
                @default -
            @endswitch
        </p>
        <p><strong>Statut paiement :</strong>
            @php
                $pStatus = $order->payment_status;
            @endphp
            <span class="badge
                @if($pStatus === 'paid') bg-success
                @elseif($pStatus === 'failed') bg-danger
                @else bg-warning
                @endif">
                @if($pStatus === 'paid') Payé
                @elseif($pStatus === 'failed') Échec
                @else En attente
                @endif
            </span>
        </p>
        <p><strong>Adresse livraison :</strong> {{ $order->shipping_address }}</p>
        <p><strong>Adresse facturation :</strong> {{ $order->billing_address }}</p>
        <p><strong>Total :</strong> 
            {{ number_format($order->total_amount, 2, ',', ' ') }} F CFA
        </p>
    </div>
</div>

<h4>Produits commandés</h4>

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Sous-total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>
                    @if($item->product && $item->product->image)
                        <img src="{{ asset('storage/'.$item->product->image) }}" 
                             width="50" class="me-2">
                    @endif
                    {{ $item->product->name ?? 'Produit supprimé' }}
                </td>
                <td>{{ number_format($item->unit_price, 2, ',', ' ') }} F CFA</td>
                <td>{{ $item->quantity }}</td>
                <td>
                    {{ number_format($item->unit_price * $item->quantity, 2, ',', ' ') }} F CFA
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex flex-wrap gap-2 mt-3">
    @if($order->status === 'en_attente')
        <form method="POST" action="{{ route('orders.cancel', $order) }}"
              onsubmit="return confirm('Annuler cette commande ? Le stock sera restauré.');">
            @csrf
            <button type="submit" class="btn btn-outline-danger">Annuler la commande</button>
        </form>
    @endif

    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">Mes commandes</a>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Retour au catalogue</a>
</div>
@endsection
