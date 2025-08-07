<?php

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $currency = 'IDR')
    {
        switch ($currency) {
            case 'IDR':
                return 'Rp ' . number_format($amount, 0, ',', '.');
            case 'JPY':
                return '¥' . number_format($amount, 0, ',', '.');
            case 'SGD':
                return 'S$' . number_format($amount, 2, '.', ',');
            default:
                return number_format($amount, 2, '.', ',');
        }
    }
}

if (!function_exists('convertCurrencyRate')) {
    function convertCurrencyRate($amount, $fromCurrency, $toCurrency)
    {
        // This is a placeholder - in real application, you would
        // fetch real exchange rates from an API or database
        $rates = [
            'IDR_TO_JPY' => 0.0096,
            'IDR_TO_SGD' => 0.000090,
            'JPY_TO_IDR' => 104.17,
            'SGD_TO_IDR' => 11111.11,
        ];
        
        $rateKey = strtoupper($fromCurrency) . '_TO_' . strtoupper($toCurrency);
        
        if (isset($rates[$rateKey])) {
            return $amount * $rates[$rateKey];
        }
        
        return $amount;
    }
}

if (!function_exists('getPaymentStatusBadge')) {
    function getPaymentStatusBadge($status)
    {
        switch ($status) {
            case 'pending':
                return '<span class="badge bg-warning">Pending</span>';
            case 'approved':
                return '<span class="badge bg-success">Approved</span>';
            case 'paid':
                return '<span class="badge bg-primary">Paid</span>';
            case 'rejected':
                return '<span class="badge bg-danger">Rejected</span>';
            default:
                return '<span class="badge bg-secondary">Unknown</span>';
        }
    }
}
