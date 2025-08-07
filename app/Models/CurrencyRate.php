<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'base_currency',
        'target_currency',
        'rate',
        'rate_date',
        'source',
        'is_active',
    ];

    protected $casts = [
        'rate_date' => 'datetime',
        'rate' => 'decimal:6',
        'is_active' => 'boolean',
    ];

    /**
     * Get latest rate for currency pair
     */
    public static function getLatestRate($baseCurrency = 'IDR', $targetCurrency = 'JPY')
    {
        return self::where('base_currency', $baseCurrency)
            ->where('target_currency', $targetCurrency)
            ->where('is_active', true)
            ->orderBy('rate_date', 'desc')
            ->first();
    }

    /**
     * Update rates from external API (example using exchangerate-api.com)
     */
    public static function updateRatesFromAPI()
    {
        try {
            // Free API endpoint - you can replace with your preferred API
            $response = Http::get('https://api.exchangerate-api.com/v4/latest/IDR');
            
            if ($response->successful()) {
                $data = $response->json();
                $currentDate = now();
                
                // Update JPY rate
                if (isset($data['rates']['JPY'])) {
                    self::updateOrCreate([
                        'base_currency' => 'IDR',
                        'target_currency' => 'JPY',
                        'rate_date' => $currentDate->toDateString(),
                    ], [
                        'rate' => $data['rates']['JPY'],
                        'source' => 'api',
                        'is_active' => true,
                    ]);
                }
                
                // Update SGD rate
                if (isset($data['rates']['SGD'])) {
                    self::updateOrCreate([
                        'base_currency' => 'IDR',
                        'target_currency' => 'SGD',
                        'rate_date' => $currentDate->toDateString(),
                    ], [
                        'rate' => $data['rates']['SGD'],
                        'source' => 'api',
                        'is_active' => true,
                    ]);
                }
                
                return true;
            }
        } catch (\Exception $e) {
            Log::error('Failed to update currency rates: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Convert amount from IDR to target currency
     */
    public static function convert($amount, $targetCurrency = 'JPY')
    {
        $rate = self::getLatestRate('IDR', $targetCurrency);
        
        if ($rate) {
            return round($amount * $rate->rate, 2);
        }
        
        return null;
    }

    /**
     * Scope for active rates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
