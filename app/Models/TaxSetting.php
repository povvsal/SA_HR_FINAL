<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxSetting extends Model
{
    protected $fillable = [
        'name',
        'min_salary',
        'max_salary',
        'tax_rate',
        'fixed_amount',
        'order',
    ];

    protected $casts = [
        'min_salary' => 'decimal:2',
        'max_salary' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'fixed_amount' => 'decimal:2',
        'order' => 'integer',
    ];

    public static function calculateTax(float $salary): float
    {
        $tax = 0;
        $settings = self::orderBy('order')->get();

        foreach ($settings as $setting) {
            if ($salary > $setting->min_salary) {
                $max = $setting->max_salary ?? $salary;
                $taxable = min($salary, $max) - $setting->min_salary;
                if ($taxable > 0) {
                    $tax += $setting->fixed_amount + ($taxable * $setting->tax_rate / 100);
                }
            }
        }

        return round($tax, 2);
    }
}
