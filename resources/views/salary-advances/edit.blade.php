<x-app-navigation title="Edit Salary Advance">

    <div class="container-fluid py-4">
        <div class="mb-4">
            <h4 class="mb-1">Edit Salary Advance</h4>
            <p class="text-muted mb-0">Update the advance details and its assigned payroll deduction period.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('salary-advances.update', $salaryAdvance->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                                <option value="">Select Employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected(old('employee_id', $salaryAdvance->employee_id) == $employee->id)>{{ $employee->employee_name }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Advance Amount (PKR) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $salaryAdvance->amount) }}" min="0.01" step="0.01" required>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Advance Date <span class="text-danger">*</span></label>
                            <input type="date" name="advance_date" class="form-control @error('advance_date') is-invalid @enderror" value="{{ old('advance_date', $salaryAdvance->advance_date->format('Y-m-d')) }}" required>
                            @error('advance_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Deduct in Payroll Month <span class="text-danger">*</span></label>
                            <select name="deduction_month" class="form-select @error('deduction_month') is-invalid @enderror" required>
                                <option value="">Select deduction month</option>
                                @foreach(range(1, 12) as $month)
                                    <option value="{{ $month }}" @selected((string)old('deduction_month', $salaryAdvance->deduction_month) === (string)$month)>{{ \Carbon\Carbon::create()->month($month)->format('F') }}</option>
                                @endforeach
                            </select>
                            @error('deduction_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Deduction Year <span class="text-danger">*</span></label>
                            <input type="number" name="deduction_year" class="form-control @error('deduction_year') is-invalid @enderror" min="2000" max="2100" value="{{ old('deduction_year', $salaryAdvance->deduction_year) }}" required>
                            @error('deduction_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label">Remarks / Description</label>
                            <textarea name="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" maxlength="2000" placeholder="Optional notes about this advance">{{ old('remarks', $salaryAdvance->remarks) }}</textarea>
                            @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        The full amount is deducted once in the selected payroll month/year. Advances linked to a payroll that has already been generated cannot be changed or deleted.
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('salary-advances.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Update Salary Advance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-navigation>
