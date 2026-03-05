@extends('admin.layout')

@section('title', 'Créer un utilisateur')

@section('content')
<h1>Créer un utilisateur</h1>

<form action="{{ route('admin.users.store') }}" method="POST" class="w-50">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Rôle</label>
        <select name="role" id="role" class="form-select">
            <option value="client">Client</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Créer l'utilisateur</button>
</form>
@endsection
