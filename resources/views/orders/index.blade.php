@extends('layout')

@section('title', 'Mes commandes')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="mb-0">Mes commandes</h1>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Retour au catalogue</a>
    </div>

    @if ($orders->count() === 0)
        <div class="alert alert-info">
            Vous n’avez pas encore passé de commande.
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th class="text-end">Total</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end">{{ number_format($order->total_amount, 2, ',', ' ') }} F CFA</td>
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
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">Détail</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $orders->links() }}
            </div>
        </div>
    @endif
@endsection

