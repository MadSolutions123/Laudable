<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'Active')
            ->orderBy('employee_name')
            ->get();

        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
            'total_working_days' => 'required|integer|min:1|max:31',
            'present_days' => 'required|integer|min:0',
        ]);

        if ($validated['present_days'] > $validated['total_working_days']) {
            throw ValidationException::withMessages([
                'present_days' => 'Present days cannot exceed total working days.',
            ]);
        }

        $validated['absent_days'] =
            $validated['total_working_days'] - $validated['present_days'];

        Attendance::create($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance saved successfully.');
    }

    public function edit(Attendance $attendance)
    {
        $employees = Employee::where('status', 'Active')
            ->orderBy('employee_name')
            ->get();

        return view('attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
            'total_working_days' => 'required|integer|min:1|max:31',
            'present_days' => 'required|integer|min:0',
        ]);

        if ($validated['present_days'] > $validated['total_working_days']) {
            throw ValidationException::withMessages([
                'present_days' => 'Present days cannot exceed total working days.',
            ]);
        }

        $validated['absent_days'] =
            $validated['total_working_days'] - $validated['present_days'];

        $attendance->update($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}