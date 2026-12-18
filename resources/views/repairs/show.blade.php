<x-app-navigation title="Repair Details">

    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-1">
                    <i class="bi bi-tools me-2"></i>
                    Repair Details
                </h3>

                <p class="text-muted mb-0">
                    Dispatch and supplier return information.
                </p>
            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('repairs.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </a>

                <button onclick="window.print()"
                        class="btn btn-outline-success">
                    <i class="bi bi-printer me-1"></i>
                    Print
                </button>

            </div>

        </div>


        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- Repair Information --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Dispatch Information</h6>
            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-3">
                        <small class="text-muted">Repair Number</small>
                        <h5 class="fw-bold text-success">
                            {{ $repair->repair_no }}
                        </h5>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Original Supplier</small>
                        <h6 class="fw-semibold">
                            {{ $repair->vendor_name }}
                        </h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Factory Name</small>
                        <h6>
                            {{ $repair->factory_name ?: '-' }}
                        </h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Dispatch Date</small>
                        <h6>
                            {{ \Carbon\Carbon::parse($repair->dispatch_date)->format('d M Y') }}
                        </h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Supplier Phone</small>
                        <h6>{{ $repair->vendor_phone ?: '-' }}</h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Status</small>

                        @if($repair->status === 'Completed')
                            <span class="badge bg-success fs-6">Completed</span>
                        @elseif($repair->status === 'Partial')
                            <span class="badge bg-warning text-dark fs-6">Partial</span>
                        @else
                            <span class="badge bg-secondary fs-6">Pending</span>
                        @endif

                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Remarks</small>
                        <p class="mb-0">
                            {{ $repair->remarks ?: 'No remarks provided.' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>


        {{-- Repair Items --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    Items Sent to Supplier
                </h6>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Item Code</th>
                                <th>Description</th>
                                <th>Original GRN</th>
                                <th>Sent Qty</th>
                                <th>Repaired</th>
                                <th>Replaced</th>
                                <th>Rejected</th>
                                <th>Pending</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($items as $item)

                                @php
                                    $pendingQty = (int) $item->sent_qty - (int) $item->total_returned;
                                @endphp

                                <tr>

                                    <td class="fw-semibold">
                                        {{ $item->item_code }}
                                    </td>

                                    <td>
                                        {{ $item->item_description }}
                                    </td>

                                    <td>
                                        {{ $item->grn_no }}
                                    </td>

                                    <td class="fw-bold">
                                        {{ $item->sent_qty }}
                                        {{ $item->unit }}
                                    </td>

                                    <td class="text-success">
                                        {{ $item->repaired_qty }}
                                    </td>

                                    <td class="text-primary">
                                        {{ $item->replaced_qty }}
                                    </td>

                                    <td class="text-danger">
                                        {{ $item->rejected_qty }}
                                    </td>

                                    <td>

                                        @if($pendingQty > 0)
                                            <span class="badge bg-warning text-dark">
                                                {{ $pendingQty }}
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                0
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if($pendingQty > 0)

                                            <a href="{{ route('repairs.receive', $item->repair_item_id) }}"
                                               class="btn btn-sm btn-success">

                                                <i class="bi bi-box-arrow-in-down me-1"></i>
                                                Receive

                                            </a>

                                        @else

                                            <span class="text-success small fw-semibold">
                                                Processed
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        No repair items found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- Return History --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Supplier Return History
                </h6>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Return Date</th>
                                <th>Repair Item ID</th>
                                <th>Repaired Qty</th>
                                <th>Replacement Qty</th>
                                <th>Rejected Qty</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($returns as $return)

                                <tr>

                                    <td>
                                        {{ \Carbon\Carbon::parse($return->return_date)->format('d M Y') }}
                                    </td>

                                    <td>
                                        #{{ $return->repair_item_id }}
                                    </td>

                                    <td class="text-success fw-semibold">
                                        {{ $return->repaired_qty }}
                                    </td>

                                    <td class="text-primary fw-semibold">
                                        {{ $return->replaced_qty }}
                                    </td>

                                    <td class="text-danger fw-semibold">
                                        {{ $return->rejected_qty }}
                                    </td>

                                    <td>
                                        {{ $return->remarks ?: '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No supplier returns recorded yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <style>
        @media print {

            .app-sidebar,
            .app-topbar,
            .btn {
                display: none !important;
            }

            .app-page-shell {
                margin-left: 0 !important;
            }

            .container-fluid {
                padding: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                margin-bottom: 15px !important;
            }

        }
    </style>

</x-app-navigation>
