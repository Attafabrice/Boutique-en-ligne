<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mr LE RESPONSABLE')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        /* ============================================
           PALETTE DE COULEURS DU LOGO DOMI
           ============================================ */
        :root {
            --domi-black-dark: #090A0D;      /* Noir profond */
            --domi-black: #17181C;           /* Noir charbon */
            --domi-gold-dark: #85663B;       /* Or antique foncé */
            --domi-gold: #A9854B;            /* Or classique */
            --domi-gold-light: #C8A66B;      /* Or champagne */
            --domi-gold-shine: #D8BF89;      /* Or clair / reflet métallique */
            --domi-bg-light: #F8F6F0;        /* Fond clair */
        }

        /* ============================================
           STYLES GÉNÉRAUX
           ============================================ */
        body {
            background: var(--domi-bg-light);
            color: var(--domi-black-dark);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ============================================
           NAVBAR - Noir profond + Or
           ============================================ */
        .navbar-custom {
            background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
            border-bottom: 2px solid var(--domi-gold);
            box-shadow: 0 4px 30px rgba(169, 133, 75, 0.2);
            padding: 0.75rem 0;
        }

        .navbar-custom .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-custom .logo-img {
            max-width: 45px;
            height: auto;
            display: block;
            border-radius: 8px;
            border: 2px solid var(--domi-gold);
            padding: 2px;
        }

        .navbar-custom .navbar-brand span {
            font-size: 1.4rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--domi-gold-shine) 0%, var(--domi-gold-light) 50%, var(--domi-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 40px rgba(169, 133, 75, 0.2);
        }

        .navbar-custom .navbar-toggler {
            border-color: var(--domi-gold);
        }

        .navbar-custom .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23D8BF89' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-custom .nav-link {
            color: var(--domi-gold-light) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-custom .nav-link:hover {
            color: var(--domi-gold-shine) !important;
            background: rgba(169, 133, 75, 0.1);
        }

        .navbar-custom .nav-link.active {
            color: var(--domi-gold-shine) !important;
        }

        .navbar-custom .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 2px;
            background: linear-gradient(90deg, var(--domi-gold), var(--domi-gold-shine));
            border-radius: 2px;
        }

        .navbar-custom .badge {
            background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-light) 100%) !important;
            color: var(--domi-black-dark) !important;
            font-weight: 700;
            padding: 0.35rem 0.65rem;
            border-radius: 50px;
        }

        .navbar-custom .dropdown-menu {
            background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
            border: 1px solid var(--domi-gold);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            padding: 0.5rem;
        }

        .navbar-custom .dropdown-menu .dropdown-item {
            color: var(--domi-gold-light) !important;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            transition: all 0.3s ease;
        }

        .navbar-custom .dropdown-menu .dropdown-item:hover {
            background: rgba(169, 133, 75, 0.15);
            color: var(--domi-gold-shine) !important;
        }

        .navbar-custom .dropdown-menu .dropdown-divider {
            border-color: var(--domi-gold-dark);
            opacity: 0.3;
        }

        .navbar-custom .dropdown-toggle {
            color: var(--domi-gold-light) !important;
        }

        .navbar-custom .dropdown-toggle::after {
            color: var(--domi-gold);
        }

        /* ============================================
           ALERTS
           ============================================ */
        .alert-success {
            background: linear-gradient(135deg, #F0F7EE 0%, #E8F0E6 100%);
            border: 2px solid var(--domi-gold);
            color: var(--domi-black-dark);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(169, 133, 75, 0.1);
        }

        .alert-danger {
            background: linear-gradient(135deg, #FDE8E8 0%, #F5D6D6 100%);
            border: 2px solid #CC0000;
            color: var(--domi-black-dark);
            border-radius: 12px;
        }

        .alert .btn-close {
            color: var(--domi-black-dark);
        }

        /* ============================================
           FOOTER - Noir charbon + Or
           ============================================ */
        .footer-content {
            display: grid;
            background: linear-gradient(135deg, var(--domi-black) 0%, var(--domi-black-dark) 100%);
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 20px;
            padding: 25px 30px;
            border-top: 2px solid var(--domi-gold-dark);
            margin-top: 2rem;
        }

        .footer-content .copyright {
            color: var(--domi-gold-dark);
            font-size: 0.95rem;
            font-weight: 400;
        }

        .footer-content .developer {
            color: var(--domi-gold-dark);
            font-size: 0.95rem;
        }

        .footer-content .developer a {
            color: var(--domi-gold-light);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .footer-content .developer a:hover {
            color: var(--domi-gold-shine);
            text-shadow: 0 0 20px rgba(216, 191, 137, 0.3);
            text-decoration: none;
        }

        /* ============================================
           WHATSAPP FLOTTANT
           ============================================ */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
        }

        .whatsapp-float img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            box-shadow: 0 4px 25px rgba(169, 133, 75, 0.4);
            transition: all 0.3s ease;
            border: 2px solid var(--domi-gold);
        }

        .whatsapp-float img:hover {
            box-shadow: 0 6px 35px rgba(169, 133, 75, 0.6);
            border-color: var(--domi-gold-shine);
        }

        /* ============================================
           BOUTONS PERSONNALISÉS
           ============================================ */
        .btn-gold {
            background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-light) 100%);
            color: var(--domi-black-dark);
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(169, 133, 75, 0.3);
        }

        .btn-gold:hover {
            background: linear-gradient(135deg, var(--domi-gold-light) 0%, var(--domi-gold-shine) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(169, 133, 75, 0.4);
            color: var(--domi-black-dark);
        }

        .btn-gold-outline {
            background: transparent;
            color: var(--domi-gold);
            border: 2px solid var(--domi-gold);
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-gold-outline:hover {
            background: linear-gradient(135deg, var(--domi-gold) 0%, var(--domi-gold-light) 100%);
            color: var(--domi-black-dark);
            border-color: var(--domi-gold-light);
            transform: translateY(-2px);
        }

        /* ============================================
           CARDS PERSONNALISÉES
           ============================================ */
        .card-premium {
            background: #FFFFFF;
            border: 1px solid var(--domi-gold-dark);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }

        .card-premium:hover {
            box-shadow: 0 8px 35px rgba(169, 133, 75, 0.12);
            border-color: var(--domi-gold);
        }

        .card-premium .card-header {
            background: linear-gradient(135deg, var(--domi-black-dark) 0%, var(--domi-black) 100%);
            color: var(--domi-gold-shine);
            border-bottom: 2px solid var(--domi-gold);
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 12px;
                padding: 20px;
            }

            .whatsapp-float {
                bottom: 20px;
                right: 20px;
            }

            .whatsapp-float img {
                width: 50px;
                height: 50px;
            }

            .navbar-custom .navbar-brand span {
                font-size: 1.1rem;
            }

            .navbar-custom .logo-img {
                max-width: 35px;
            }

            .navbar-custom .nav-link {
                padding: 0.6rem 1rem !important;
            }
        }

        @media (max-width: 576px) {
            .footer-content {
                font-size: 0.85rem;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- ============================================
    NAVBAR AVEC COULEURS DOMI
    ============================================ -->
    <nav class="navbar navbar-expand-lg navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">
                <img src="{{ asset('img/logo_domi.jpg') }}" alt="Mr LE RESPONSABLE" class="logo-img">
                <span>Mr LE RESPONSABLE</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Accueil</a>
                    </li> --}}
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Accueil</a>
                    </li>
                    @auth
                        @php
                            $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cart.index') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                                Panier
                                @if($cartCount > 0)
                                    <span class="badge">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}" href="{{ route('orders.index') }}">Mes commandes</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->role === 'admin')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            Espace admin
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('password.edit') }}">
                                        Changer le mot de passe
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Inscription</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- ============================================
    CONTENU PRINCIPAL
    ============================================ -->
    <div class="container mb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- ============================================
    WHATSAPP FLOTTANT
    ============================================ -->
    <a href="https://wa.me/2250787155077?text=Bonjour%20je%20souhaite%20obtenir%20plus%20d'informations" 
       class="whatsapp-float" 
       target="_blank" 
       aria-label="Contactez-nous sur WhatsApp">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" 
             alt="WhatsApp" 
             title="Contactez-nous sur WhatsApp">
    </a>

    <!-- ============================================
    FOOTER AVEC COULEURS DOMI
    ============================================ -->
    <footer class="footer-content">
        <div class="copyright">
            © 2026 MaBoutique. Tous droits réservés.
        </div>
        <div class="developer">
            Design & Develop by <a href="https://dezignextagency.vercel.app" target="_blank">DezignextAgency.vercel.app</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>