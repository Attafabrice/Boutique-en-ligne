@extends('admin.layout')

@section('title', 'Utilisateurs')

@section('content')
       <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-4">Utilisateurs</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Nouvel utilisateur</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>Statut</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Date d’inscription</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($users as $user)
            <tr>
                <td>
                    @if($user->is_active)
                        <span class="badge bg-success">Actif</span>
                    @else
                        <span class="badge bg-danger">Désactivé</span>
                    @endif 
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    <td class="d-flex gap-2">
                        <!-- FORMULAIRE MODIFIER ROLE -->
                        <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="d-flex align-items-center gap-2">
                            @csrf
                            <select name="role" class="form-select form-select-sm" style="width: 130px;">
                                <option value="client" @selected($user->role === 'client')>Client</option>
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                        </form>

                        <!-- FORMULAIRE ACTIVER / DESACTIVER -->
                       <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">
                                {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Aucun utilisateur pour le moment.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
@endsection

