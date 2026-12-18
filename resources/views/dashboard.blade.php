<x-app-navigation title="Dashboard Overview">

    <style>
        :root {
            --brand: #0d4a23;
            --brand-dark: #083419;
            --background: #f4f6f8;
            --sidebar-width: 255px;
        }

        body {
            background: var(--background);
            font-family: Arial, sans-serif;
            color: #243047;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--brand-dark);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 25px 15px;
        }

        .brand {
            padding: 8px 12px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 22px;
        }

        .brand h5 {
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .brand small {
            color: #b7d1c1;
        }

        .sidebar-label {
            color: #93b7a0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 12px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 9px;
            color: #d6e6dc;
            text-decoration: none;
            margin-bottom: 5px;
            transition: .2s;
            font-size: 14px;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: rgba(255,255,255,.14);
            color: white;
        }

        .nav-link-custom i {
            font-size: 18px;
            width: 22px;
        }

        .main-content {
            margin-left: 0;
            padding: 0;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }

        .page-title {
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e8ecf0;
            border-radius: 14px;
            padding: 23px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,.025);
        }

        .stat-card .stat-label {
            font-size: 13px;
            color: #728094;
            margin-bottom: 12px;
        }

        .stat-card .stat-value {
            font-size: 30px;
            font-weight: 800;
            color: #1d2939;
            line-height: 1.1;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #e9f4ed;
            color: var(--brand);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .panel {
            background: white;
            border: 1px solid #e8ecf0;
            border-radius: 14px;
            padding: 24px;
            height: 100%;
        }

        .panel-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .btn-brand {
            background: var(--brand);
            color: white;
            border-color: var(--brand);
        }

        .btn-brand:hover {
            background: var(--brand-dark);
            color: white;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: #f7f9fa;
            border: 1px solid #e8ecf0;
            border-radius: 10px;
            color: #243047;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: var(--brand);
            color: var(--brand);
            background: #eef7f1;
        }

        .quick-link i {
            font-size: 20px;
            color: var(--brand);
        }

        .table {
            font-size: 13px;
        }

        .table th {
            color: #667085;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-row {
            margin-bottom: 17px;
        }

        .status-row .progress {
            height: 8px;
            background: #eef0f3;
        }

        .status-row .progress-bar {
            border-radius: 10px;
        }

        .mobile-header {
            display: none;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
                padding: 12px;
            }

            .sidebar .brand {
                padding-bottom: 10px;
                margin-bottom: 10px;
            }

            .sidebar-label {
                display: none;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav-link-custom {
                margin-bottom: 0;
                padding: 9px 12px;
            }

            .main-content {
                margin-left: 0;
                padding: 0;
            }
        }

        @media (max-width: 575px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-card .stat-value {
                font-size: 25px;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>

<main class="main-content">


    <div class="d-flex justify-content-end flex-wrap gap-2 mb-4">
<div class="d-flex flex-wrap gap-2">
            <a href="{{ route('purchase-orders.create') }}"
               class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i> New PO
            </a>

            <a href="{{ route('goods-receipts.create') }}"
               class="btn btn-outline-success">
                <i class="bi bi-truck me-1"></i> Receive Goods
            </a>
        </div>
    </div>

    <!-- SUMMARY CARDS -->

    <div class="row g-3 mb-4">

        @php
            $cards = [
                ['Vendors', $vendorCount, 'bi-people'],
                ['Registered Items', $itemCount, 'bi-box-seam'],
                ['Purchase Orders', $poCount, 'bi-receipt'],
                ['Goods Receipts', $grnCount, 'bi-truck'],
                ['Available Stock (PCS)', $totalStock, 'bi-boxes'],
                ['Open Purchase Orders', $openPOs, 'bi-clock-history'],
            ];
        @endphp

        @foreach($cards as $card)
            <div class="col-6 col-xl-4">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">
                                {{ $card[0] }}
                            </div>
                            <div class="stat-value">
                                {{ number_format($card[1]) }}
                            </div>
                        </div>

                        <div class="stat-icon">
                            <i class="bi {{ $card[2] }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    <!-- QUICK ACCESS -->

    <div class="panel mb-4">
        <h5 class="panel-title">Quick Actions</h5>

        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('vendors.create') }}" class="quick-link">
                    <i class="bi bi-person-plus"></i>
                    Add Vendor
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('items.create') }}" class="quick-link">
                    <i class="bi bi-plus-square"></i>
                    Add Item
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('purchase-orders.create') }}" class="quick-link">
                    <i class="bi bi-file-earmark-plus"></i>
                    Create Purchase Order
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('goods-receipts.create') }}" class="quick-link">
                    <i class="bi bi-clipboard-check"></i>
                    Create Goods Receipt
                </a>
            </div>
        </div>
    </div>

    <!-- PURCHASE ORDER STATUS AND RECEIVING -->

    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="panel">

                <h5 class="panel-title">Purchase Order Status</h5>

                @php
                    $statuses = [
                        ['Open', $openPOs, 'bg-primary'],
                        ['Partial', $partialPOs, 'bg-warning'],
                        ['Completed', $completedPOs, 'bg-success'],
                        ['Cancelled', $cancelledPOs, 'bg-danger'],
                    ];
                @endphp

                @foreach($statuses as $status)
                    <div class="status-row">

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $status[0] }}</span>
                            <strong>{{ $status[1] }}</strong>
                        </div>

                        <div class="progress">
                            <div class="progress-bar {{ $status[2] }}"
                                 role="progressbar"
                                 style="width: {{ $poCount > 0 ? ($status[1] / $poCount) * 100 : 0 }}%">
                            </div>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>

        <div class="col-lg-6">
            <div class="panel">

                <h5 class="panel-title">Goods Receiving Summary</h5>

                <div class="row text-center g-3">

                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Received</div>
                            <h3 class="fw-bold mt-2">
                                {{ number_format($receivingTotals->received ?? 0) }}
                            </h3>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Accepted</div>
                            <h3 class="fw-bold text-success mt-2">
                                {{ number_format($receivingTotals->accepted ?? 0) }}
                            </h3>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Faulty</div>
                            <h3 class="fw-bold text-danger mt-2">
                                {{ number_format($receivingTotals->faulty ?? 0) }}
                            </h3>
                        </div>
                    </div>

                </div>

                <p class="text-muted small mt-4 mb-0">
                    Quantities are calculated from saved Goods Receiving Notes.
                    Faulty pieces are excluded from available stock.
                </p>

            </div>
        </div>

    </div>

    <!-- RECENT PURCHASE ORDERS -->

    <div class="panel mb-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="panel-title mb-0">Recent Purchase Orders</h5>

            <a href="{{ route('purchase-orders.index') }}"
               class="btn btn-sm btn-outline-secondary">
                View All
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order No.</th>
                        <th>PO No.</th>
                        <th>Vendor</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentPOs as $po)
                        <tr>
                            <td>{{ $po->order_no }}</td>
                            <td class="fw-semibold">{{ $po->po_no }}</td>
                            <td>{{ $po->vendor?->name ?? '-' }}</td>
                            <td>{{ $po->order_date?->format('d M Y') }}</td>
                            <td>
                                @php
                                    $badgeClass = match($po->status) {
                                        'Completed' => 'bg-success',
                                        'Partial' => 'bg-warning text-dark',
                                        'Cancelled' => 'bg-danger',
                                        default => 'bg-primary',
                                    };
                                @endphp

                                <span class="badge {{ $badgeClass }}">
                                    {{ $po->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('purchase-orders.show', $po) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No purchase orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <!-- RECENT GRNS AND LOW STOCK -->

    <div class="row g-4">

        <div class="col-xl-7">
            <div class="panel">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="panel-title mb-0">Recent Goods Receipts</h5>

                    <a href="{{ route('goods-receipts.index') }}"
                       class="btn btn-sm btn-outline-secondary">
                        View All
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>GRN No.</th>
                                <th>PO No.</th>
                                <th>Accepted</th>
                                <th>Faulty</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentGRNs as $grn)
                                <tr>
                                    <td class="fw-semibold">{{ $grn->grn_no }}</td>
                                    <td>{{ $grn->purchaseOrder?->po_no }}</td>
                                    <td class="text-success fw-bold">
                                        {{ $grn->items->sum('accepted_qty') }}
                                    </td>
                                    <td class="text-danger fw-bold">
                                        {{ $grn->items->sum('faulty_qty') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('goods-receipts.show', $grn) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No goods receipts yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="col-xl-5">
            <div class="panel">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="panel-title mb-0">Low Stock Overview</h5>

                    <a href="{{ route('inventory.index') }}"
                       class="btn btn-sm btn-outline-secondary">
                        Inventory
                    </a>
                </div>

                <p class="small text-muted">
                    Products with 10 or fewer pieces available.
                </p>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Item Code</th>
                                <th>Stock</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($lowStockItems as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('inventory.history', $item->id) }}"
                                           class="text-decoration-none fw-semibold">
                                            {{ $item->item_code }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ number_format($item->stock_available) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">
                                        No low-stock products found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <div class="text-center text-muted small mt-4">
        Laudable International Management System
        &copy; {{ date('Y') }}
    </div>


</main>

</x-app-navigation>
