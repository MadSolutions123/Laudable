@extends('layouts.app', ['title' => 'Payroll Preview'])
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Payroll Preview</h2>
            <p class="text-muted mb-0">{{ \Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }} — Review all calculations before saving.</p>
        </div>
        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">Back to Payroll</a>
    </div>

    <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i>This is a preview only. No payroll has been saved yet.</div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Employees</div><div class="fs-4 fw-bold">{{ count($rows) }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Payroll period</div><div class="fs-4 fw-bold">{{ \Carbon\Carbon::create()->month($month)->format('M') }} {{ $year }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Grand total payable</div><div class="fs-4 fw-bold text-success">Rs. {{ number_format($grandTotal, 2) }}</div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Employee Salary Calculations</h5></div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light"><tr>
                    <th>Employee</th><th>Designation</th><th class="text-end">Basic</th>
                    <th class="text-center">Working</th><th class="text-center">Present</th><th class="text-center">Absent</th>
                    <th class="text-end">Absence deduction</th><th class="text-end">Advance deduction</th>
                    <th class="text-end">Allowance</th><th class="text-end">Bonus</th><th class="text-end">Other deduction</th><th class="text-end">Net salary</th>
                </tr></thead>
                <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row['employee']->employee_name }}</td><td>{{ $row['employee']->designation ?: '—' }}</td>
                        <td class="text-end">{{ number_format($row['basic_salary'],2) }}</td>
                        <td class="text-center">{{ $row['total_working_days'] }}</td><td class="text-center">{{ $row['present_days'] }}</td><td class="text-center">{{ $row['absent_days'] }}</td>
                        <td class="text-end">{{ number_format($row['absence_deduction'],2) }}</td><td class="text-end">{{ number_format($row['advance_deduction'],2) }}</td>
                        <td class="text-end">{{ number_format($row['allowances'],2) }}</td><td class="text-end">{{ number_format($row['bonus'],2) }}</td>
                        <td class="text-end">{{ number_format($row['other_deductions'],2) }}</td><td class="text-end fw-bold">Rs. {{ number_format($row['net_salary'],2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot class="table-light"><tr><th colspan="11" class="text-end">Grand Total</th><th class="text-end">Rs. {{ number_format($grandTotal,2) }}</th></tr></tfoot>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Cancel</a>
        <form method="POST" action="{{ route('payroll.generate') }}" onsubmit="return confirm('Confirm and save this payroll as Draft?')">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}"><input type="hidden" name="year" value="{{ $year }}">
            @foreach($adjustments['allowances'] as $id => $value)<input type="hidden" name="allowances[{{ $id }}]" value="{{ $value }}">@endforeach
            @foreach($adjustments['bonuses'] as $id => $value)<input type="hidden" name="bonuses[{{ $id }}]" value="{{ $value }}">@endforeach
            @foreach($adjustments['other_deductions'] as $id => $value)<input type="hidden" name="other_deductions[{{ $id }}]" value="{{ $value }}">@endforeach
            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Confirm and Generate Draft Payroll</button>
        </form>
    </div>
</div>
@endsection
