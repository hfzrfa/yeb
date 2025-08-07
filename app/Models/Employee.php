<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_code',
        'full_name',
        'email',
        'phone',
        'position',
        'department',
        'location',
        'hire_date',
        'status',
        'base_salary',
        'address',
        'bank_account',
        'bank_name',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'base_salary' => 'decimal:2',
    ];

    /**
     * Payments associated with this employee
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope for active employees
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Generate unique employee code
     */
    public static function generateEmployeeCode()
    {
        $year = now()->format('y');
        $count = self::whereYear('created_at', now()->year)->count() + 1;
        return 'EMP' . $year . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
