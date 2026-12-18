<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'basic_salary',
        'total_working_days',
        'present_days',
        'absent_days',
        'absence_deduction',
        'advance_deduction',
        'allowances',
        'bonus',
        'other_deductions',
        'net_salary',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'absence_deduction' => 'decimal:2',
            'advance_deduction' => 'decimal:2',
            'allowances' => 'decimal:2',
            'bonus' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
        ];
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}