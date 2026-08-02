<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveRequestRequest;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveController extends Controller
{
    public function index(Request $request): View
    {
        $query = LeaveRequest::with(['employee', 'leaveType']);

        if ($request->filled('employee_id') && $request->user()->canManageEmployees()) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->input('leave_type_id'));
        }

        if ($request->user()->isEmployee()) {
            $query->where('employee_id', $request->user()->id);
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15);
        $leaveTypes = LeaveType::all();
        $employees = User::employees()->get();

        return view('leave.index', compact('leaveRequests', 'leaveTypes', 'employees'));
    }

    public function create(): View
    {
        $leaveTypes = LeaveType::all();
        $employee = auth()->user();

        $balances = LeaveBalance::where('employee_id', $employee->id)
            ->where('year', now()->year)
            ->with('leaveType')
            ->get();

        return view('leave.create', compact('leaveTypes', 'balances'));
    }

    public function store(StoreLeaveRequestRequest $request): RedirectResponse
    {
        $employee = $request->user();
        $data = $request->validated();

        $days = Carbon::parse($data['start_date'])->diffInDays(Carbon::parse($data['end_date'])) + 1;
        $data['employee_id'] = $employee->id;
        $data['days'] = $days;
        $data['status'] = 'pending';

        $leaveType = LeaveType::find($data['leave_type_id']);
        $balance = LeaveBalance::firstOrNew([
            'employee_id' => $employee->id,
            'leave_type_id' => $data['leave_type_id'],
            'year' => now()->year,
        ]);

        if ($balance->remaining_days < $days) {
            return redirect()->back()->with('error', 'Insufficient leave balance.');
        }

        $leaveRequest = LeaveRequest::create($data);

        return redirect()->route('leave.index')
            ->with('success', 'Leave request submitted successfully.');
    }

    public function show(LeaveRequest $leaveRequest): View
    {
        $leaveRequest->load(['employee', 'leaveType', 'approver']);

        return view('leave.show', compact('leaveRequest'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        if (! $leaveRequest->employee) {
            return redirect()->back()->with('error', 'Leave request not found.');
        }

        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if ($balance) {
            $balance->increment('used_days', $leaveRequest->days);
            $balance->decrement('remaining_days', $leaveRequest->days);
        }

        return redirect()->route('leave.show', $leaveRequest)
            ->with('success', 'Leave request approved.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $leaveRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        return redirect()->route('leave.show', $leaveRequest)
            ->with('success', 'Leave request rejected.');
    }

    public function cancel(LeaveRequest $leaveRequest): RedirectResponse
    {
        if ($leaveRequest->status !== 'pending' && $leaveRequest->status !== 'approved') {
            return redirect()->back()->with('error', 'Cannot cancel this leave request.');
        }

        $leaveRequest->update(['status' => 'cancelled']);

        if ($leaveRequest->status === 'cancelled' && $leaveRequest->approved_at) {
            $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('year', now()->year)
                ->first();

            if ($balance) {
                $balance->decrement('used_days', $leaveRequest->days);
                $balance->increment('remaining_days', $leaveRequest->days);
            }
        }

        return redirect()->route('leave.index')
            ->with('success', 'Leave request cancelled.');
    }

    public function myBalance(Request $request): View
    {
        $employee = $request->user();
        $year = $request->input('year', now()->year);

        $balances = LeaveBalance::where('employee_id', $employee->id)
            ->where('year', $year)
            ->with('leaveType')
            ->get();

        $leaveTypes = LeaveType::all();

        $totalLeaveDays = [];
        foreach ($leaveTypes as $type) {
            $totalLeaveDays[$type->id] = $type->default_days;
        }

        return view('leave.balance', compact('balances', 'leaveTypes', 'year'));
    }

    public function myRequests(Request $request): View
    {
        $employee = $request->user();
        $query = LeaveRequest::where('employee_id', $employee->id)
            ->with('leaveType');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->get();
        $leaveTypes = LeaveType::all();

        return view('leave.my-requests', compact('leaveRequests', 'leaveTypes'));
    }

    public function report(Request $request): View
    {
        $query = LeaveRequest::with(['employee', 'leaveType']);

        $year = $request->input('year', now()->year);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->input('leave_type_id'));
        }

        $query->whereYear('start_date', $year);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $leaveRequests = $query->orderBy('start_date', 'desc')->get();
        $leaveTypes = LeaveType::all();
        $employees = User::employees()->get();

        $summary = [
            'total' => $leaveRequests->count(),
            'pending' => $leaveRequests->where('status', 'pending')->count(),
            'approved' => $leaveRequests->where('status', 'approved')->count(),
            'rejected' => $leaveRequests->where('status', 'rejected')->count(),
            'total_days' => $leaveRequests->sum('days'),
        ];

        return view('leave.report', compact('leaveRequests', 'leaveTypes', 'employees', 'summary', 'year'));
    }
}
