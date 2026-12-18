<x-app-navigation title="Edit Attendance">

    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="mb-1">Edit Employee Attendance</h4>
            <p class="text-muted mb-0">
                Update the monthly attendance record for
                {{ $attendance->employee->employee_name }}.
            </p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('attendances.update', $attendance->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Employee --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Employee <span class="text-danger">*</span>
                            </label>

                            <select name="employee_id"
                                    class="form-select @error('employee_id') is-invalid @enderror"
                                    required>

                                <option value="">Select Employee</option>

                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('employee_id', $attendance->employee_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->employee_name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Month --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Month <span class="text-danger">*</span>
                            </label>

                            <select name="month"
                                    class="form-select @error('month') is-invalid @enderror"
                                    required>

                                @foreach(range(1, 12) as $month)
                                    <option value="{{ $month }}"
                                        {{ old('month', $attendance->month) == $month ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                                    </option>
                                @endforeach

                            </select>

                            @error('month')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Year --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Year <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="year"
                                   class="form-control @error('year') is-invalid @enderror"
                                   value="{{ old('year', $attendance->year) }}"
                                   min="2000"
                                   max="2100"
                                   required>

                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Total Working Days --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Total Working Days <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="total_working_days"
                                   id="total_working_days"
                                   class="form-control @error('total_working_days') is-invalid @enderror"
                                   value="{{ old('total_working_days', $attendance->total_working_days) }}"
                                   min="1"
                                   max="31"
                                   required>

                            @error('total_working_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Present Days --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Present Days <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="present_days"
                                   id="present_days"
                                   class="form-control @error('present_days') is-invalid @enderror"
                                   value="{{ old('present_days', $attendance->present_days) }}"
                                   min="0"
                                   required>

                            @error('present_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Absent Days --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                Calculated Absent Days
                            </label>

                            <input type="number"
                                   id="absent_days"
                                   class="form-control bg-light"
                                   value="{{ old('total_working_days', $attendance->total_working_days) - old('present_days', $attendance->present_days) }}"
                                   readonly>

                            <small class="text-muted">
                                Automatically calculated from working days and present days.
                            </small>
                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('attendances.index') }}"
                           class="btn btn-light border">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg"></i>
                            Update Attendance
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const totalInput = document.getElementById('total_working_days');
            const presentInput = document.getElementById('present_days');
            const absentInput = document.getElementById('absent_days');

            function calculateAbsentDays() {

                const total = parseInt(totalInput.value) || 0;
                const present = parseInt(presentInput.value) || 0;

                absentInput.value = Math.max(0, total - present);
            }

            totalInput.addEventListener('input', calculateAbsentDays);
            presentInput.addEventListener('input', calculateAbsentDays);

            calculateAbsentDays();

        });
    </script>

</x-app-navigation>
