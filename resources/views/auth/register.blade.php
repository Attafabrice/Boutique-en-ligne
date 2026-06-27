@extends('layout')

@section('title', 'Inscription')

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES À LA PAGE D'INSCRIPTION
       ============================================ */
    
    .register-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }
    
    .register-card {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 50px rgba(9, 10, 13, 0.08);
        transition: all 0.3s ease;
    }
    
    .register-card:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 15px 60px rgba(169, 133, 75, 0.12);
    }
    
    .register-card .card-header {
        background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
        color: var(--domi-gold-shine);
        border-bottom: 3px solid var(--domi-gold);
        padding: 1.5rem;
        text-align: center;
    }
    
    .register-card .card-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--domi-gold-shine) 0%, var(--domi-gold-light) 50%, var(--domi-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .register-card .card-header .subtitle {
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 0.25rem;
        -webkit-text-fill-color: var(--domi-gold-dark);
    }
    
    .register-card .card-body {
        background: #FFFFFF;
        padding: 2rem;
    }
    
    /* Logo dans le header */
    .register-logo {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 3px solid var(--domi-gold);
        padding: 5px;
        margin-bottom: 0.5rem;
        background: var(--domi-black-dark);
    }
    
    /* Labels */
    .register-card .form-label {
        color: var(--domi-black-dark);
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .register-card .form-label .label-icon {
        color: var(--domi-gold);
        margin-right: 0.5rem;
    }
    
    /* Inputs */
    .register-card .form-control,
    .register-card .form-select {
        border: 2px solid #E8E0D4;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #FCFCFA;
    }
    
    .register-card .form-control:focus,
    .register-card .form-select:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.15);
        background: #FFFFFF;
    }
    
    .register-card .form-control.is-invalid,
    .register-card .form-select.is-invalid {
        border-color: #DC3545;
    }
    
    .register-card .form-control.is-invalid:focus,
    .register-card .form-select.is-invalid:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
    }
    
    .register-card .invalid-feedback {
        color: #DC3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    .register-card .form-text {
        color: var(--domi-gold-dark);
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    /* Input group pour les icônes */
    .register-card .input-group-text {
        background: var(--domi-black-dark);
        border-color: var(--domi-gold-dark);
        color: var(--domi-gold-light);
        border-radius: 10px 0 0 10px;
    }
    
    .register-card .input-group .form-control {
        border-radius: 0 10px 10px 0;
        border-left: none;
    }
    
    .register-card .input-group .form-control:focus {
        border-left: none;
    }
    
    /* Séparateur */
    .register-card hr {
        border-color: var(--domi-gold-dark);
        opacity: 0.3;
        margin: 1.5rem 0;
    }
    
    /* Bouton d'inscription */
    .btn-register {
        background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-light) 100%);
        color: var(--domi-black-dark);
        border: none;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 0.8rem;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(169, 133, 75, 0.25);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-register:hover {
        background: linear-gradient(135deg, var(--domi-gold-light) 0%, var(--domi-gold-shine) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(169, 133, 75, 0.35);
        color: var(--domi-black-dark);
    }
    
    .btn-register:active {
        transform: translateY(0);
    }
    
    .btn-register i {
        margin-right: 0.5rem;
    }
    
    /* Message connexion */
    .login-message {
        text-align: center;
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #E8E0D4;
    }
    
    .login-message a {
        color: var(--domi-gold);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .login-message a:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }
    
    .login-message a i {
        margin-right: 0.3rem;
    }
    
    /* Alert d'erreur */
    .register-alert {
        border: 2px solid #DC3545;
        border-radius: 10px;
        background: linear-gradient(135deg, #FDE8E8 0%, #F5D6D6 100%);
        color: var(--domi-black-dark);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }
    
    .register-alert i {
        color: #DC3545;
        margin-right: 0.5rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .register-card .card-body {
            padding: 1.5rem;
        }
        
        .register-card .card-header h1 {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .register-card .card-body {
            padding: 1.25rem;
        }
        
        .btn-register {
            font-size: 1rem;
            padding: 0.7rem;
        }
        
        .register-card .row.g-3 {
            --bs-gutter-y: 0.5rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="register-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-7 col-lg-6">
                <!-- ============================================
                CARTE D'INSCRIPTION
                ============================================ -->
                <div class="card register-card">
                    <!-- Header avec logo -->
                    <div class="card-header">
                        <div class="text-center">
                            <img src="{{ asset('img/logo_domi.jpg') }}" alt="DOMI" class="register-logo">
                            <h1>
                                <i class="fas fa-user-plus" style="-webkit-text-fill-color: var(--domi-gold);"></i>
                                Inscription
                            </h1>
                            <div class="subtitle">
                                <i class="fas fa-store"></i> Créez votre compte MaBoutique
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Messages d'erreur -->
                        @if ($errors->any())
                            <div class="register-alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Erreur :</strong> Veuillez corriger les champs ci-dessous.
                            </div>
                        @endif

                        <!-- Formulaire -->
                        <form method="POST" action="{{ route('register.store') }}">
                            @csrf

                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user label-icon"></i> Nom
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}"
                                        placeholder="Votre nom complet"
                                        required
                                        autofocus
                                    >
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope label-icon"></i> Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}"
                                        placeholder="exemple@email.com"
                                        required
                                    >
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Mot de passe -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock label-icon"></i> Mot de passe
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-key"></i>
                                        </span>
                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="••••••••"
                                            required
                                        >
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">
                                        <i class="fas fa-check-circle label-icon" style="color: var(--domi-gold);"></i> Confirmer
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-check"></i>
                                        </span>
                                        <input
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            type="password"
                                            class="form-control"
                                            placeholder="••••••••"
                                            required
                                        >
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Type de compte -->
                            <div class="mb-3">
                                <label for="role" class="form-label">
                                    <i class="fas fa-user-tag label-icon"></i> Type de compte
                                </label>
                                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="client" @selected(old('role', 'client') === 'client')>
                                        <i class="fas fa-user"></i> Client
                                    </option>
                                    <option value="admin" @selected(old('role') === 'admin')>
                                        <i class="fas fa-user-shield"></i> Admin
                                    </option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle"></i>
                                    Pour créer un compte admin, un code admin est requis.
                                </div>
                            </div>

                            <!-- Code admin -->
                            {{-- <div class="mb-3">
                                <label for="admin_code" class="form-label">
                                    <i class="fas fa-shield-alt label-icon"></i> Code admin <span class="text-muted">(si admin)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-shield-alt"></i>
                                    </span>
                                    <input
                                        id="admin_code"
                                        name="admin_code"
                                        type="password"
                                        class="form-control @error('admin_code') is-invalid @enderror"
                                        value="{{ old('admin_code') }}"
                                        placeholder="Code admin requis pour créer un compte admin"
                                    >
                                </div>
                                @error('admin_code')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div> --}}

                            <!-- Bouton d'inscription -->
                            <button type="submit" class="btn btn-register w-100">
                                <i class="fas fa-user-plus"></i> Créer mon compte
                            </button>
                        </form>

                        <!-- Message connexion -->
                        <div class="login-message">
                            <i class="fas fa-info-circle"></i>
                            Déjà inscrit ? 
                            <a href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i> Connexion
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection