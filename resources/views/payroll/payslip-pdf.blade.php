<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $payroll->employee?->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; color: #333; }
        .header { border-bottom: 2px solid #3B82F6; padding-bottom: 10px; margin-bottom: 20px; }
        .company { font-size: 20px; font-weight: bold; color: #1e3a8a; }
        .payslip-title { font-size: 18px; color: #6b7280; }
        .employee-info { margin: 20px 0; }
        .info-row { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #eee; }
        .info-label { font-weight: bold; }
        .salary-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .salary-table th { background: #f8fafc; padding: 10px; text-align: left; border: 1px solid #e2e8f0; }
        .salary-table td { padding: 10px; border: 1px solid #e2e8f0; }
        .salary-table td.amount { text-align: right; }
        .total-row { font-weight: bold; background: #f1f5f9; }
        .net-salary { color: #16a34a; font-size: 20px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; color: #9ca3af; font-size: 12px; border-top: 1px solid #e2e8f0; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">SETEC INSTITUTE HRMS</div>
        <div class="payslip-title">Payroll Payslip</div>
    </div>

    <div class="employee-info">
        <div class="info-row">
            <span class="info-label">Employee Name:</span>
            <span>{{ $payroll->employee?->name ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Employee ID:</span>
            <span>{{ $payroll->employee?->employee_id ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Department:</span>
            <span>{{ $payroll->employee?->department?->name ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Position:</span>
            <span>{{ $payroll->employee?->position?->title ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Period:</span>
            <span>{{ $payroll->month }}/{{ $payroll->year }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Payment Date:</span>
            <span>{{ $payroll->payment_date?->format('Y-m-d') ?? now()->format('Y-m-d') }}</span>
        </div>
    </div>

    <table class="salary-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Base Salary</td>
                <td class="amount">${{ number_format($payroll->base_salary, 2) }}</td>
            </tr>
            <tr>
                <td>Allowance</td>
                <td class="amount">${{ number_format($payroll->total_allowance, 2) }}</td>
            </tr>
            <tr>
                <td>Overtime</td>
                <td class="amount">${{ number_format($payroll->total_overtime, 2) }}</td>
            </tr>
            <tr>
                <td>Bonus</td>
                <td class="amount">${{ number_format($payroll->total_bonus, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Gross Salary</td>
                <td class="amount">${{ number_format($payroll->base_salary + $payroll->total_allowance + $payroll->total_overtime + $payroll->total_bonus, 2) }}</td>
            </tr>
            <tr>
                <td>Tax Deduction</td>
                <td class="amount">-${{ number_format($payroll->tax_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Other Deductions</td>
                <td class="amount">-${{ number_format($payroll->total_deduction, 2) }}</td>
            </tr>
            <tr class="total-row net-salary">
                <td>Net Salary</td>
                <td class="amount net-salary">${{ number_format($payroll->net_salary, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated payslip. No signature required.</p>
        <p>Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
