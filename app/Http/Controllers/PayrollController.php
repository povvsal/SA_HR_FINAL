<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayrollRequest;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\SalaryComponent;
use App\Models\TaxSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payroll::with('employee.department', 'employee.position');

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('month')) {
            $query->where('month', $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payrolls = $query->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(15);

        $employees = User::employees()->get();

        return view('payroll.index', compact('payrolls', 'employees'));
    }

    public function create(): View
    {
        $employees = User::employees()
            ->with(['department', 'position', 'salaryComponents'])
            ->get();

        $currentMonth = now()->month;
        $currentYear = now()->year;

        return view('payroll.create', compact('employees', 'currentMonth', 'currentYear'));
    }

    public function store(StorePayrollRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['approved_by'] = $request->user()->id;
        $data['approved_at'] = now();

        $payroll = Payroll::create($data);

        Payslip::create([
            'payroll_id' => $payroll->id,
            'employee_id' => $payroll->employee_id,
        ]);

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll processed successfully.');
    }

    public function show(Payroll $payroll): View
    {
        $payroll->load(['employee.department', 'employee.position', 'approver', 'payslip']);

        return view('payroll.show', compact('payroll'));
    }

    public function edit(Payroll $payroll): View
    {
        $payroll->load('employee');
        $employees = User::employees()->get();

        return view('payroll.edit', compact('payroll', 'employees'));
    }

    public function update(Request $request, Payroll $payroll): RedirectResponse
    {
        $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'total_allowance' => 'nullable|numeric|min:0',
            'total_overtime' => 'nullable|numeric|min:0',
            'total_bonus' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'total_deduction' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'status' => 'required|in:draft,processed,paid',
            'payment_date' => 'nullable|date',
        ]);

        $payroll->update($request->only([
            'base_salary', 'total_allowance', 'total_overtime', 'total_bonus',
            'tax_amount', 'total_deduction', 'net_salary', 'status', 'payment_date',
        ]));

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll updated successfully.');
    }

    public function destroy(Payroll $payroll): RedirectResponse
    {
        if ($payroll->payslip) {
            $payroll->payslip->delete();
        }

        $payroll->delete();

        return redirect()->route('payroll.index')
            ->with('success', 'Payroll deleted successfully.');
    }

    public function processAuto(Request $request): RedirectResponse
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $employees = User::employees()->get();
        $processedCount = 0;

        DB::beginTransaction();

        try {
            foreach ($employees as $employee) {
                $existing = Payroll::where('employee_id', $employee->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->first();

                if ($existing) {
                    continue;
                }

                $allowances = SalaryComponent::ofType('allowance')
                    ->where('employee_id', $employee->id)
                    ->when($month && $year, function ($q) use ($month, $year) {
                        $q->where(function ($sq) use ($month, $year) {
                            $sq->where(function ($q) use ($month, $year) {
                                $q->where('month', $month)->where('year', $year)
                                    ->orWhereNull('month');
                            });
                        });
                    })
                    ->active()
                    ->sum('amount');

                $bonuses = SalaryComponent::ofType('bonus')
                    ->where('employee_id', $employee->id)
                    ->when($month && $year, function ($q) use ($month, $year) {
                        $q->where(function ($sq) use ($month, $year) {
                            $sq->where('month', $month)->where('year', $year)
                                ->orWhereNull('month');
                        });
                    })
                    ->active()
                    ->sum('amount');

                $overtimeComponents = SalaryComponent::ofType('overtime')
                    ->where('employee_id', $employee->id)
                    ->when($month && $year, function ($q) use ($month, $year) {
                        $q->where(function ($sq) use ($month, $year) {
                            $sq->where('month', $month)->where('year', $year)
                                ->orWhereNull('month');
                        });
                    })
                    ->active()
                    ->sum('amount');

                $overtimeHours = Attendance::where('employee_id', $employee->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->sum('overtime_hours');

                $attendances = Attendance::where('employee_id', $employee->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->get();

                $totalOvertimeFromAttendance = $overtimeHours > 0 ? $overtimeHours * ($employee->base_salary / (30 * 8) * 1.5) : 0;

                $overtimeAmount = max($overtimeComponents, $totalOvertimeFromAttendance);

                $deductions = SalaryComponent::ofType('deduction')
                    ->where('employee_id', $employee->id)
                    ->when($month && $year, function ($q) use ($month, $year) {
                        $q->where(function ($sq) use ($month, $year) {
                            $sq->where('month', $month)->where('year', $year)
                                ->orWhereNull('month');
                        });
                    })
                    ->active()
                    ->sum('amount');

                $taxableIncome = $employee->base_salary + $allowances + $overtimeAmount + $bonuses;
                $taxAmount = TaxSetting::calculateTax($taxableIncome);

                $netSalary = $taxableIncome + $bonuses + $overtimeAmount - $taxAmount - $deductions;

                $payroll = Payroll::create([
                    'employee_id' => $employee->id,
                    'month' => $month,
                    'year' => $year,
                    'base_salary' => $employee->base_salary,
                    'total_allowance' => $allowances,
                    'total_overtime' => $overtimeAmount,
                    'total_bonus' => $bonuses,
                    'tax_amount' => $taxAmount,
                    'total_deduction' => $deductions,
                    'net_salary' => $netSalary,
                    'status' => 'processed',
                    'payment_date' => now()->endOfMonth()->toDateString(),
                    'approved_by' => $request->user()->id,
                    'approved_at' => now(),
                ]);

                Payslip::firstOrCreate([
                    'payroll_id' => $payroll->id,
                    'employee_id' => $employee->id,
                ]);

                $processedCount++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Failed to process payroll: '.$e->getMessage());
        }

        return redirect()->route('payroll.index')
            ->with('success', "Auto payroll processed for {$processedCount} employees.");
    }

    public function pay(Payroll $payroll): RedirectResponse
    {
        $payroll->update([
            'status' => 'paid',
            'payment_date' => now()->toDateString(),
        ]);

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll marked as paid.');
    }

    public function generatePayslip(Payroll $payroll): RedirectResponse
    {
        if (! $payroll->payslip) {
            Payslip::create([
                'payroll_id' => $payroll->id,
                'employee_id' => $payroll->employee_id,
            ]);
        }

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payslip generated successfully.');
    }

    public function myPayroll(Request $request): View
    {
        $employee = $request->user();
        $query = Payroll::where('employee_id', $employee->id);

        $year = $request->input('year', now()->year);
        $query->where('year', $year);

        $payrolls = $query->orderBy('month', 'desc')->get();

        return view('payroll.my', compact('payrolls', 'year'));
    }

    public function payslipPdf(Payroll $payroll): View
    {
        $payroll->load('employee');

        $taxSettings = TaxSetting::orderBy('order')->get();

        return view('payroll.payslip-pdf', compact('payroll', 'taxSettings'));
    }

    public function report(Request $request): View
    {
        $query = Payroll::with('employee.department', 'employee.position');

        $year = $request->input('year', now()->year);
        $month = $request->input('month');

        $query->where('year', $year);

        if ($month) {
            $query->where('month', $month);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payrolls = $query->orderBy('month', 'desc')->paginate(15);

        $summary = [
            'total_base' => $payrolls->sum('base_salary'),
            'total_allowance' => $payrolls->sum('total_allowance'),
            'total_overtime' => $payrolls->sum('total_overtime'),
            'total_bonus' => $payrolls->sum('total_bonus'),
            'total_tax' => $payrolls->sum('tax_amount'),
            'total_deduction' => $payrolls->sum('total_deduction'),
            'total_net' => $payrolls->sum('net_salary'),
        ];

        return view('payroll.report', compact('payrolls', 'summary', 'year', 'month'));
    }
}
