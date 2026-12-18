<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\SalaryAdvance;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SalaryAdvanceController extends Controller
{
    public function index()
    {
        $advances = SalaryAdvance::with('employee')
            ->latest('advance_date')
            ->latest('id')
            ->get();

        $totalAdvances = SalaryAdvance::sum('amount');

        return view('salary-advances.index', compact('advances', 'totalAdvances'));
    }

    public function create()
    {
        $employees = Employee::orderBy('employee_name')->get();

        return view('salary-advances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'advance_date' => ['required', 'date'],
            'deduction_month' => ['required', 'integer', 'between:1,12'],
            'deduction_year' => ['required', 'integer', 'between:2000,2100'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->ensurePayrollDoesNotExist(
            (int) $validated['deduction_month'],
            (int) $validated['deduction_year']
        );

        SalaryAdvance::create($validated);

        return redirect()
            ->route('salary-advances.index')
            ->with('success', 'Salary advance recorded and assigned to its deduction payroll month.');
    }

    public function show(SalaryAdvance $salaryAdvance)
    {
        return redirect()->route('salary-advances.edit', $salaryAdvance);
    }

    public function edit(SalaryAdvance $salaryAdvance)
    {
        $employees = Employee::orderBy('employee_name')->get();

        return view('salary-advances.edit', compact('salaryAdvance', 'employees'));
    }

    public function update(Request $request, SalaryAdvance $salaryAdvance)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'advance_date' => ['required', 'date'],
            'deduction_month' => ['required', 'integer', 'between:1,12'],
            'deduction_year' => ['required', 'integer', 'between:2000,2100'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        // A generated payroll is a snapshot. Do not alter an advance that would
        // change a payroll already generated for either its old or new period.
        if ($salaryAdvance->deduction_month && $salaryAdvance->deduction_year) {
            $this->ensurePayrollDoesNotExist(
                (int) $salaryAdvance->deduction_month,
                (int) $salaryAdvance->deduction_year
            );
        }

        $this->ensurePayrollDoesNotExist(
            (int) $validated['deduction_month'],
            (int) $validated['deduction_year']
        );

        $salaryAdvance->update($validated);

        return redirect()
            ->route('salary-advances.index')
            ->with('success', 'Salary advance updated successfully.');
    }

    public function destroy(SalaryAdvance $salaryAdvance)
    {
        if ($salaryAdvance->deduction_month && $salaryAdvance->deduction_year) {
            $this->ensurePayrollDoesNotExist(
                (int) $salaryAdvance->deduction_month,
                (int) $salaryAdvance->deduction_year
            );
        }

        $salaryAdvance->delete();

        return redirect()
            ->route('salary-advances.index')
            ->with('success', 'Salary advance deleted successfully.');
    }

    private function ensurePayrollDoesNotExist(int $month, int $year): void
    {
        $exists = Payroll::where('month', $month)
            ->where('year', $year)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'deduction_month' => 'A payroll has already been generated for the selected deduction month. The advance cannot be added, changed, or deleted for that period.',
            ]);
        }
    }
}
