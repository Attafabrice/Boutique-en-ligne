@extends('layout')

@section('title', 'Catalogue produits')

@section('content')
    <h1 class="mb-4">Catalogue produits</h1>
        @include('slider')
    <!-- Formulaire de recherche et filtre -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" class="row g-3">
                <!-- Champ de recherche -->
                <div class="col-md-6">
                    <label for="search" class="form-label">Rechercher un produit</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="Nom ou mot-clé..." value="{{ request('search') }}">
                </div>

                <!-- Filtre par catégorie -->
                <div class="col-md-4">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-select" id="category" name="category">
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
                    <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                </div>
            </form>
        </div>
    </div>
  
    
    <!-- Affichage des résultats -->
    @if ($products->count() > 0)
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-white">Pas d'image</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="text-muted small mb-2">
                                @if ($product->category)
                                    {{ $product->category->name }}
                                @endif
                            </p>
                            <p class="card-text flex-grow-1">
                                @if ($product->description)
                                    {{ Str::limit($product->description, 100) }}
                                @else
                                    <em>Aucune description</em>
                                @endif
                            </p>
                            <div class="mt-auto">
                                <p class="fs-4 fw-bold text-primary mb-2">
                                    {{ number_format($product->price, 2, ',', ' ') }} F CFA
                                </p>
                                <p class="small mb-3">
                                    @if ($product->stock > 0)
                                        <span class="badge bg-success">En stock ({{ $product->stock }})</span>
                                    @else
                                        <span class="badge bg-danger">Rupture de stock</span>
                                    @endif
                                </p>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-primary">
                                        Voir le détail
                                    </a>

                                    @auth
                                        @if ($product->stock > 0)
                                            <form method="POST" action="{{ route('cart.add', $product) }}" class="d-grid">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-primary">
                                                    Ajouter au panier
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                                            Se connecter pour acheter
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
        <div class="alert alert-info">
            <h5>Aucun produit trouvé</h5>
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
