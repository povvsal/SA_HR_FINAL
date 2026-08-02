<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'base_salary',
        'total_allowance',
        'total_overtime',
        'total_bonus',
        'tax_amount',
        'total_deduction',
        'net_salary',
        'status',
        'payment_date',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'total_allowance' => 'decimal:2',
        'total_overtime' => 'decimal:2',
        'total_bonus' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_deduction' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
        'approved_at' => 'datetime',
        'month' => 'integer',
        'year' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payslip(): BelongsTo
    {
        return $this->belongsTo(Payslip::class);
    }

    public function scopeOfYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeOfMonth($query, $month, $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'draft' => 'bg-gray-100 text-gray-800',
            'processed' => 'bg-blue-100 text-blue-800',
            'paid' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
