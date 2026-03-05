@extends('layout')

@section('title', $product->name)

@push('styles')
<style>
    .carousel-indicators button {
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    .carousel-indicators button:hover,
    .carousel-indicators button.active {
        opacity: 1;
    }
</style>
@endpush

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Accueil</a></li>
            @if ($product->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('products.index', ['category' => $product->category->id]) }}">
                        {{ $product->category->name }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Slider d'images du produit -->
        <div class="col-md-5 mb-4">
            @php
                // Récupérer toutes les images : image principale + images supplémentaires
                $allImages = collect();
                
                // Ajouter l'image principale si elle existe
                if ($product->image) {
                    $allImages->push(['path' => $product->image, 'is_main' => true]);
                }
                
                // Ajouter les images supplémentaires
                $product->load('images');
                foreach ($product->images as $img) {
                    $allImages->push(['path' => $img->image_path, 'is_main' => false]);
                }
            @endphp

            @if ($allImages->count() > 0)
                @if ($allImages->count() > 1)
                    <!-- Slider Bootstrap Carousel pour plusieurs images -->
                    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded">
                            @foreach ($allImages as $index => $img)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $img['path']) }}" class="d-block w-100" alt="{{ $product->name }} - Image {{ $index + 1 }}" style="height: 500px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Précédent</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Suivant</span>
                        </button>
                    </div>

                    <!-- Indicateurs du slider (petits points en bas) -->
                    <div class="carousel-indicators position-static mt-3">
                        @foreach ($allImages as $index => $img)
                            <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}" 
                                    class="{{ $index === 0 ? 'active' : '' }}" 
                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                                    aria-label="Slide {{ $index + 1 }}"
                                    style="width: 60px; height: 60px; background-size: cover; background-image: url('{{ asset('storage/' . $img['path']) }}'); border: 2px solid {{ $index === 0 ? '#0d6efd' : '#dee2e6' }}; border-radius: 5px;">
                            </button>
                        @endforeach
                    </div>
                @else
                    <!-- Une seule image, pas besoin de slider -->
                    <img src="{{ asset('storage/' . $allImages->first()['path']) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 500px; object-fit: cover; width: 100%;">
                @endif
            @else
                <div class="bg-secondary d-flex align-items-center justify-content-center rounded" style="height: 400px;">
                    <span class="text-white fs-4">Pas d'image disponible</span>
                </div>
            @endif
        </div>

        <!-- Informations du produit -->
        <div class="col-md-7">
            <h1 class="mb-3">{{ $product->name }}</h1>

            @if ($product->category)
                <p class="text-muted mb-3">
                    <strong>Catégorie :</strong> 
                    <a href="{{ route('products.index', ['category' => $product->category->id]) }}">
                        {{ $product->category->name }}
                    </a>
                </p>
            @endif

            <div class="mb-4">
                <h2 class="text-primary mb-0">
                    {{ number_format($product->price, 2, ',', ' ') }} F CFA
                </h2>
            </div>

            <div class="mb-4">
                @if ($product->stock > 0)
                    <span class="badge bg-success fs-6 mb-2">En stock ({{ $product->stock }} disponibles)</span>
                @else
                    <span class="badge bg-danger fs-6 mb-2">Rupture de stock</span>
                @endif
            </div>

            @if ($product->description)
                <div class="mb-4">
                    <h4>Description</h4>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif

            <!-- Ajouter au panier -->
            @if ($product->stock > 0)
                @auth
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('cart.add', $product) }}" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-6 col-md-4">
                                    <label for="quantity" class="form-label">Quantité</label>
                                    <input
                                        id="quantity"
                                        name="quantity"
                                        type="number"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        value="1"
                                        class="form-control"
                                    >
                                </div>
                                <div class="col-6 col-md-8 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        Ajouter au panier
                                    </button>
                                </div>
                            </form>
                            <p class="text-muted small mt-2 mb-0">
                                Stock disponible : {{ $product->stock }}
                            </p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <p class="mb-0">
                            <a href="{{ route('login') }}" class="alert-link">Connectez-vous</a> pour ajouter ce produit au panier.
                        </p>
                    </div>
                @endauth
            @endif
        </div>
    </div>

    <!-- Bouton retour -->
    <div class="mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Retour au catalogue</a>
    </div>
@endsection
