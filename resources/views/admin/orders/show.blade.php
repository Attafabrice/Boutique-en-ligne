@extends('admin.layout')

@section('title', 'Détail commande')

@section('content')
    <h1 class="mb-4">Commande #{{ $order->id }}</h1>

    <div class="mb-4">
        <h5>Informations client</h5>
        <p><strong>Nom :</strong> {{ $order->user?->name }}</p>
        <p><strong>Adresse livraison :</strong> {{ $order->shipping_address }}</p>
        <p><strong>Adresse facturation :</strong> {{ $order->billing_address }}</p>
        <p><strong>Moyen de paiement :</strong>
            @switch($order->payment_method)
                @case('wave') Wave @break
                @case('mtn') MTN Mobile Money @break
                @case('orange') Orange Money @break
                @case('card') Carte bancaire @break
                @default -
            @endswitch
        </p>
        <p><strong>Statut paiement :</strong> {{ $order->payment_status }}</p>
    </div>

    <div class="mb-4">
        <h5>Statut de la commande</h5>

        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="row g-3 align-items-center">
            @csrf
            <div class="col-auto">
                <select name="status" class="form-select">
                    @foreach (['en_attente', 'validee', 'expediee', 'livree', 'annulee'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </div>
        </form>
    </div>

    <div class="mb-4">
        <h5>Articles</h5>
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product?->name }}</td>
                    <td>{{ number_format($item->unit_price, 2, ',', ' ') }} F CFA</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price * $item->quantity, 2, ',', ' ') }} F CFA</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <p class="text-end fs-5">
            <strong>Total :</strong> {{ number_format($order->total_amount, 2, ',', ' ') }} F CFA
        </p>
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Retour à la liste</a>
@endsection

