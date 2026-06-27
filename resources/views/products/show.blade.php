@extends('layout')

@section('title', $product->name)

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES À LA PAGE PRODUIT
       ============================================ */
    
    /* Slider */
    .carousel-indicators button {
        opacity: 0.7;
        transition: all 0.3s ease;
        border: 2px solid var(--domi-gold-dark) !important;
        border-radius: 8px !important;
        width: 60px !important;
        height: 60px !important;
        background-size: cover !important;
        background-position: center !important;
    }
    
    .carousel-indicators button:hover {
        opacity: 1;
        transform: scale(1.05);
        border-color: var(--domi-gold) !important;
    }
    
    .carousel-indicators button.active {
        opacity: 1;
        border-color: var(--domi-gold) !important;
        box-shadow: 0 0 20px rgba(169, 133, 75, 0.4);
    }
    
    /* Carousel controls */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(9, 10, 13, 0.6);
        border-radius: 50%;
        padding: 20px;
        border: 2px solid var(--domi-gold);
    }
    
    .carousel-control-prev-icon:hover,
    .carousel-control-next-icon:hover {
        background-color: rgba(169, 133, 75, 0.8);
    }

    /* Breadcrumb */
    .breadcrumb {
        background: transparent;
        padding: 0;
    }
    
    .breadcrumb-item a {
        color: var(--domi-gold);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .breadcrumb-item a:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }
    
    .breadcrumb-item.active {
        color: var(--domi-black-dark);
        font-weight: 600;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        color: var(--domi-gold-dark);
    }

    /* Images produits */
    .product-image-container {
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid var(--domi-gold-dark);
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }
    
    .product-image-container:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 8px 35px rgba(169, 133, 75, 0.15);
    }

    /* Prix */
    .product-price {
        color: var(--domi-gold);
        font-size: 2.2rem;
        font-weight: 700;
    }
    
    .product-price .currency {
        color: var(--domi-gold-dark);
        font-size: 1.2rem;
        font-weight: 400;
    }

    /* Description */
    .product-description {
        color: var(--domi-black-dark);
        line-height: 1.8;
    }

    /* Badges de stock */
    .badge-in-stock {
        background: linear-gradient(135deg, #2D7D46 0%, #3DA55D 100%);
        color: #FFFFFF;
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        font-size: 1rem;
    }
    
    .badge-out-of-stock {
        background: linear-gradient(135deg, #8B0000 0%, #CC0000 100%);
        color: #FFFFFF;
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        font-size: 1rem;
    }

    /* Card panier */
    .cart-card {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
    }
    
    .cart-card:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 8px 30px rgba(169, 133, 75, 0.12);
    }
    
    .cart-card .card-body {
        background: #FFFFFF;
    }

    /* Input quantité */
    .cart-card .form-control {
        border-color: var(--domi-gold-dark);
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .cart-card .form-control:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.2);
    }

    /* Bouton retour */
    .btn-back {
        background: var(--domi-black-dark);
        color: var(--domi-gold-light);
        border: 2px solid var(--domi-gold-dark);
        padding: 0.6rem 1.8rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .btn-back:hover {
        background: var(--domi-black);
        color: var(--domi-gold-shine);
        border-color: var(--domi-gold);
        transform: translateX(-4px);
    }

    /* Alert info pour non connecté */
    .alert-info-custom {
        background: linear-gradient(135deg, #F8F6F0 0%, #F0EDE5 100%);
        border: 2px solid var(--domi-gold-dark);
        border-radius: 12px;
        color: var(--domi-black-dark);
    }
    
    .alert-info-custom .alert-link {
        color: var(--domi-gold);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .alert-info-custom .alert-link:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-price {
            font-size: 1.8rem;
        }
        
        .carousel-indicators button {
            width: 40px !important;
            height: 40px !important;
        }
        
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')
    <!-- ============================================
    BREADCRUMB
    ============================================ -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('products.index') }}">
                    <i class="fas fa-home" style="color: var(--domi-gold);"></i> Accueil
                </a>
            </li>
            @if ($product->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('products.index', ['category' => $product->category->id]) }}">
                        <i class="fas fa-folder" style="color: var(--domi-gold-dark);"></i> {{ $product->category->name }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">
                <i class="fas fa-box" style="color: var(--domi-gold);"></i> {{ $product->name }}
            </li>
        </ol>
    </nav>

    <div class="row">
        <!-- ============================================
        SLIDER D'IMAGES
        ============================================ -->
        <div class="col-md-5 mb-4">
            @php
                $allImages = collect();
                
                if ($product->image) {
                    $allImages->push(['path' => $product->image, 'is_main' => true]);
                }
                
                $product->load('images');
                foreach ($product->images as $img) {
                    $allImages->push(['path' => $img->image_path, 'is_main' => false]);
                }
            @endphp

            @if ($allImages->count() > 0)
                <div class="product-image-container">
                    @if ($allImages->count() > 1)
                        <!-- Slider Bootstrap Carousel -->
                        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach ($allImages as $index => $img)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $img['path']) }}" 
                                             class="d-block w-100" 
                                             alt="{{ $product->name }} - Image {{ $index + 1 }}" 
                                             style="height: 500px; object-fit: cover; background: var(--domi-bg-light);">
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

                        <!-- Indicateurs du slider -->
                        <div class="carousel-indicators position-static mt-3 d-flex flex-wrap gap-2 justify-content-center">
                            @foreach ($allImages as $index => $img)
                                <button type="button" 
                                        data-bs-target="#productCarousel" 
                                        data-bs-slide-to="{{ $index }}" 
                                        class="{{ $index === 0 ? 'active' : '' }}" 
                                        aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                                        aria-label="Slide {{ $index + 1 }}"
                                        style="background-image: url('{{ asset('storage/' . $img['path']) }}');">
                                </button>
                            @endforeach
                        </div>
                    @else
                        <!-- Une seule image -->
                        <img src="{{ asset('storage/' . $allImages->first()['path']) }}" 
                             class="img-fluid" 
                             alt="{{ $product->name }}" 
                             style="max-height: 500px; object-fit: cover; width: 100%;">
                    @endif
                </div>
            @else
                <div class="d-flex align-items-center justify-content-center rounded" 
                     style="height: 400px; background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%); border: 2px solid var(--domi-gold-dark);">
                    <span style="color: var(--domi-gold-dark); font-size: 1.2rem;">
                        <i class="fas fa-image" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                        Pas d'image disponible
                    </span>
                </div>
            @endif
        </div>

        <!-- ============================================
        INFORMATIONS DU PRODUIT
        ============================================ -->
        <div class="col-md-7">
            <h1 style="color: var(--domi-black-dark); font-weight: 700; font-size: 2.2rem;">
                {{ $product->name }}
            </h1>

            @if ($product->category)
                <p class="mb-3" style="color: var(--domi-gold-dark);">
                    <strong style="color: var(--domi-black-dark);">
                        <i class="fas fa-tag" style="color: var(--domi-gold);"></i> Catégorie :
                    </strong> 
                    <a href="{{ route('products.index', ['category' => $product->category->id]) }}" 
                       style="color: var(--domi-gold); text-decoration: none; font-weight: 500;">
                        {{ $product->category->name }}
                    </a>
                </p>
            @endif

            <!-- Prix -->
            <div class="mb-4">
                <h2 class="product-price">
                    {{ number_format($product->price, 2, ',', ' ') }} 
                    <span class="currency">F CFA</span>
                </h2>
            </div>

            <!-- Stock -->
            <div class="mb-4">
                @if ($product->stock > 0)
                    <span class="badge-in-stock">
                        <i class="fas fa-check-circle"></i> En stock ({{ $product->stock }} disponibles)
                    </span>
                @else
                    <span class="badge-out-of-stock">
                        <i class="fas fa-times-circle"></i> Rupture de stock
                    </span>
                @endif
            </div>

            <!-- Description -->
            @if ($product->description)
                <div class="mb-4">
                    <h4 style="color: var(--domi-black-dark); font-weight: 600;">
                        <i class="fas fa-align-left" style="color: var(--domi-gold);"></i> Description
                    </h4>
                    <p class="product-description">{{ $product->description }}</p>
                </div>
            @endif

            <!-- Ajouter au panier -->
            @if ($product->stock > 0)
                @auth
                    <div class="card cart-card">
                        <div class="card-body">
                            <h5 style="color: var(--domi-black-dark); font-weight: 600; margin-bottom: 1rem;">
                                <i class="fas fa-shopping-cart" style="color: var(--domi-gold);"></i> Ajouter au panier
                            </h5>
                            <form method="POST" action="{{ route('cart.add', $product) }}" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-4 col-md-3">
                                    <label for="quantity" class="form-label" style="color: var(--domi-black-dark); font-weight: 500;">
                                        Quantité
                                    </label>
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
                                <div class="col-8 col-md-9 d-grid">
                                    <button type="submit" class="btn btn-gold">
                                        <i class="fas fa-cart-plus"></i> Ajouter au panier
                                    </button>
                                </div>
                            </form>
                            <p class="text-muted small mt-2 mb-0" style="color: var(--domi-gold-dark) !important;">
                                <i class="fas fa-info-circle"></i> Stock disponible : {{ $product->stock }}
                            </p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info-custom">
                        <p class="mb-0">
                            <i class="fas fa-sign-in-alt" style="color: var(--domi-gold);"></i>
                            <a href="{{ route('login') }}" class="alert-link">Connectez-vous</a> 
                            pour ajouter ce produit au panier.
                        </p>
                    </div>
                @endauth
            @endif
        </div>
    </div>

    <!-- ============================================
    BOUTON RETOUR
    ============================================ -->
    <div class="mt-4">
        <a href="{{ route('products.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour au catalogue
        </a>
    </div>
@endsection