
<x-app-navigation title="Attendance">

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Employee Attendance</h4>
                <p class="text-muted mb-0">Manage monthly employee attendance records.</p>
            </div>

            <a href="{{ route('attendances.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Add Attendance
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Total Working Days</th>
                                <th>Present Days</th>
                                <th>Absent Days</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $attendance->employee->employee_name }}</td>
                                    <td>{{ date('F', mktime(0, 0, 0, $attendance->month, 1)) }}</td>
                                    <td>{{ $attendance->year }}</td>
                                    <td>{{ $attendance->total_working_days }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            {{ $attendance->present_days }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $attendance->absent_days }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('attendances.edit', $attendance->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('attendances.destroy', $attendance->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this attendance record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        No attendance records found.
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
