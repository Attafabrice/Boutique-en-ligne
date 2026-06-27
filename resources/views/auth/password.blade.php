@extends('layout')

@section('title', 'Changer le mot de passe')

@push('styles')
<style>
    /* ============================================
       STYLES SPÉCIFIQUES À LA PAGE CHANGER LE MOT DE PASSE
       ============================================ */
    
    .password-change-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }
    
    .password-change-card {
        border: 2px solid var(--domi-gold-dark);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 50px rgba(9, 10, 13, 0.08);
        transition: all 0.3s ease;
    }
    
    .password-change-card:hover {
        border-color: var(--domi-gold);
        box-shadow: 0 15px 60px rgba(169, 133, 75, 0.12);
    }
    
    .password-change-card .card-header {
        background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
        color: var(--domi-gold-shine);
        border-bottom: 3px solid var(--domi-gold);
        padding: 1.5rem;
        text-align: center;
    }
    
    .password-change-card .card-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--domi-gold-shine) 0%, var(--domi-gold-light) 50%, var(--domi-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .password-change-card .card-header .subtitle {
        color: var(--domi-gold-dark);
        font-size: 0.9rem;
        margin-top: 0.25rem;
        -webkit-text-fill-color: var(--domi-gold-dark);
    }
    
    .password-change-card .card-body {
        background: #FFFFFF;
        padding: 2rem;
    }
    
    /* Logo dans le header */
    .password-change-logo {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 3px solid var(--domi-gold);
        padding: 5px;
        margin-bottom: 0.5rem;
        background: var(--domi-black-dark);
    }
    
    /* Labels */
    .password-change-card .form-label {
        color: var(--domi-black-dark);
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .password-change-card .form-label .label-icon {
        color: var(--domi-gold);
        margin-right: 0.5rem;
    }
    
    /* Inputs */
    .password-change-card .form-control {
        border: 2px solid #E8E0D4;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #FCFCFA;
    }
    
    .password-change-card .form-control:focus {
        border-color: var(--domi-gold);
        box-shadow: 0 0 0 0.25rem rgba(169, 133, 75, 0.15);
        background: #FFFFFF;
    }
    
    .password-change-card .form-control.is-invalid {
        border-color: #DC3545;
    }
    
    .password-change-card .form-control.is-invalid:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
    }
    
    .password-change-card .invalid-feedback {
        color: #DC3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    /* Input group avec icônes */
    .password-change-card .input-group-text {
        background: var(--domi-black-dark);
        border-color: var(--domi-gold-dark);
        color: var(--domi-gold-light);
        border-radius: 10px 0 0 10px;
        min-width: 42px;
        justify-content: center;
    }
    
    .password-change-card .input-group .form-control {
        border-radius: 0 10px 10px 0;
        border-left: none;
    }
    
    .password-change-card .input-group .form-control:focus {
        border-left: none;
    }
    
    /* Bouton de mise à jour */
    .btn-update {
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
        margin-top: 1rem;
    }
    
    .btn-update:hover {
        background: linear-gradient(135deg, var(--domi-gold-light) 0%, var(--domi-gold-shine) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(169, 133, 75, 0.35);
        color: var(--domi-black-dark);
    }
    
    .btn-update:active {
        transform: translateY(0);
    }
    
    .btn-update i {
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
    
    /* Message d'information sur la sécurité */
    .security-info {
        background: linear-gradient(135deg, #F8F6F0 0%, #F0EDE5 100%);
        border-left: 4px solid var(--domi-gold);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        margin-bottom: 1.5rem;
        color: var(--domi-black-dark);
        font-size: 0.9rem;
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .security-info i {
        color: var(--domi-gold);
        font-size: 1.1rem;
        margin-top: 0.1rem;
    }
    
    .security-info .info-text {
        line-height: 1.5;
    }
    
    /* Alert d'erreur globale */
    .password-change-alert {
        border: 2px solid #DC3545;
        border-radius: 10px;
        background: linear-gradient(135deg, #FDE8E8 0%, #F5D6D6 100%);
        color: var(--domi-black-dark);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }
    
    .password-change-alert i {
        color: #DC3545;
        margin-right: 0.5rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .password-change-card .card-body {
            padding: 1.5rem;
        }
        
        .password-change-card .card-header h1 {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .password-change-card .card-body {
            padding: 1.25rem;
        }
        
        .btn-update {
            font-size: 1rem;
            padding: 0.7rem;
        }
        
        .password-change-card .row.g-3 {
            --bs-gutter-y: 0.5rem;
        }
        
        .security-info {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
    <div class="password-change-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-7 col-lg-6">
                <!-- ============================================
                CARTE CHANGER LE MOT DE PASSE
                ============================================ -->
                <div class="card password-change-card">
                    <!-- Header avec logo -->
                    <div class="card-header">
                        <div class="text-center">
                            <img src="{{ asset('img/logo_domi.jpg') }}" alt="DOMI" class="password-change-logo">
                            <h1>
                                <i class="fas fa-shield-alt" style="-webkit-text-fill-color: var(--domi-gold);"></i>
                                Changer le mot de passe
                            </h1>
                            <div class="subtitle">
                                <i class="fas fa-store"></i> Sécurisez votre compte DOMI
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Message de sécurité -->
                        <div class="security-info">
                            <i class="fas fa-lock"></i>
                            <span class="info-text">
                                <strong>Conseil de sécurité :</strong> Utilisez un mot de passe d'au moins 8 caractères avec des majuscules, minuscules, chiffres et caractères spéciaux.
                            </span>
                        </div>

                        <!-- Messages d'erreur -->
                        @if ($errors->any())
                            <div class="password-change-alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Erreur :</strong> Veuillez corriger les champs ci-dessous.
                            </div>
                        @endif

                        <!-- Formulaire -->
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <!-- Mot de passe actuel -->
                            <div class="mb-3">
                                <label for="current_password" class="form-label">
                                    <i class="fas fa-key label-icon"></i> Mot de passe actuel
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input
                                        id="current_password"
                                        name="current_password"
                                        type="password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        placeholder="Votre mot de passe actuel"
                                        required
                                    >
                                </div>
                                @error('current_password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Nouveau mot de passe -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-key label-icon"></i> Nouveau mot de passe
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-plus-circle"></i>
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
                                            placeholder="Confirmer le mot de passe"
                                            required
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Bouton de mise à jour -->
                            <button type="submit" class="btn btn-update w-100">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                        </form>

                        <!-- Lien retour -->
                        <a href="{{ route('products.index') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i> Retour au catalogue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection