<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Orders | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<x-app-navigation>
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Purchase Orders</h2>
            <p class="text-muted">Laudable International</p>
        </div>

        <a href="{{ route('purchase-orders.create') }}"
           class="btn btn-dark">
            + Create Purchase Order
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order No.</th>
                            <th>PO No.</th>
                            <th>Vendor</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_no }}</td>
                                <td><strong>{{ $order->po_no }}</strong></td>
                                <td>{{ $order->vendor?->name ?? 'N/A' }}</td>
                                <td>{{ $order->order_date?->format('d M Y') }}</td>
                                <td>
                                    <span class="badge text-bg-secondary">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('purchase-orders.show', $order) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View PO
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No purchase orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>

</x-app-navigation>
</body>
</html>
