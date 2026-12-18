<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_name',
        'phone_number',
        'cnic',
        'address',
        'designation',
        'joining_date',
        'monthly_basic_salary',
        'status',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'monthly_basic_salary' => 'decimal:2',
    ];
}