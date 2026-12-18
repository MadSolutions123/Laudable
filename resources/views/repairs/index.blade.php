<x-app-navigation title="مرمت / Repair Management">

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-1">مرمت / Repair Register</h3>
                <p class="text-muted mb-0">
                    Manage faulty items sent to original suppliers for repair or replacement.
                </p>
            </div>

            <a href="{{ route('repairs.create') }}"
               class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>
                Send Items for Repair
            </a>

        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($repairs->isEmpty())

            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">

                    <i class="bi bi-tools fs-1 text-muted"></i>

                    <h5 class="mt-3">No Repair Records Found</h5>

                    <p class="text-muted">
                        Repair dispatches will appear here once faulty items are sent to suppliers.
                    </p>

                    <a href="{{ route('repairs.create') }}"
                       class="btn btn-success">
                        Create First Repair
                    </a>

                </div>
            </div>

        @else

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        Repair Dispatch History
                    </h6>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Repair No.</th>
                                    <th>Supplier</th>
                                    <th>Dispatch Date</th>
                                    <th>Items</th>
                                    <th>Quantity Sent</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($repairs as $repair)

                                    @php
                                        $itemCount = DB::table('repair_items')
                                            ->where('repair_id', $repair->id)
                                            ->count();

                                        $totalSent = DB::table('repair_items')
                                            ->where('repair_id', $repair->id)
                                            ->sum('sent_qty');
                                    @endphp

                                    <tr>

                                        <td class="fw-semibold">
                                            {{ $repair->repair_no }}
                                        </td>

                                        <td>
                                            {{ $repair->vendor_name }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($repair->dispatch_date)->format('d M Y') }}
                                        </td>

                                        <td>{{ $itemCount }}</td>

                                        <td class="fw-semibold">
                                            {{ $totalSent }}
                                        </td>

                                        <td>

                                            @if($repair->status === 'Completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($repair->status === 'Partial')
                                                <span class="badge bg-warning text-dark">Partial</span>
                                            @else
                                                <span class="badge bg-secondary">Pending</span>
                                            @endif

                                        </td>

                                        <td class="text-center">

                                            <a href="{{ route('repairs.show', $repair->id) }}"
                                               class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-eye"></i>
                                                View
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
