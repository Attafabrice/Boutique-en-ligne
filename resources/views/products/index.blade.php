@extends('layout')

@section('title', 'Catalogue produits')

@section('content')
    <h1 class="mb-4" style="color: var(--domi-black-dark);">
        <span style="color: var(--domi-gold);">✨</span> Catalogue produits
    </h1>
    
    @include('slider')

    <!-- Formulaire de recherche et filtre -->
    <div class="card card-premium mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" class="row g-3">
                <!-- Champ de recherche -->
                <div class="col-md-6">
                    <label for="search" class="form-label" style="color: var(--domi-black-dark); font-weight: 600;">
                        <i class="fas fa-search" style="color: var(--domi-gold);"></i> Rechercher un produit
                    </label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="Nom ou mot-clé..." value="{{ request('search') }}"
                           style="border-color: var(--domi-gold-dark); border-radius: 8px;">
                </div>

                <!-- Filtre par catégorie -->
                <div class="col-md-4">
                    <label for="category" class="form-label" style="color: var(--domi-black-dark); font-weight: 600;">
                        <i class="fas fa-tags" style="color: var(--domi-gold);"></i> Catégorie
                    </label>
                    <select class="form-select" id="category" name="category"
                            style="border-color: var(--domi-gold-dark); border-radius: 8px;">
                        <option value="">Toutes les catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Boutons -->
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
  
    <!-- Affichage des résultats -->
    @if ($products->count() > 0)
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-md-4 col-lg-3">
                    <div class="card card-premium h-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}" 
                                 style="height: 200px; object-fit: cover; border-bottom: 2px solid var(--domi-gold-dark);">
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%); border-bottom: 2px solid var(--domi-gold-dark);">
                                <span style="color: var(--domi-gold-dark); font-weight: 600;">
                                    <i class="fas fa-image" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                                    Pas d'image
                                </span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title" style="color: var(--domi-black-dark); font-weight: 700;">
                                {{ $product->name }}
                            </h5>
                            <p class="text-muted small mb-2">
                                @if ($product->category)
                                    <span style="color: var(--domi-gold-dark);">
                                        <i class="fas fa-folder"></i> {{ $product->category->name }}
                                    </span>
                                @endif
                            </p>
                            <p class="card-text flex-grow-1" style="color: var(--domi-black-dark);">
                                @if ($product->description)
                                    {{ Str::limit($product->description, 100) }}
                                @else
                                    <em style="color: var(--domi-gold-dark);">Aucune description</em>
                                @endif
                            </p>
                            <div class="mt-auto">
                                <p class="fs-4 fw-bold mb-2" style="color: var(--domi-gold);">
                                    {{ number_format($product->price, 2, ',', ' ') }} <span style="font-size: 0.9rem; color: var(--domi-gold-dark);">F CFA</span>
                                </p>
                                <p class="small mb-3">
                                    @if ($product->stock > 0)
                                        <span class="badge" style="background: linear-gradient(135deg, #2D7D46 0%, #3DA55D 100%); color: #FFFFFF; padding: 0.4rem 0.8rem; border-radius: 50px;">
                                            <i class="fas fa-check-circle"></i> En stock ({{ $product->stock }})
                                        </span>
                                    @else
                                        <span class="badge" style="background: linear-gradient(135deg, #8B0000 0%, #CC0000 100%); color: #FFFFFF; padding: 0.4rem 0.8rem; border-radius: 50px;">
                                            <i class="fas fa-times-circle"></i> Rupture de stock
                                        </span>
                                    @endif
                                </p>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-gold">
                                        <i class="fas fa-eye"></i> Voir le détail
                                    </a>

                                    @auth
                                        @if ($product->stock > 0)
                                            <form method="POST" action="{{ route('cart.add', $product) }}" class="d-grid">
                                                @csrf
                                                <button type="submit" class="btn btn-gold-outline">
                                                    <i class="fas fa-cart-plus"></i> Ajouter au panier
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn" style="background: var(--domi-black-dark); color: var(--domi-gold-light); border: 1px solid var(--domi-gold-dark); transition: all 0.3s ease;">
                                            <i class="fas fa-sign-in-alt"></i> Se connecter pour acheter
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="alert" style="background: linear-gradient(135deg, #F8F6F0 0%, #F0EDE5 100%); border: 2px solid var(--domi-gold-dark); border-radius: 12px; color: var(--domi-black-dark);">
            <h5 style="color: var(--domi-gold);">
                <i class="fas fa-box-open"></i> Aucun produit trouvé
            </h5>
            <p class="mb-0">
                @if (request('search') || request('category'))
                    Essayez de modifier vos critères de recherche.
                @else
                    Aucun produit n'est disponible pour le moment.
                @endif
            </p>
        </div>
    @endif
@endsection

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES AU CATALOGUE
       ============================================ */
    
    /* Cartes produits */
    .card-premium {
        background: #FFFFFF;
        border: 1px solid var(--domi-gold-dark);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        transition: all 0.4s ease;
    }

    .card-premium:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(169, 133, 75, 0.15);
        border-color: var(--domi-gold);
    }

    /* Inputs de recherche */
    .form-control:focus,
    .form-select:focus {
        border-color: var(--domi-gold) !important;
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.2) !important;
    }

    /* Pagination personnalisée */
    .pagination .page-link {
        color: var(--domi-gold);
        border: 1px solid var(--domi-gold-dark);
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-light) 100%);
        color: var(--domi-black-dark);
        border-color: var(--domi-gold);
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
        border-color: var(--domi-gold);
        color: var(--domi-gold-shine);
    }

    .pagination .page-item.disabled .page-link {
        color: var(--domi-gold-dark);
        background: #F8F6F0;
        border-color: #E8E0D4;
    }

    /* Hover sur les boutons */
    .btn-gold-outline:hover {
        background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-light) 100%);
        color: var(--domi-black-dark);
        border-color: var(--domi-gold-light);
        transform: translateY(-2px);
    }

    /* Titre avec dégradé doré */
    h1 span {
        background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-shine) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-premium:hover {
            transform: translateY(-4px);
        }
        
        .card-premium .card-title {
            font-size: 1.1rem;
        }
        
        .fs-4 {
            font-size: 1.3rem !important;
        }
    }
</style>
@endpush