@extends('admin.layout')

@section('title', 'Tableau de bord')

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card metric-card" style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 45%, #60a5fa 100%);">
                <svg class="spark" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,150 C80,110 140,170 220,120 C300,70 340,120 420,80 C500,40 560,85 600,60" fill="none" stroke="white" stroke-width="8" />
                </svg>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge-soft">Cette semaine</span>
                        </div>
                        <span class="badge-soft">Commandes</span>
                    </div>
                    <div class="mt-3 text-white-50 small">Commandes</div>
                    <div class="metric-value">{{ number_format($totalOrders, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card metric-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fb923c 55%, #fde68a 100%);">
                <svg class="spark" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,120 C90,150 160,90 240,120 C320,150 360,60 450,110 C530,150 560,90 600,120" fill="none" stroke="white" stroke-width="8" />
                </svg>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge-soft">cette semaine</span>
                        <span class="badge-soft">Utilisateurs</span>
                    </div>
                    <div class="mt-3 text-white-50 small">Utilisateurs</div>
                    <div class="metric-value">{{ number_format($totalUsers, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card metric-card" style="background: linear-gradient(135deg, #ec4899 0%, #f43f5e 55%, #fda4af 100%);">
                <svg class="spark" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,140 C80,120 140,160 210,120 C290,70 340,150 420,100 C520,40 560,130 600,90" fill="none" stroke="white" stroke-width="8" />
                </svg>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge-soft">Cette semaine</span>
                        <span class="badge-soft">Produits</span>
                    </div>
                    <div class="mt-3 text-white-50 small">Produits</div>
                    <div class="metric-value">{{ number_format($totalProducts, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card metric-card" style="background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 55%, #c4b5fd 100%);">
                <svg class="spark" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C90,70 160,150 240,100 C320,60 360,120 440,90 C520,60 560,120 600,80" fill="none" stroke="white" stroke-width="8" />
                </svg>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge-soft">Cette semaine</span>
                        <span class="badge-soft">Commandes en attente</span>
                    </div>
                    <div class="mt-3 text-white-50 small">Commandes en attente</div>
                    <div class="metric-value">{{ number_format($pendingOrders, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
    </div>

   <div class="row g-4 mt-1">
        <div class="col-12"> <!-- Changé de col-xl-8 à col-12 pour prendre toute la largeur -->
            <div class="panel p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="fw-semibold">Produits les plus vendus</div>
                    <a class="btn btn-primary" href="{{ route('admin.products.index') }}">Voir tout</a>
                </div>
                
                <!-- Version 1: Tableau standard avec défilement horizontal si nécessaire -->
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th style="width: 40%">Produit</th>
                                <th class="text-end">Prix</th>
                                <th class="text-end">Quantité</th>
                                <th class="text-end">Stock</th>
                                <th class="text-end">Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $p)
                            <tr>
                                <td class="fw-semibold">{{ $p->name }}</td>
                                <td class="text-end">{{ number_format($p->price, 2, ',', ' ') }} F CFA</td>
                                <td class="text-end">{{ number_format((int) $p->sold_qty, 0, ',', ' ') }}</td>
                                <td class="text-end">{{ number_format((int) $p->stock, 0, ',', ' ') }}</td>
                                <td class="text-end">{{ number_format((float) $p->revenue, 2, ',', ' ') }} F CFA</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Aucune vente pour le moment.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

