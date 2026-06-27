@extends('layout')

@section('title', 'Validation de la commande')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="mb-0">Validation de la commande</h1>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">Retour au panier</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white">
                    <strong>Adresse & paiement</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                        @csrf

                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Adresse de livraison</label>
                            <input
                                id="shipping_address"
                                name="shipping_address"
                                type="text"
                                class="form-control @error('shipping_address') is-invalid @enderror"
                                value="{{ old('shipping_address') }}"
                                required
                            >
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="billing_address" class="form-label">Adresse de facturation (optionnel)</label>
                            <input
                                id="billing_address"
                                name="billing_address"
                                type="text"
                                class="form-control @error('billing_address') is-invalid @enderror"
                                value="{{ old('billing_address') }}"
                            >
                            @error('billing_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Si vide, on utilisera l’adresse de livraison.</div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label class="form-label d-block">Moyen de paiement</label>

                            @php
                                $payment = old('payment_method', 'wave');
                            @endphp

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_wave" value="wave" @checked($payment === 'wave')>
                                <label class="form-check-label" for="pay_wave">
                                    Wave
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_mtn" value="mtn" @checked($payment === 'mtn')>
                                <label class="form-check-label" for="pay_mtn">
                                    MTN Mobile Money
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_orange" value="orange" @checked($payment === 'orange')>
                                <label class="form-check-label" for="pay_orange">
                                    Orange Money
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_card" value="card" @checked($payment === 'card')>
                                <label class="form-check-label" for="pay_card">
                                    Carte bancaire
                                </label>
                            </div>

                            @error('payment_method')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Zone d'affichage du paiement Wave --}}
                        <div id="wavePaymentInfo" style="display: none;" class="alert alert-success">
                            <h5>📱 Paiement par Wave</h5>
                            <p>Veuillez transférer le montant sur ce numéro :</p>
                            <div class="text-center my-3">
                                <h2 class="text-primary">2250102030405</h2>
                                <p class="text-muted">Numéro Wave du marchand</p>
                            </div>
                            <div class="text-center">
                                <h4>{{ number_format($total, 0, ',', ' ') }} F CFA</h4>
                                <p class="text-muted">Montant à payer</p>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="paymentConfirmed" required>
                                <label class="form-check-label" for="paymentConfirmed">
                                    Je confirme avoir effectué le paiement sur le numéro Wave ci-dessus
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100" id="submitBtn">
                            <i class="fas fa-check"></i> Confirmer la commande
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-white">
                    <strong>Récapitulatif</strong>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        @foreach ($cart->items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-start px-0">
                                <div class="me-3">
                                    <div class="fw-semibold">{{ $item->product?->name ?? 'Produit supprimé' }}</div>
                                    <div class="text-muted small">
                                        {{ $item->quantity }} × {{ number_format($item->product?->price ?? 0, 2, ',', ' ') }} F CFA
                                    </div>
                                </div>
                                <div class="fw-semibold">
                                    {{ number_format(($item->product?->price ?? 0) * $item->quantity, 2, ',', ' ') }} F CFA
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between">
                        <div class="text-muted">Total</div>
                        <div class="fs-5 fw-bold">{{ number_format($total, 2, ',', ' ') }} F CFA</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
        const waveInfo = document.getElementById('wavePaymentInfo');
        const form = document.getElementById('orderForm');
        const submitBtn = document.getElementById('submitBtn');

        // Afficher/masquer les infos Wave
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'wave') {
                    waveInfo.style.display = 'block';
                } else {
                    waveInfo.style.display = 'none';
                }
            });
        });

        // Vérifier au chargement
        if (document.querySelector('input[name="payment_method"]:checked')?.value === 'wave') {
            waveInfo.style.display = 'block';
        }

        // Validation du formulaire
        form.addEventListener('submit', function(e) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (paymentMethod && paymentMethod.value === 'wave') {
                const confirmed = document.getElementById('paymentConfirmed');
                if (!confirmed.checked) {
                    e.preventDefault();
                    alert('Veuillez confirmer que vous avez effectué le paiement sur le numéro Wave');
                    return;
                }
            }
        });
    });
    </script>
@endsection