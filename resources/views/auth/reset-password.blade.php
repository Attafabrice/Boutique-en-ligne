@extends('layout')

@section('title', 'Réinitialiser le mot de passe')

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES À LA PAGE RÉINITIALISATION
       ============================================ */
    
    .reset-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }
    
    .reset-card {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 50px rgba(9, 10, 13, 0.08);
        transition: all 0.3s ease;
    }
    
    .reset-card:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 15px 60px rgba(169, 133, 75, 0.12);
    }
    
    .reset-card .card-header {
        background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
        color: var(--domi-gold-shine);
        border-bottom: 3px solid var(--domi-gold);
        padding: 1.5rem;
        text-align: center;
    }
    
    .reset-card .card-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--domi-gold-shine) 0%, var(--domi-gold-light) 50%, var(--domi-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .reset-card .card-header .subtitle {
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 0.25rem;
        -webkit-text-fill-color: var(--domi-gold-dark);
    }
    
    .reset-card .card-body {
        background: #FFFFFF;
        padding: 2rem;
    }
    
    /* Logo dans le header */
    .reset-logo {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 3px solid var(--domi-gold);
        padding: 5px;
        margin-bottom: 0.5rem;
        background: var(--domi-black-dark);
    }
    
    /* Message d'information */
    .reset-info {
        background: linear-gradient(135deg, #F8F6F0 0%, #F0EDE5 100%);
        border-left: 4px solid var(--domi-gold);
        border-radius: 8px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        color: var(--domi-black-dark);
        font-size: 0.95rem;
        line-height: 1.6;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .reset-info i {
        color: var(--domi-gold);
        font-size: 1.2rem;
        margin-top: 0.1rem;
    }
    
    .reset-info .info-text {
        flex: 1;
    }
    
    /* Labels */
    .reset-card .form-label {
        color: var(--domi-black-dark);
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .reset-card .form-label .label-icon {
        color: var(--domi-gold);
        margin-right: 0.5rem;
    }
    
    /* Inputs */
    .reset-card .form-control {
        border: 2px solid #E8E0D4;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #FCFCFA;
    }
    
    .reset-card .form-control:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.15);
        background: #FFFFFF;
    }
    
    .reset-card .form-control.is-invalid {
        border-color: #DC3545;
    }
    
    .reset-card .form-control.is-invalid:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
    }
    
    .reset-card .invalid-feedback {
        color: #DC3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    /* Input group avec icônes */
    .reset-card .input-group-text {
        background: var(--domi-black-dark);
        border-color: var(--domi-gold-dark);
        color: var(--domi-gold-light);
        border-radius: 10px 0 0 10px;
        min-width: 42px;
        justify-content: center;
    }
    
    .reset-card .input-group .form-control {
        border-radius: 0 10px 10px 0;
        border-left: none;
    }
    
    .reset-card .input-group .form-control:focus {
        border-left: none;
    }
    
    /* Bouton de mise à jour */
    .btn-reset {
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
    
    .btn-reset:hover {
        background: linear-gradient(135deg, var(--domi-gold-light) 0%, var(--domi-gold-shine) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(169, 133, 75, 0.35);
        color: var(--domi-black-dark);
    }
    
    .btn-reset:active {
        transform: translateY(0);
    }
    
    .btn-reset i {
        margin-right: 0.5rem;
    }
    
    /* Lien retour */
    .back-link {
        display: inline-block;
        color: var(--domi-gold);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
        padding-top: 1rem;
        border-top: 1px solid #E8E0D4;
        margin-top: 1.5rem;
        width: 100%;
        text-align: center;
    }
    
    .back-link:hover {
        color: var(--domi-gold-shine);
        text-decoration: underline;
    }
    
    .back-link i {
        margin-right: 0.3rem;
    }
    
    /* Alert d'erreur globale */
    .reset-alert {
        border: 2px solid #DC3545;
        border-radius: 10px;
        background: linear-gradient(135deg, #FDE8E8 0%, #F5D6D6 100%);
        color: var(--domi-black-dark);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }
    
    .reset-alert i {
        color: #DC3545;
        margin-right: 0.5rem;
    }
    
    /* Critères de mot de passe */
    .password-requirements {
        margin-top: 0.5rem;
        padding: 0.75rem 1rem;
        background: #F8F6F0;
        border-radius: 8px;
        border: 1px solid #E8E0D4;
    }
    
    .password-requirements .requirement {
        color: var(--domi-gold-dark);
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.15rem 0;
    }
    
    .password-requirements .requirement i {
        font-size: 0.7rem;
        color: var(--domi-gold);
    }
    
    .password-requirements .requirement.valid {
        color: #2D7D46;
    }
    
    .password-requirements .requirement.valid i {
        color: #2D7D46;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .reset-card .card-body {
            padding: 1.5rem;
        }
        
        .reset-card .card-header h1 {
            font-size: 1.5rem;
        }
        
        .reset-info {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
    }
    
    @media (max-width: 576px) {
        .reset-card .card-body {
            padding: 1.25rem;
        }
        
        .btn-reset {
            font-size: 1rem;
            padding: 0.7rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="reset-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-5">
                <!-- ============================================
                CARTE RÉINITIALISATION
                ============================================ -->
                <div class="card reset-card">
                    <!-- Header avec logo -->
                    <div class="card-header">
                        <div class="text-center">
                            <img src="{{ asset('img/logo_domi.jpg') }}" alt="DOMI" class="reset-logo">
                            <h1>
                                <i class="fas fa-sync-alt" style="-webkit-text-fill-color: var(--domi-gold);"></i>
                                Réinitialiser
                            </h1>
                            <div class="subtitle">
                                <i class="fas fa-store"></i> Créez un nouveau mot de passe
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Message d'information -->
                        <div class="reset-info">
                            <i class="fas fa-info-circle"></i>
                            <span class="info-text">
                                Saisissez votre email et créez un nouveau mot de passe sécurisé pour votre compte.
                            </span>
                        </div>

                        <!-- Messages d'erreur -->
                        @if ($errors->any())
                            <div class="reset-alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Erreur :</strong> Veuillez corriger les champs ci-dessous.
                            </div>
                        @endif

                        <!-- Formulaire -->
                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf

                            <input type="hidden" name="token" value="{{ $token }}">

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
                                        value="{{ old('email', $email) }}"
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

                            <!-- Nouveau mot de passe -->
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-key label-icon"></i> Nouveau mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Nouveau mot de passe"
                                        required
                                    >
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Confirmation -->
                            <div class="mb-3">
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
                                        placeholder="Confirmer le mot de passe"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Critères de mot de passe -->
                            <div class="password-requirements">
                                <small style="color: var(--domi-black-dark); font-weight: 600; display: block; margin-bottom: 0.25rem;">
                                    <i class="fas fa-shield-alt" style="color: var(--domi-gold);"></i> Le mot de passe doit contenir :
                                </small>
                                <div class="requirement">
                                    <i class="fas fa-circle"></i> Au moins 8 caractères
                                </div>
                                <div class="requirement">
                                    <i class="fas fa-circle"></i> Une majuscule et une minuscule
                                </div>
                                <div class="requirement">
                                    <i class="fas fa-circle"></i> Au moins un chiffre
                                </div>
                                <div class="requirement">
                                    <i class="fas fa-circle"></i> Un caractère spécial (!@#$%^&*)
                                </div>
                            </div>

                            <!-- Bouton de mise à jour -->
                            <button type="submit" class="btn btn-reset w-100 mt-3">
                                <i class="fas fa-save"></i> Mettre à jour le mot de passe
                            </button>
                        </form>

                        <!-- Lien retour -->
                        <a href="{{ route('login') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i> Retour connexion
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection