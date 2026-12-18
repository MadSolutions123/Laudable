<x-app-navigation title="Shipments Management">

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-1">Shipments Register</h3>
                <p class="text-muted mb-0">
                    Manage packing lists, customs invoices, and export shipments.
                </p>
            </div>

            <a href="{{ route('shipments.create') }}"
               class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>
                Create Shipment
            </a>

        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($shipments->isEmpty())

            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">

                    <i class="bi bi-box-seam fs-1 text-muted"></i>

                    <h5 class="mt-3">No Shipments Found</h5>

                    <p class="text-muted">
                        Shipments will appear here once created.
                    </p>

                    <a href="{{ route('shipments.create') }}"
                       class="btn btn-success">
                        Create First Shipment
                    </a>

                </div>
            </div>

        @else

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        Shipment History
                    </h6>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Shipment No.</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($shipments as $shipment)

                                    <tr>

                                        <td class="fw-semibold">
                                            {{ $shipment->shipment_no }}
                                        </td>

                                        <td>
                                            @if($shipment->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($shipment->status === 'dispatched')
                                                <span class="badge bg-primary">Dispatched</span>
                                            @else
                                                <span class="badge bg-secondary text-uppercase">{{ $shipment->status }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $shipment->creator?->name ?? 'System' }}
                                        </td>

                                        <td>
                                            {{ $shipment->created_at->format('d M Y, h:i A') }}
                                        </td>

                                        <td class="text-center">

                                            <a href="{{ route('shipments.edit', $shipment->id) }}"
   class="btn btn-primary btn-sm">
    Open
</a>

<a href="{{ route('shipments.packing-list.print', $shipment->id) }}"
   class="btn btn-success btn-sm"
   target="_blank">
    <i class="bi bi-printer"></i> Print Packing List
</a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        @endif

    </div>

</x-app-navigation>
