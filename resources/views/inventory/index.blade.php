
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table th {
            white-space: nowrap;
        }

        .stock-positive {
            color: #198754;
            font-weight: 700;
        }

        .stock-zero {
            color: #dc3545;
            font-weight: 700;
        }
    </style>
</head>

<body>
<x-app-navigation>
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Inventory Management</h2>
            <p class="text-muted mb-0">
                Laudable International — Available Stock
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('goods-receipts.index') }}"
               class="btn btn-outline-secondary">
                Goods Receiving
            </a>

            <a href="{{ route('purchase-orders.index') }}"
               class="btn btn-outline-secondary">
                Purchase Orders
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <form method="GET" action="{{ route('inventory.index') }}">
                <div class="row g-2">
                    <div class="col-md-9">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by category, item code or description"
                               value="{{ $search }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-dark flex-fill" type="submit">
                            Search
                        </button>

                        <a href="{{ route('inventory.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Item Code</th>
                            <th>Description</th>
                            <th>Stock Available</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($items as $item)

                            @php
                                $stock = (int) ($item->total_in ?? 0)
                                       - (int) ($item->total_out ?? 0);
                            @endphp

                            <tr>
                                <td>{{ $item->category }}</td>

                                <td>
                                    <a href="{{ route('inventory.history', $item) }}"
                                       class="fw-semibold text-decoration-none"
                                       title="View stock movement history">
                                        {{ $item->item_code }}
                                    </a>
                                </td>

                                <td>{{ $item->description }}</td>

                                <td class="{{ $stock > 0 ? 'stock-positive' : 'stock-zero' }}">
                                    {{ number_format($stock) }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No items found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
                <small class="text-muted">
                    Showing {{ $items->firstItem() ?? 0 }}
                    to {{ $items->lastItem() ?? 0 }}
                    of {{ $items->total() }} items
                </small>

                {{ $items->links() }}
            </div>

        </div>
    </div>

</div>
</x-app-navigation>
</body>
</html>
