@extends('admin.layout')

@section('title', 'Catégories')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Catégories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Nouvelle catégorie</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Modifier</a>

                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Aucune catégorie pour le moment.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}
@endsection

