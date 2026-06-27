@extends('layout')

@section('title', 'Mot de passe oublié')

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES À LA PAGE MOT DE PASSE OUBLIÉ
       ============================================ */
    
    .password-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }
    
    .password-card {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 50px rgba(9, 10, 13, 0.08);
        transition: all 0.3s ease;
    }
    
    .password-card:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 15px 60px rgba(169, 133, 75, 0.12);
    }
    
    .password-card .card-header {
        background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
        color: var(--domi-gold-shine);
        border-bottom: 3px solid var(--domi-gold);
        padding: 1.5rem;
        text-align: center;
    }
    
    .password-card .card-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--domi-gold-shine) 0%, var(--domi-gold-light) 50%, var(--domi-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .password-card .card-header .subtitle {
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 0.25rem;
        -webkit-text-fill-color: var(--domi-gold-dark);
    }
    
    .password-card .card-body {
        background: #FFFFFF;
        padding: 2rem;
    }
    
    /* Logo dans le header */
    .password-logo {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 3px solid var(--domi-gold);
        padding: 5px;
        margin-bottom: 0.5rem;
        background: var(--domi-black-dark);
    }
    
    /* Message d'information */
    .password-info {
        background: linear-gradient(135deg, #F8F6F0 0%, #F0EDE5 100%);
        border-left: 4px solid var(--domi-gold);
        border-radius: 8px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        color: var(--domi-black-dark);
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    .password-info i {
        color: var(--domi-gold);
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }
    
    /* Labels */
    .password-card .form-label {
        color: var(--domi-black-dark);
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .password-card .form-label .label-icon {
        color: var(--domi-gold);
        margin-right: 0.5rem;
    }
    
    /* Inputs */
    .password-card .form-control {
        border: 2px solid #E8E0D4;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #FCFCFA;
    }
    
    .password-card .form-control:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.15);
        background: #FFFFFF;
    }
    
    .password-card .form-control.is-invalid {
        border-color: #DC3545;
    }
    
    .password-card .form-control.is-invalid:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
    }
    
    .password-card .invalid-feedback {
        color: #DC3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    /* Input group avec icône */
    .password-card .input-group-text {
        background: var(--domi-black-dark);
        border-color: var(--domi-gold-dark);
        color: var(--domi-gold-light);
        border-radius: 10px 0 0 10px;
    }
    
    .password-card .input-group .form-control {
        border-radius: 0 10px 10px 0;
        border-left: none;
    }
    
    .password-card .input-group .form-control:focus {
        border-left: none;
    }
    
    /* Bouton d'envoi */
    .btn-send {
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
    
    .btn-send:hover {
        background: linear-gradient(135deg, var(--domi-gold-light) 0%, var(--domi-gold-shine) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(169, 133, 75, 0.35);
        color: var(--domi-black-dark);
    }
    
    .btn-send:active {
        transform: translateY(0);
    }
    
    .btn-send i {
        margin-right: 0.5rem;
    }
    
    /* Liens */
    .password-links {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding-top: 1rem;
        border-top: 1px solid #E8E0D4;
        margin-top: 1.5rem;
    }
    
    .password-links a {
        color: var(--domi-gold);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .password-links a:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }
    
    .password-links a i {
        margin-right: 0.3rem;
    }
    
    /* Alert de succès */
    .password-success {
        border: 2px solid var(--domi-gold);
        border-radius: 10px;
        background: linear-gradient(135deg, #F0F7EE 0%, #E8F0E6 100%);
        color: var(--domi-black-dark);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }
    
    .password-success i {
        color: var(--domi-gold);
        margin-right: 0.5rem;
    }
    
    /* Alert d'erreur */
    .password-error {
        border: 2px solid #DC3545;
        border-radius: 10px;
        background: linear-gradient(135deg, #FDE8E8 0%, #F5D6D6 100%);
        color: var(--domi-black-dark);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }
    
    .password-error i {
        color: #DC3545;
        margin-right: 0.5rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .password-card .card-body {
            padding: 1.5rem;
        }
        
        .password-card .card-header h1 {
            font-size: 1.5rem;
        }
        
        .password-links {
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .password-card .card-body {
            padding: 1.25rem;
        }
        
        .btn-send {
            font-size: 1rem;
            padding: 0.7rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="password-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-5">
                <!-- ============================================
                CARTE MOT DE PASSE OUBLIÉ
                ============================================ -->
                <div class="card password-card">
                    <!-- Header avec logo -->
                    <div class="card-header">
                        <div class="text-center">
                            <img src="{{ asset('img/logo_domi.jpg') }}" alt="DOMI" class="password-logo">
                            <h1>
                                <i class="fas fa-key" style="-webkit-text-fill-color: var(--domi-gold);"></i>
                                Mot de passe oublié
                            </h1>
                            <div class="subtitle">
                                <i class="fas fa-store"></i> Réinitialisation de votre mot de passe
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Message d'information -->
                        <div class="password-info">
                            <i class="fas fa-info-circle"></i>
                            Saisis ton email. Si un compte existe, on t'enverra un lien de réinitialisation.
                        </div>

                        <!-- Message de succès -->
                        @if (session('status'))
                            <div class="password-success">
                                <i class="fas fa-check-circle"></i>
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- Messages d'erreur -->
                        @if ($errors->any())
                            <div class="password-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Erreur :</strong> Veuillez corriger le champ ci-dessous.
                            </div>
                        @endif

                        <!-- Formulaire -->
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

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
                                        autofocus
                                    >
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Bouton d'envoi -->
                            <button type="submit" class="btn btn-send w-100">
                                <i class="fas fa-paper-plane"></i> Envoyer le lien
                            </button>
                        </form>

                        <!-- Liens -->
                        <div class="password-links">
                            <a href="{{ route('login') }}">
                                <i class="fas fa-arrow-left"></i> Retour connexion
                            </a>
                            <a href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Créer un compte
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection