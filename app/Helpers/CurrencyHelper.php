<?php

if (!function_exists('formatCurrency')) {
    /**
     * Format currency amount
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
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
                return number_format($amount, 2, ',', '.');
        }
    }
}

if (!function_exists('formatNumber')) {
    /**
     * Format number with Indonesian locale
     *
     * @param float $number
     * @param int $decimals
     * @return string
     */
    function formatNumber($number, $decimals = 0)
    {
        return number_format($number, $decimals, ',', '.');
    }
}

if (!function_exists('getStatusBadge')) {
    /**
     * Get status badge HTML
     *
     * @param string $status
     * @return string
     */
    function getStatusBadge($status)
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
                return '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
        }
    }
}

if (!function_exists('convertToRupiah')) {
    /**
     * Convert number to Indonesian Rupiah words
     *
     * @param int $amount
     * @return string
     */
    function convertToRupiah($amount)
    {
        $amount = abs($amount);
        
        $ones = array(
            '', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh',
            'sebelas', 'dua belas', 'tiga belas', 'empat belas', 'lima belas',
            'enam belas', 'tujuh belas', 'delapan belas', 'sembilan belas'
        );
        
        $tens = array(
            '', '', 'dua puluh', 'tiga puluh', 'empat puluh', 'lima puluh',
            'enam puluh', 'tujuh puluh', 'delapan puluh', 'sembilan puluh'
        );
        
        if ($amount == 0) {
            return 'nol rupiah';
        }
        
        if ($amount < 20) {
            return $ones[$amount] . ' rupiah';
        }
        
        if ($amount < 100) {
            return $tens[intval($amount / 10)] . ' ' . $ones[$amount % 10] . ' rupiah';
        }
        
        if ($amount < 1000) {
            return $ones[intval($amount / 100)] . ' ratus ' . convertToRupiah($amount % 100);
        }
        
        if ($amount < 1000000) {
            return convertToRupiah(intval($amount / 1000)) . ' ribu ' . convertToRupiah($amount % 1000);
        }
        
        if ($amount < 1000000000) {
            return convertToRupiah(intval($amount / 1000000)) . ' juta ' . convertToRupiah($amount % 1000000);
        }
        
        return convertToRupiah(intval($amount / 1000000000)) . ' miliar ' . convertToRupiah($amount % 1000000000);
    }
}
