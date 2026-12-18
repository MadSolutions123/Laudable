<x-app-navigation title="Add Employee">

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Add New Employee</h4>
        <p class="text-muted mb-0">Enter employee information below.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('employees.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employee Name <span class="text-danger">*</span></label>
                        <input type="text" name="employee_name"
                               class="form-control @error('employee_name') is-invalid @enderror"
                               value="{{ old('employee_name') }}">
                        @error('employee_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone_number"
                               class="form-control @error('phone_number') is-invalid @enderror"
                               value="{{ old('phone_number') }}">
                        @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">CNIC</label>
                        <input type="text" name="cnic" class="form-control"
                               placeholder="XXXXX-XXXXXXX-X" value="{{ old('cnic') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Designation</label>
                        <input type="text" name="designation" class="form-control"
                               value="{{ old('designation') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Joining Date</label>
                        <input type="date" name="joining_date" class="form-control"
                               value="{{ old('joining_date') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Monthly Basic Salary <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="monthly_basic_salary"
                               class="form-control @error('monthly_basic_salary') is-invalid @enderror"
                               value="{{ old('monthly_basic_salary') }}">
                        @error('monthly_basic_salary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" rows="3" class="form-control">{{ old('address') }}</textarea>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-lg"></i> Save Employee
                    </button>

                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</x-app-navigation>