@extends('layout')

@section('title', 'Connexion')

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES À LA PAGE DE CONNEXION
       ============================================ */
    
    .login-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }
    
    .login-card {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 50px rgba(9, 10, 13, 0.08);
        transition: all 0.3s ease;
    }
    
    .login-card:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 15px 60px rgba(169, 133, 75, 0.12);
    }
    
    .login-card .card-header {
        background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
        color: var(--domi-gold-shine);
        border-bottom: 3px solid var(--domi-gold);
        padding: 1.5rem;
        text-align: center;
    }
    
    .login-card .card-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--domi-gold-shine) 0%, var(--domi-gold-light) 50%, var(--domi-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .login-card .card-header .subtitle {
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 0.25rem;
        -webkit-text-fill-color: var(--domi-gold-dark);
    }
    
    .login-card .card-body {
        background: #FFFFFF;
        padding: 2rem;
    }
    
    /* Logo dans le header */
    .login-logo {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 3px solid var(--domi-gold);
        padding: 5px;
        margin-bottom: 0.5rem;
        background: var(--domi-black-dark);
    }
    
    /* Labels */
    .login-card .form-label {
        color: var(--domi-black-dark);
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .login-card .form-label .label-icon {
        color: var(--domi-gold);
        margin-right: 0.5rem;
    }
    
    /* Inputs */
    .login-card .form-control {
        border: 2px solid #E8E0D4;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #FCFCFA;
    }
    
    .login-card .form-control:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.15);
        background: #FFFFFF;
    }
    
    .login-card .form-control.is-invalid {
        border-color: #DC3545;
    }
    
    .login-card .form-control.is-invalid:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
    }
    
    .login-card .invalid-feedback {
        color: #DC3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    /* Checkbox personnalisée */
    .login-card .form-check-input {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 4px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .login-card .form-check-input:checked {
        background-color: var(--domi-gold);
        border-color: var(--domi-gold);
    }
    
    .login-card .form-check-input:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.15);
    }
    
    .login-card .form-check-label {
        color: var(--domi-black-dark);
        font-weight: 500;
        cursor: pointer;
    }
    
    /* Bouton de connexion */
    .btn-login {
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
    
    .btn-login:hover {
        background: linear-gradient(135deg, var(--domi-gold-light) 0%, var(--domi-gold-shine) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(169, 133, 75, 0.35);
        color: var(--domi-black-dark);
    }
    
    .btn-login:active {
        transform: translateY(0);
    }
    
    .btn-login i {
        margin-right: 0.5rem;
    }
    
    /* Liens */
    .login-links {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding-top: 1rem;
        border-top: 1px solid #E8E0D4;
        margin-top: 1.5rem;
    }
    
    .login-links a {
        color: var(--domi-gold);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .login-links a:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }
    
    .login-links a i {
        margin-right: 0.3rem;
    }
    
    /* Message inscription */
    .register-message {
        text-align: center;
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #E8E0D4;
    }
    
    .register-message a {
        color: var(--domi-gold);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .register-message a:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }
    
    .register-message a i {
        margin-right: 0.3rem;
    }
    
    /* Alert d'erreur globale */
    .login-alert {
        border: 2px solid #DC3545;
        border-radius: 10px;
        background: linear-gradient(135deg, #FDE8E8 0%, #F5D6D6 100%);
        color: var(--domi-black-dark);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }
    
    .login-alert i {
        color: #DC3545;
        margin-right: 0.5rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .login-card .card-body {
            padding: 1.5rem;
        }
        
        .login-card .card-header h1 {
            font-size: 1.5rem;
        }
        
        .login-links {
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .login-card .card-body {
            padding: 1.25rem;
        }
        
        .btn-login {
            font-size: 1rem;
            padding: 0.7rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="login-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-5">
                <!-- ============================================
                CARTE DE CONNEXION
                ============================================ -->
                <div class="card login-card">
                    <!-- Header avec logo -->
                    <div class="card-header">
                        <div class="text-center">
                            <img src="{{ asset('img/logo_domi.jpg') }}" alt="DOMI" class="login-logo">
                            <h1>
                                <i class="fas fa-sign-in-alt" style="-webkit-text-fill-color: var(--domi-gold);"></i>
                                Connexion
                            </h1>
                            <div class="subtitle">
                                <i class="fas fa-store"></i> Bienvenue sur MaBoutique
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Messages d'erreur -->
                        @if ($errors->any())
                            <div class="login-alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Erreur :</strong> Identifiants incorrects ou compte inexistant.
                            </div>
                        @endif

                        <!-- Formulaire -->
                        <form method="POST" action="{{ route('login.store') }}">
                            @csrf

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope label-icon"></i> Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: var(--domi-black-dark); border-color: var(--domi-gold-dark); color: var(--domi-gold-light);">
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
                                        autofocus
                                    >
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Mot de passe -->
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock label-icon"></i> Mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: var(--domi-black-dark); border-color: var(--domi-gold-dark); color: var(--domi-gold-light);">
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

                            <!-- Se souvenir de moi -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    <i class="fas fa-check-circle" style="color: var(--domi-gold-dark);"></i>
                                    Se souvenir de moi
                                </label>
                            </div>

                            <!-- Bouton de connexion -->
                            <button type="submit" class="btn btn-login w-100">
                                <i class="fas fa-sign-in-alt"></i> Se connecter
                            </button>
                        </form>

                        <!-- Liens -->
                        <div class="login-links">
                            <a href="{{ route('password.request') }}">
                                <i class="fas fa-key"></i> Mot de passe oublié ?
                            </a>
                            <a href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Créer un compte
                            </a>
                        </div>

                        <!-- Message inscription -->
                        <div class="register-message">
                            <i class="fas fa-info-circle"></i>
                            Pas de compte ? 
                            <a href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Inscris-toi
                            </a> 
                            ou contacte un administrateur.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection