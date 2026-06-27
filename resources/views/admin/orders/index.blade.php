@extends('admin.layout')

@section('title', 'Commandes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Commandes</h1>
        <div>
            <span class="badge bg-warning me-2">En attente: {{ $orders->where('status', 'en_attente')->count() }}</span>
            <span class="badge bg-success me-2">Payées: {{ $orders->where('payment_status', 'payee')->count() }}</span>
            <span class="badge bg-danger">Annulées: {{ $orders->where('status', 'annulee')->count() }}</span>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('status') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="validee" {{ request('status') == 'validee' ? 'selected' : '' }}>Validée</option>
                        <option value="expediee" {{ request('status') == 'expediee' ? 'selected' : '' }}>Expédiée</option>
                        <option value="livree" {{ request('status') == 'livree' ? 'selected' : '' }}>Livrée</option>
                        <option value="annulee" {{ request('status') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Paiement</label>
                    <select name="payment_status" class="form-select">
                        <option value="">Tous</option>
                        <option value="en_attente" {{ request('payment_status') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="payee" {{ request('payment_status') == 'payee' ? 'selected' : '' }}>Payée</option>
                        <option value="echoue" {{ request('payment_status') == 'echoue' ? 'selected' : '' }}>Échoué</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rechercher</label>
                    <input type="text" name="search" class="form-control" placeholder="Client ou ID" value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Paiement</th>
                    <th>Méthode</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>
                            <span class="fw-bold">{{ $order->order_number ?? 'CMD-' . $order->id }}</span>
                        </td>
                        <td>{{ $order->user?->name ?? 'Client supprimé' }}</td>
                        <td>{{ number_format($order->total_amount, 2, ',', ' ') }} F CFA</td>
                        <td>
                            <span class="badge 
                                @if($order->status === 'en_attente') bg-warning
                                @elseif($order->status === 'validee') bg-primary
                                @elseif($order->status === 'expediee') bg-info
                                @elseif($order->status === 'livree') bg-success
                                @elseif($order->status === 'annulee') bg-danger
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge 
                                @if($order->payment_status === 'en_attente') bg-warning
                                @elseif($order->payment_status === 'payee') bg-success
                                @elseif($order->payment_status === 'echoue') bg-danger
                                @else bg-secondary
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'Non défini')) }}
                            </span>
                        </td>
                        <td>
                            @if($order->payment_method)
                                <span class="badge bg-secondary">
                                    {{ ucfirst($order->payment_method) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            {{-- Actions avec EMOJIS --}}
                            <div class="btn-group" role="group">
                                {{-- 👁️ Voir détails --}}
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="Voir les détails">
                                    👁️
                                </a>

                                {{-- ✅ Confirmer la commande --}}
                                @if($order->status === 'en_attente')
                                    <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-success" 
                                                onclick="return confirm('Confirmer cette commande ?')"
                                                title="Confirmer la commande">
                                            ✅
                                        </button>
                                    </form>
                                @endif

                                {{-- 🚚 Marquer comme expédiée --}}
                                @if($order->status === 'validee')
                                    <form method="POST" action="{{ route('admin.orders.ship', $order) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-info" 
                                                onclick="return confirm('Marquer comme expédiée ?')"
                                                title="Marquer comme expédiée">
                                            🚚
                                        </button>
                                    </form>
                                @endif

                                {{-- 🏠 Marquer comme livrée --}}
                                @if($order->status === 'expediee')
                                    <form method="POST" action="{{ route('admin.orders.deliver', $order) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-success" 
                                                onclick="return confirm('Marquer comme livrée ?')"
                                                title="Marquer comme livrée">
                                            🏠
                                        </button>
                                    </form>
                                @endif

                                {{-- 💰 Confirmer le paiement Wave --}}
                                @if($order->payment_status === 'en_attente' && $order->payment_method === 'wave')
                                    <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-success" 
                                                onclick="return confirm('Confirmer le paiement Wave ?')"
                                                title="Confirmer le paiement">
                                            💰
                                        </button>
                                    </form>
                                @endif

                                {{-- ❌ Annuler la commande --}}
                                @if(in_array($order->status, ['en_attente', 'validee', 'expediee']))
                                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Annuler cette commande ?')"
                                                title="Annuler la commande">
                                            ❌
                                        </button>
                                    </form>

                                    {{-- Plus d'actions --}}
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-secondary dropdown-toggle dropdown-toggle-split" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false"
                                            title="Plus d'actions">
                                        ⋮
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="livree">
                                                <button type="submit" class="dropdown-item">
                                                    🏠 Marquer livrée
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="expediee">
                                                <button type="submit" class="dropdown-item">
                                                    🚚 Marquer expédiée
                                                </button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    ❌ Annuler
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            📦 Aucune commande pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center">
        <div>
            <span class="text-muted">Total: {{ $orders->total() }} commandes</span>
        </div>
        {{ $orders->links() }}
    </div>
@endsection

@push('styles')
<style>
    /* Style pour les boutons avec emojis */
    .btn-group .btn {
        border-radius: 0;
    }
    .btn-group .btn:first-child {
        border-radius: 0.25rem 0 0 0.25rem;
    }
    .btn-group .btn:last-child {
        border-radius: 0 0.25rem 0.25rem 0;
    }
    
    /* Taille uniforme des boutons */
    .btn-sm {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        font-size: 1rem;
        line-height: 1;
    }
    
    /* Effet hover pour les boutons */
    .btn-outline-success:hover {
        background-color: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .btn-outline-info:hover {
        background-color: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }
    
    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    
    /* Espacement entre les boutons */
    .btn-group {
        gap: 0.15rem;
    }
</style>
@endpush