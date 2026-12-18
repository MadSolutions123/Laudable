<x-app-navigation title="Salary Advances">

    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Salary Advance Management</h4>
                <p class="text-muted mb-0">
                    Manage employee salary advances and transactions.
                </p>
            </div>

            <a href="{{ route('salary-advances.create') }}"
               class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Add Salary Advance
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Validation / Error Messages --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Summary Card --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small mb-2">
                            Total Salary Advances
                        </div>

                        <h3 class="mb-0 fw-bold text-success">
                            Rs. {{ number_format((float)$totalAdvances, 2) }}
                        </h3>

                        <small class="text-muted">
                            All recorded advance transactions
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small mb-2">
                            Total Transactions
                        </div>

                        <h3 class="mb-0 fw-bold">
                            {{ $advances->count() }}
                        </h3>

                        <small class="text-muted">
                            Recorded salary advances
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Advance Records --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Salary Advance History</h6>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Advance Date</th>
                                <th>Amount</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($advances as $advance)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ $advance->employee->employee_name ?? 'Employee Deleted' }}
                                    </td>

                                    <td>
                                        {{ $advance->advance_date->format('d-m-Y') }}
                                    </td>

                                    <td class="fw-bold text-success">
                                        Rs. {{ number_format((float)$advance->amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $advance->remarks ?: '-' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="{{ route('salary-advances.edit', $advance->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>

                                            <form action="{{ route('salary-advances.destroy', $advance->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this salary advance?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="text-center text-muted py-5">

                                        <i class="bi bi-wallet2 fs-2 d-block mb-2"></i>

                                        No salary advance records found.

                                        <div class="mt-3">
                                            <a href="{{ route('salary-advances.create') }}"
                                               class="btn btn-success btn-sm">
                                                Add First Advance
                                            </a>
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

</x-app-navigation>
