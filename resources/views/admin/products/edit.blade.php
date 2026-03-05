@extends('admin.layout')

@section('title', 'Modifier produit')

@section('content')
    <h1 class="mb-4">Modifier le produit #{{ $product->id }}</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Catégorie</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">-- Sélectionner une catégorie --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image principale du produit</label>
            @if ($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-width: 200px;">
                    <p class="small text-muted mb-0">Image principale actuelle</p>
                </div>
            @endif
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <small class="form-text text-muted">Laisser vide pour conserver l'image actuelle. Formats acceptés : JPG, PNG, GIF.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Images supplémentaires (galerie)</label>
            @if ($product->images->count() > 0)
                <div class="row g-2 mb-3">
                    @foreach ($product->images as $image)
                        <div class="col-md-3">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Image {{ $loop->iteration }}" class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">
                                <form action="{{ route('admin.products.images.delete', ['product' => $product->id, 'image' => $image->id]) }}" method="POST" class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Supprimer cette image ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">×</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
            <small class="form-text text-muted">Tu peux ajouter plusieurs images supplémentaires. Elles apparaîtront dans un slider sur la page détail du produit.</small>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Prix</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">
                Produit actif (visible côté client)
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

