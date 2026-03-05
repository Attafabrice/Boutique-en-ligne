@extends('admin.layout')

@section('title', 'Commandes')

@section('content')
    <h1 class="mb-4">Commandes</h1>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user?->name }}</td>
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
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Détail</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Aucune commande pour le moment.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection

