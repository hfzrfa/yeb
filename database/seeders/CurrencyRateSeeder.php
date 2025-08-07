<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencyRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentDate = now();
        
        // Add sample currency rates
        \App\Models\CurrencyRate::create([
            'base_currency' => 'IDR',
            'target_currency' => 'JPY',
            'rate' => 0.0098, // 1 IDR = 0.0098 JPY (example rate)
            'rate_date' => $currentDate,
            'source' => 'manual',
            'is_active' => true,
        ]);

        \App\Models\CurrencyRate::create([
            'base_currency' => 'IDR',
            'target_currency' => 'SGD',
            'rate' => 0.000089, // 1 IDR = 0.000089 SGD (example rate)
            'rate_date' => $currentDate,
            'source' => 'manual',
            'is_active' => true,
        ]);
    }
}
