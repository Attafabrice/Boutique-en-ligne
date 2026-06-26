<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MaBoutique')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        .navbar-brand {
    display: flex;           /* Active Flexbox */
    align-items: center;     /* Aligne verticalement */
    gap: 10px;               /* Espace entre le logo et le texte */
    text-decoration: none;   /* Enlève le soulignement */
    }

    .logo-img {
    max-width: 40px;         /* Ajustez selon la taille de votre logo */
    height: auto;
    display: block;
    }
    .navbar-brand span {
    font-size: 1.3rem;
    font-weight: 600;
    color: white;
    }

   .footer-content {
    display: grid;
    background-color: azure;
    grid-template-columns: 1fr auto;  /* 2 colonnes : flexible + auto */
    align-items: center;
    gap: 20px;
    padding: 20px;
}

/* Version responsive */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;     /* Une seule colonne sur mobile */
        text-align: center;
        gap: 10px;
    }
}
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">
                <img src="{{ asset('img/logo_domi.jpg') }}" alt="MaBoutique" class="logo-img"><span>MaBoutique</span>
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
                        <a class="nav-link" href="{{ route('products.index') }}">Accueil</a>
                    </li>
                    @auth
                        @php
                            $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                Panier
                                @if($cartCount > 0)
                                    <span class="badge bg-light text-primary">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">Mes commandes</a>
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
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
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
