@extends('layout')

@section('title', 'Inscription')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <h1 class="mb-4">Inscription</h1>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirmer</label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    class="form-control"
                                    required
                                >
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label for="role" class="form-label">Type de compte</label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="client" @selected(old('role', 'client') === 'client')>Client</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Pour créer un compte admin, un code admin est requis.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="admin_code" class="form-label">Code admin (si admin)</label>
                            <input
                                id="admin_code"
                                name="admin_code"
                                type="password"
                                class="form-control @error('admin_code') is-invalid @enderror"
                                value="{{ old('admin_code') }}"
                            >
                            @error('admin_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Créer mon compte
                        </button>
                    </form>

                    <p class="text-muted small mt-3 mb-0">
                        Déjà inscrit ? <a href="{{ route('login') }}">Connexion</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

