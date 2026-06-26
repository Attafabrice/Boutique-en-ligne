<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Tableau de bord')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-green: #2c5f2d;
            --dark-green: #1a3b1a;
            --light-green: #97bc62;
            --beige: #f5f0e6;
            --text-dark: #333333;
            --text-gray: #666666;
            --border-light: #e0e0e0;
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: var(--beige);
        }
        
        .admin-wrap {
            display: flex;
            min-height: 100vh;
            position: relative;
        }
        
        aside {
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px;
            height: 100vh;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .admin-main {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            padding-bottom: 80px; /* Espace pour le footer */
            min-height: 100vh;
        }
        
        .admin-sidebar {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .admin-link {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 15px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            gap: 12px;
        }
        
        .admin-link.active {
            background-color: #f0f7f0;
            color: var(--primary-green);
            border-left-color: var(--primary-green);
            font-weight: 500;
        }
        
        .admin-link:hover {
            background-color: #f8f9fa;
            color: var(--primary-green);
            border-left-color: var(--light-green);
        }
        
        .admin-brand {
            padding: 20px 0;
            text-align: center;
        }
        
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            margin-bottom: 10px;
            border-bottom: 2px solid rgba(44, 95, 45, 0.2);
        }
        
        .logo-container img {
            max-width: 40px;         /* Ajustez selon la taille de votre logo */
            height: auto;
            display: block;
        }
        
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 15px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .admin-title {
            margin: 0;
            font-size: 24px;
            color: var(--text-dark);
        }
        
        .admin-search {
            width: 300px;
        }
        
        /* Cards métriques */
        .metric-card {
            border: none;
            border-radius: 15px;
            color: white;
            overflow: hidden;
            position: relative;
            min-height: 160px;
        }
        
        .spark {
            position: absolute;
            top: 0;
            right: 0;
            width: 60%;
            height: 100%;
            opacity: 0.2;
            pointer-events: none;
        }
        
        .card-body {
            position: relative;
            z-index: 1;
        }
        
        .badge-soft {
            background: rgba(255,255,255,0.2);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
        }
        
        .metric-value {
            font-size: 32px;
            font-weight: bold;
            margin-top: 5px;
        }
        
        /* Panels */
        .panel {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        /* Footer */
        .footer-content {
            position: fixed;
            bottom: 0;
            right: 0;
            left: 250px;
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
            z-index: 999;
        }
        
        .developer a {
            color: var(--primary-green);
            text-decoration: none;
        }
        
        .developer a:hover {
            text-decoration: underline;
        }
        
        /* Table */
        .table thead th {
            background-color: #f8f9fa;
            color: var(--text-gray);
            font-weight: 600;
            border-bottom: 2px solid var(--border-light);
        }
        
        @media (max-width: 768px) {
            aside {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .footer-content {
                left: 0;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .admin-topbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .admin-search {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrap">
        <aside>
            <div class="admin-sidebar">
                <div class="admin-brand">
                    <div class="logo-container">
                        <img src="{{ asset('img/logo_domi.jpg') }}" alt="MR LE RESPONSABLE">
                    </div>
                    {{-- <strong style="color: var(--primary-green);">3D ENTREPRISE</strong> --}}
                </div>

                <nav class="admin-nav flex-grow-1">
                    <a class="admin-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                        <span class="icon">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M0 0h4v4H0zM6 0h4v4H6zM12 0h4v4h-4zM0 6h4v4H0zM6 6h10v10H6zM0 12h4v4H0z"/>
                            </svg>
                        </span>
                        <span>Dashboard</span>
                    </a>

                    <a class="admin-link @if(request()->routeIs('admin.orders.*')) active @endif" href="{{ route('admin.orders.index') }}">
                        <span class="icon">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2 1a1 1 0 0 0-1 1v11.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5V2a1 1 0 0 0-1-1zM2 2h12v2H2zm0 3h12v8.5a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5z"/>
                            </svg>
                        </span>
                        <span>Commandes</span>
                    </a>

                    <a class="admin-link @if(request()->routeIs('admin.users.*')) active @endif" href="{{ route('admin.users.index') }}">
                        <span class="icon">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m4 8a4 4 0 0 0-8 0z"/>
                            </svg>
                        </span>
                        <span>Utilisateurs</span>
                    </a>

                    <a class="admin-link @if(request()->routeIs('admin.products.*')) active @endif" href="{{ route('admin.products.index') }}">
                        <span class="icon">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8.186 1.113a1.5 1.5 0 0 0-1.372 0L2.5 3.224a1.5 1.5 0 0 0-.814 1.34v6.872a1.5 1.5 0 0 0 .814 1.34l4.314 2.111a1.5 1.5 0 0 0 1.372 0l4.314-2.11a1.5 1.5 0 0 0 .814-1.34V4.564a1.5 1.5 0 0 0-.814-1.34zM8 2.3 12.5 4.5 8 6.7 3.5 4.5z"/>
                                <path d="M3.2 5.5 7.5 7.6v6.7L3.2 12.2zM12.8 5.5v6.7L8.5 14.3V7.6z"/>
                            </svg>
                        </span>
                        <span>Produits</span>
                    </a>

                    <a class="admin-link @if(request()->routeIs('admin.categories.*')) active @endif" href="{{ route('admin.categories.index') }}">
                        <span class="icon">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
                                <path d="M5 3h6v1H5zm0 2h6v1H5zm0 2h6v1H5z"/>
                            </svg>
                        </span>
                        <span>Catégories</span>
                    </a>
                        <br><br>
                     <li class="nav-item mt-auto" style="width:80%; margin-left:20px;list-style-type:none">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">Déconnexion</button>
                        </form>
                    </li>
                </nav>
            </div>
        </aside>

        <main class="admin-main">
            <div class="admin-topbar">
                <h1 class="admin-title">@yield('title', 'Dashboard')</h1>
                <input class="admin-search form-control" type="search" placeholder="Rechercher..." aria-label="Search">
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    
    <footer class="footer-content">
        <div class="copyright">
            © 2026 MaBoutique. Tous droits réservés.
        </div>
        <div class="developer">
            Design & Develop by <a href="https://dezignextagency.vercel.app" target="_blank">DezignextAgency</a>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>