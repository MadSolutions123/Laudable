@extends('layouts.app', ['title' => 'Payroll Details'])
@section('content')
<div class="container-fluid px-0">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('info'))<div class="alert alert-info">{{ session('info') }}</div>@endif
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div><h2 class="h4 fw-bold mb-1">{{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }} {{ $payroll->year }} Payroll</h2><p class="text-muted mb-0">Employee-wise salary calculations and deductions.</p></div>
        <div class="d-flex gap-2"><a href="{{ route('payroll.print',$payroll) }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Salary Register</a><a href="{{ route('payroll.index') }}" class="btn btn-outline-success">Back to Payroll</a></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Employees</div><div class="fs-4 fw-bold">{{ $payroll->total_employees }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total net salary</div><div class="fs-4 fw-bold text-success">Rs. {{ number_format((float)$payroll->total_net_salary,2) }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Status</div><div class="fs-4 fw-bold">{{ $payroll->status }}</div></div></div></div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Salary Breakdown</h5></div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light"><tr><th>Employee</th><th>Designation</th><th class="text-end">Basic salary</th><th class="text-center">Working days</th><th class="text-center">Absent</th><th class="text-end">Absence deduction</th><th class="text-end">Advance deduction</th><th class="text-end">Allowance</th><th class="text-end">Bonus</th><th class="text-end">Other deduction</th><th class="text-end">Net salary</th></tr></thead>
                <tbody>
                @foreach($payroll->items as $item)
                    <tr><td class="fw-semibold">{{ $item->employee->employee_name }}</td><td>{{ $item->employee->designation ?: '—' }}</td><td class="text-end">{{ number_format((float)$item->basic_salary,2) }}</td><td class="text-center">{{ $item->total_working_days }} <small class="text-muted">({{ $item->present_days }} present)</small></td><td class="text-center">{{ $item->absent_days }}</td><td class="text-end">{{ number_format((float)$item->absence_deduction,2) }}</td><td class="text-end">{{ number_format((float)$item->advance_deduction,2) }}</td><td class="text-end">{{ number_format((float)$item->allowances,2) }}</td><td class="text-end">{{ number_format((float)$item->bonus,2) }}</td><td class="text-end">{{ number_format((float)$item->other_deductions,2) }}</td><td class="text-end fw-bold">Rs. {{ number_format((float)$item->net_salary,2) }}</td></tr>
                @endforeach
                </tbody>
                <tfoot class="table-light"><tr><th colspan="10" class="text-end">Grand total</th><th class="text-end">Rs. {{ number_format((float)$payroll->total_net_salary,2) }}</th></tr></tfoot>
            </table>
        </div>
        @if($payroll->status !== 'Finalized')
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2"><small class="text-muted">Finalizing locks this payroll. Review all figures first.</small><form method="POST" action="{{ route('payroll.finalize',$payroll) }}" onsubmit="return confirm('Finalize and lock this payroll?')">@csrf<button type="submit" class="btn btn-success"><i class="bi bi-lock me-1"></i>Finalize Payroll</button></form></div>
        @else
            <div class="card-footer bg-light text-success"><i class="bi bi-lock-fill me-1"></i>This payroll is finalized and locked.</div>
        @endif
    </div>
</div>
@endsection
