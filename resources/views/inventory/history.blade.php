
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stock History | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<x-app-navigation>
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Stock Movement History</h2>
            <p class="text-muted mb-0">
                {{ $item->item_code }} — {{ $item->description }}
            </p>
        </div>

        <a href="{{ route('inventory.index') }}"
           class="btn btn-outline-secondary">
            Back to Inventory
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="mb-4">
                <p class="mb-1">
                    <strong>Category:</strong> {{ $item->category }}
                </p>

                <p class="mb-0">
                    <strong>Item Code:</strong> {{ $item->item_code }}
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Movement</th>
                            <th>Quantity</th>
                            <th>Reference</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movements as $movement)
                            <tr>
                                <td>
                                    {{ $movement->movement_date->format('d M Y') }}
                                </td>

                                <td>
                                    @if(in_array($movement->movement_type, ['IN', 'RETURN_IN']))
                                        <span class="badge bg-success">
                                            {{ $movement->movement_type }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            {{ $movement->movement_type }}
                                        </span>
                                    @endif
                                </td>

                                <td>{{ number_format($movement->quantity) }}</td>

                                <td>
                                    {{ $movement->reference_type }}
                                    #{{ $movement->reference_id }}
                                </td>

                                <td>{{ $movement->remarks ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No stock movements recorded.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $movements->links() }}

        </div>
    </div>

</div>
</x-app-navigation>
</body>
</html>
