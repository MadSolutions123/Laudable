<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:30',
            'cnic' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'designation' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'monthly_basic_salary' => 'required|numeric|min:0',
        ]);

        $validated['status'] = 'Active';

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee added successfully.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:30',
            'cnic' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'designation' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'monthly_basic_salary' => 'required|numeric|min:0',
            'status' => 'required|in:Active,Inactive',
        ]);

        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}