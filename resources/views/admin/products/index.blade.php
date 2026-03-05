@extends('admin.layout')

@section('title', 'Produits')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Nouveau produit</a>
    </div>

    <table class="table table-striped align-middle" style="width:100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Actif</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name }}</td>
                <td>{{ number_format($product->price, 2, ',', ' ') }} CFA</td>
                <td>{{ $product->stock }}</td>
                <td>
                    @if ($product->is_active)
                        <span class="badge text-bg-success">Actif</span>
                    @else
                        <span class="badge text-bg-secondary">Inactif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Mod</a>

                    <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-secondary" type="submit">
                            {{ $product->is_active ? 'Désactiver' : 'Activer' }}
                        </button>
                    </form>

                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Sup</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Aucun produit pour le moment.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
@endsection

