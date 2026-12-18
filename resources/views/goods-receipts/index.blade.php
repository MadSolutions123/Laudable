
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Goods Receipts | Laudable International</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<x-app-navigation>
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Goods Receiving</h2>
            <p class="text-muted mb-0">Laudable International — GRN Management</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('purchase-orders.index') }}"
               class="btn btn-outline-secondary">
                Purchase Orders
            </a>

            <a href="{{ route('goods-receipts.create') }}"
               class="btn btn-success">
                + Create GRN
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>GRN No.</th>
                            <th>PO No.</th>
                            <th>Vendor</th>
                            <th>Receipt Date</th>
                            <th>Received</th>
                            <th>Accepted</th>
                            <th>Faulty</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($receipts as $receipt)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $receipt->grn_no }}
                                </td>

                                <td>
                                    {{ $receipt->purchaseOrder?->po_no ?? '-' }}
                                </td>

                                <td>
                                    {{ $receipt->purchaseOrder?->vendor?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $receipt->receipt_date->format('d M Y') }}
                                </td>

                                <td>{{ $receipt->items->sum('received_qty') }}</td>

                                <td>{{ $receipt->items->sum('accepted_qty') }}</td>

                                <td>{{ $receipt->items->sum('faulty_qty') }}</td>

                                <td>
                                    <a href="{{ route('goods-receipts.show', $receipt) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View GRN
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No goods receipts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $receipts->links() }}
            </div>

        </div>
    </div>

</div>

</x-app-navigation>
</body>
</html>
