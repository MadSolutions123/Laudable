@extends('layouts.app', ['title' => 'Payroll Management'])
@section('content')
<div class="container-fluid px-0">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('info'))<div class="alert alert-info">{{ session('info') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div><h2 class="h4 fw-bold mb-1">Payroll Management</h2><p class="text-muted mb-0">Generate monthly payroll for all active employees.</p></div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold"><i class="bi bi-calendar2-plus me-2 text-success"></i>Generate New Payroll</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('payroll.preview') }}">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label fw-semibold">Payroll Month</label>
                        <select name="month" class="form-select" required><option value="">Select month</option>
                        @foreach(range(1,12) as $m)<option value="{{ $m }}" @selected((int)old('month', now()->month) === $m)>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label fw-semibold">Payroll Year</label><input type="number" name="year" class="form-control" min="2000" max="2100" value="{{ old('year', now()->year) }}" required></div>
                    <div class="col-md-4 d-flex align-items-end"><small class="text-muted"><i class="bi bi-info-circle me-1"></i>Attendance must exist for every active employee.</small></div>
                </div>
                <h6 class="fw-semibold mb-2">Employee adjustments <small class="text-muted fw-normal">— optional amounts in PKR</small></h6>
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered align-middle">
                        <thead class="table-light"><tr><th>Employee</th><th>Designation</th><th class="text-end">Basic salary</th><th style="min-width:120px">Allowance</th><th style="min-width:120px">Bonus</th><th style="min-width:140px">Other deduction</th></tr></thead>
                        <tbody>
                        @forelse($employees as $employee)
                            <tr>
                                <td class="fw-semibold">{{ $employee->employee_name }}</td><td>{{ $employee->designation ?: '—' }}</td>
                                <td class="text-end">{{ number_format((float)$employee->monthly_basic_salary,2) }}</td>
                                <td><input type="number" step="0.01" min="0" name="allowances[{{ $employee->id }}]" class="form-control form-control-sm" value="{{ old('allowances.'.$employee->id,0) }}"></td>
                                <td><input type="number" step="0.01" min="0" name="bonuses[{{ $employee->id }}]" class="form-control form-control-sm" value="{{ old('bonuses.'.$employee->id,0) }}"></td>
                                <td><input type="number" step="0.01" min="0" name="other_deductions[{{ $employee->id }}]" class="form-control form-control-sm" value="{{ old('other_deductions.'.$employee->id,0) }}"></td>
                            </tr>
                        @empty<tr><td colspan="6" class="text-center text-muted py-4">No active employees found.</td></tr>@endforelse
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-success" @disabled($employees->isEmpty()) onclick="return confirm('Generate payroll for all active employees? Please verify the period and adjustments.')"><i class="bi bi-calculator me-1"></i>Preview Payroll</button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Previous Payrolls</h5></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Payroll period</th><th class="text-center">Employees</th><th class="text-end">Total net salary</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                @forelse($payrolls as $payroll)
                    <tr><td class="fw-semibold">{{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }} {{ $payroll->year }}</td><td class="text-center">{{ $payroll->total_employees }}</td><td class="text-end fw-semibold">Rs. {{ number_format((float)$payroll->total_net_salary,2) }}</td><td><span class="badge {{ $payroll->status === 'Finalized' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $payroll->status }}</span></td><td class="text-end"><a href="{{ route('payroll.show',$payroll) }}" class="btn btn-sm btn-outline-success">View</a></td></tr>
                @empty<tr><td colspan="5" class="text-center text-muted py-4">No payrolls generated yet.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
