<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reg_no',
        'description',
        'amount_idr',
        'amount_jpy',
        'amount_sgd',
        'payment_method',
        'location',
        'payment_date',
        'status',
        'employee_id',
        'created_by',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'approved_at' => 'datetime',
        'amount_idr' => 'decimal:2',
        'amount_jpy' => 'decimal:2',
        'amount_sgd' => 'decimal:2',
    ];

    /**
     * Employee associated with this payment
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * User who created this payment
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who approved this payment
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for approved payments
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Convert IDR to other currencies
     */
    public function convertCurrency()
    {
        $latestRates = CurrencyRate::where('is_active', true)
            ->whereIn('target_currency', ['JPY', 'SGD'])
            ->orderBy('rate_date', 'desc')
            ->get()
            ->keyBy('target_currency');

        if ($latestRates->has('JPY')) {
            $this->amount_jpy = $this->amount_idr * $latestRates['JPY']->rate;
        }

        if ($latestRates->has('SGD')) {
            $this->amount_sgd = $this->amount_idr * $latestRates['SGD']->rate;
        }

        $this->save();
    }

    /**
     * Generate unique registration number
     */
    public static function generateRegNo()
    {
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        return 'PAY-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
