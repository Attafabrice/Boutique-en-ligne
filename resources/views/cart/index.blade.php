@extends('layout')

@section('title', 'Mon panier')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="mb-0">Mon panier</h1>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Continuer mes achats</a>
    </div>

    @if ($cart->items->count() === 0)
        <div class="alert alert-info">
            Votre panier est vide.
        </div>
    @else
        @if($hasIssues ?? false)
            <div class="alert alert-warning">
                Votre panier contient un ou plusieurs problèmes (produit indisponible ou quantité supérieure au stock).
                Merci de corriger avant de passer commande.
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-end">Prix unitaire</th>
                            <th style="width: 240px;">Quantité</th>
                            <th class="text-end">Total (ligne)</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($cart->items as $item)
                            @php
                                $product = $item->product;
                                $isUnavailable = !$product || !$product->is_active;
                                $isOverStock = $product && $item->quantity > $product->stock;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" width="60" height="60" style="object-fit: cover;" class="rounded">
                                        @else
                                            <div class="bg-secondary rounded" style="width: 60px; height: 60px;"></div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $item->product?->name ?? 'Produit indisponible' }}
                                                @if($isUnavailable)
                                                    <span class="badge bg-secondary ms-2">Indisponible</span>
                                                @elseif($isOverStock)
                                                    <span class="badge bg-warning text-dark ms-2">Stock insuffisant</span>
                                                @endif
                                            </div>
                                            @if($product)
                                                <div class="text-muted small">
                                                    Stock: {{ $item->product->stock }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    {{ number_format($item->product?->price ?? 0, 2, ',', ' ') }} F CFA
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('cart.items.update', $item) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            min="1"
                                            @if($product) max="{{ $product->stock }}" @endif
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            class="form-control @if($isUnavailable || $isOverStock) is-invalid @endif"
                                            @disabled($isUnavailable)
                                        >
                                        <button class="btn btn-outline-secondary" type="submit" @disabled($isUnavailable)>OK</button>
                                    </form>
                                    @if($isUnavailable)
                                        <div class="text-muted small mt-1">Ce produit n’est plus disponible. Supprime-le du panier.</div>
                                    @elseif($isOverStock)
                                        <div class="text-muted small mt-1">Ajuste la quantité (max: {{ $product->stock }}).</div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    {{ number_format(($item->product?->price ?? 0) * $item->quantity, 2, ',', ' ') }} F CFA
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Vider le panier</button>
                    </form>

                    <div class="text-end">
                        <div class="text-muted">Total</div>
                        <div class="fs-4 fw-bold">{{ number_format($total, 2, ',', ' ') }} F CFA</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg @if($hasIssues ?? false) disabled @endif"
               @if($hasIssues ?? false) aria-disabled="true" tabindex="-1" @endif>
                Passer à la commande
            </a>
        </div>
    @endif
@endsection

