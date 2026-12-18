<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\SalaryAdvance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::orderByDesc('year')->orderByDesc('month')->get();
        $employees = Employee::where('status', 'Active')->orderBy('employee_name')->get();

        return view('payroll.index', compact('payrolls', 'employees'));
    }

    public function preview(Request $request)
    {
        $validated = $this->validatePayrollInput($request);
        $month = (int) $validated['month'];
        $year = (int) $validated['year'];

        $this->ensurePeriodAvailable($month, $year);
        $calculation = $this->calculatePayroll($validated);

        return view('payroll.preview', [
            'month' => $month,
            'year' => $year,
            'rows' => $calculation['rows'],
            'grandTotal' => $calculation['grandTotal'],
            'adjustments' => [
                'allowances' => $validated['allowances'] ?? [],
                'bonuses' => $validated['bonuses'] ?? [],
                'other_deductions' => $validated['other_deductions'] ?? [],
            ],
        ]);
    }

    public function generate(Request $request)
    {
        $validated = $this->validatePayrollInput($request);
        $month = (int) $validated['month'];
        $year = (int) $validated['year'];

        $this->ensurePeriodAvailable($month, $year);
        $calculation = $this->calculatePayroll($validated);

        $payroll = DB::transaction(function () use ($month, $year, $calculation) {
            if (Payroll::where('month', $month)->where('year', $year)->lockForUpdate()->exists()) {
                throw ValidationException::withMessages([
                    'month' => 'Payroll already exists for this month and year.',
                ]);
            }

            $payroll = Payroll::create([
                'month' => $month,
                'year' => $year,
                'total_employees' => count($calculation['rows']),
                'total_net_salary' => $calculation['grandTotal'],
                'status' => 'Draft',
            ]);

            foreach ($calculation['rows'] as $row) {
                $payroll->items()->create([
                    'employee_id' => $row['employee']->id,
                    'basic_salary' => $row['basic_salary'],
                    'total_working_days' => $row['total_working_days'],
                    'present_days' => $row['present_days'],
                    'absent_days' => $row['absent_days'],
                    'absence_deduction' => $row['absence_deduction'],
                    'advance_deduction' => $row['advance_deduction'],
                    'allowances' => $row['allowances'],
                    'bonus' => $row['bonus'],
                    'other_deductions' => $row['other_deductions'],
                    'net_salary' => $row['net_salary'],
                ]);
            }

            return $payroll;
        });

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Monthly payroll generated successfully as a Draft.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('items.employee');
        return view('payroll.show', compact('payroll'));
    }

    public function finalize(Payroll $payroll)
    {
        if ($payroll->status === 'Finalized') {
            return back()->with('info', 'This payroll is already finalized.');
        }

        $payroll->update(['status' => 'Finalized']);
        return back()->with('success', 'Payroll finalized successfully. It is now locked.');
    }

    public function print(Payroll $payroll)
    {
        $payroll->load('items.employee');
        return view('payroll.print', compact('payroll'));
    }

    private function validatePayrollInput(Request $request): array
    {
        return $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'allowances' => ['nullable', 'array'],
            'allowances.*' => ['nullable', 'numeric', 'min:0'],
            'bonuses' => ['nullable', 'array'],
            'bonuses.*' => ['nullable', 'numeric', 'min:0'],
            'other_deductions' => ['nullable', 'array'],
            'other_deductions.*' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function ensurePeriodAvailable(int $month, int $year): void
    {
        if (Payroll::where('month', $month)->where('year', $year)->exists()) {
            throw ValidationException::withMessages([
                'month' => 'Payroll already exists for this month and year. Open the existing payroll instead.',
            ]);
        }
    }

    private function calculatePayroll(array $validated): array
    {
        $month = (int) $validated['month'];
        $year = (int) $validated['year'];
        $employees = Employee::where('status', 'Active')->orderBy('employee_name')->get();

        if ($employees->isEmpty()) {
            throw ValidationException::withMessages(['month' => 'There are no active employees to include in payroll.']);
        }

        $ids = $employees->pluck('id');
        $attendanceRecords = Attendance::whereIn('employee_id', $ids)
            ->where('month', $month)->where('year', $year)->get()->keyBy('employee_id');

        $missing = $employees->filter(fn ($employee) => !$attendanceRecords->has($employee->id));
        if ($missing->isNotEmpty()) {
            throw ValidationException::withMessages([
                'month' => 'Attendance is missing for: '.$missing->pluck('employee_name')->implode(', '),
            ]);
        }

        foreach ($employees as $employee) {
            $a = $attendanceRecords->get($employee->id);
            $working = (int) $a->total_working_days;
            $present = (int) $a->present_days;
            $absent = (int) $a->absent_days;

            if ($working < 1 || $present < 0 || $absent < 0 || $present + $absent !== $working) {
                throw ValidationException::withMessages([
                    'month' => "Attendance figures are invalid for {$employee->employee_name}.",
                ]);
            }
        }

        $advanceTotals = SalaryAdvance::where('deduction_month', $month)
            ->where('deduction_year', $year)
            ->whereIn('employee_id', $ids)
            ->select('employee_id', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('employee_id')->pluck('total_amount', 'employee_id');

        $rows = [];
        $grandTotal = 0;

        foreach ($employees as $employee) {
            $a = $attendanceRecords->get($employee->id);
            $basic = (float) $employee->monthly_basic_salary;
            $working = (int) $a->total_working_days;
            $present = (int) $a->present_days;
            $absent = (int) $a->absent_days;

            $absenceDeduction = round(($basic / $working) * $absent, 2);
            $advanceDeduction = round((float) ($advanceTotals[$employee->id] ?? 0), 2);
            $allowance = round((float) ($validated['allowances'][$employee->id] ?? 0), 2);
            $bonus = round((float) ($validated['bonuses'][$employee->id] ?? 0), 2);
            $other = round((float) ($validated['other_deductions'][$employee->id] ?? 0), 2);
            $net = round($basic - $absenceDeduction - $advanceDeduction + $allowance + $bonus - $other, 2);

            if ($net < 0) {
                throw ValidationException::withMessages([
                    'month' => "Deductions exceed salary for {$employee->employee_name}.",
                ]);
            }

            $rows[] = [
                'employee' => $employee,
                'basic_salary' => round($basic, 2),
                'total_working_days' => $working,
                'present_days' => $present,
                'absent_days' => $absent,
                'absence_deduction' => $absenceDeduction,
                'advance_deduction' => $advanceDeduction,
                'allowances' => $allowance,
                'bonus' => $bonus,
                'other_deductions' => $other,
                'net_salary' => $net,
            ];
            $grandTotal += $net;
        }

        return ['rows' => $rows, 'grandTotal' => round($grandTotal, 2)];
    }
}
