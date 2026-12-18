<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Salary Register - {{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }} {{ $payroll->year }}</title>
<style>
@page{size:A4 landscape;margin:12mm}*{box-sizing:border-box}body{font-family:Arial,sans-serif;color:#111;font-size:12px;margin:0}.heading{text-align:center;margin-bottom:18px}.heading h1{font-size:21px;margin:0 0 5px;letter-spacing:.5px}.heading h2{font-size:15px;margin:0 0 5px;font-weight:600}.heading p{margin:0;color:#444}table{width:100%;border-collapse:collapse;margin-top:14px}th,td{border:1px solid #333;padding:9px 8px}th{background:#edf1ee;text-align:left}.number{text-align:right}.signature{width:24%}tfoot th,tfoot td{font-weight:bold;background:#f3f3f3}.print-actions{text-align:right;margin-bottom:12px}.print-actions button{padding:7px 14px;cursor:pointer}@media print{.print-actions{display:none}}
</style></head><body>
<div class="print-actions"><button onclick="window.print()">Print Salary Register</button></div>
<header class="heading"><h1>LAUDABLE INTERNATIONAL</h1><h2>Salary Register</h2><p>Payroll Period: {{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }} {{ $payroll->year }}</p></header>
<table><thead><tr><th style="width:6%">S.No.</th><th style="width:30%">Employee Name</th><th style="width:22%">Designation</th><th class="number" style="width:18%">Net Salary (PKR)</th><th class="signature">Employee Signature</th></tr></thead>
<tbody>@foreach($payroll->items as $index => $item)<tr><td>{{ $index+1 }}</td><td>{{ $item->employee->employee_name }}</td><td>{{ $item->employee->designation ?: '—' }}</td><td class="number">{{ number_format((float)$item->net_salary,2) }}</td><td style="height:38px"></td></tr>@endforeach</tbody>
<tfoot><tr><th colspan="3" class="number">Grand Total</th><th class="number">{{ number_format((float)$payroll->total_net_salary,2) }}</th><th></th></tr></tfoot></table>
</body></html>
