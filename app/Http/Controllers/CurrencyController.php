<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\CurrencyRate;

class CurrencyController extends Controller
{
    // Middleware akan didefinisikan di routes

    /**
     * Display currency rates
     */
    public function index()
    {
        $rates = CurrencyRate::orderBy('rate_date', 'desc')
            ->orderBy('target_currency')
            ->paginate(20);

        $latestRates = CurrencyRate::where('is_active', true)
            ->whereIn('target_currency', ['JPY', 'SGD'])
            ->orderBy('rate_date', 'desc')
            ->get()
            ->groupBy('target_currency')
            ->map(function($rates) {
                return $rates->first();
            });

        return view('currency.index', compact('rates', 'latestRates'));
    }

    /**
     * Store new currency rate
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr') {
            abort(403, 'Unauthorized');
        }

        $validator = Validator::make($request->all(), [
            'base_currency' => 'required|string|size:3',
            'target_currency' => 'required|string|size:3',
            'rate' => 'required|numeric|min:0',
            'rate_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Deactivate previous rates for this currency pair on the same date
        CurrencyRate::where('base_currency', $request->base_currency)
            ->where('target_currency', $request->target_currency)
            ->whereDate('rate_date', $request->rate_date)
            ->update(['is_active' => false]);

        CurrencyRate::create([
            'base_currency' => strtoupper($request->base_currency),
            'target_currency' => strtoupper($request->target_currency),
            'rate' => $request->rate,
            'rate_date' => $request->rate_date,
            'source' => 'manual',
            'is_active' => true,
        ]);

        return redirect()->route('currency.index')
            ->with('success', 'Currency rate berhasil ditambahkan!');
    }

    /**
     * Update rates from external API
     */
    public function updateFromAPI()
    {
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $success = CurrencyRate::updateRatesFromAPI();

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Currency rates updated successfully!'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update currency rates. Please try again later.'
            ]);
        }
    }

    /**
     * Convert currency amount
     */
    public function convert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
            'target_currency' => 'required|in:JPY,SGD',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $convertedAmount = CurrencyRate::convert($request->amount, $request->target_currency);

        if ($convertedAmount !== null) {
            return response()->json([
                'success' => true,
                'original_amount' => $request->amount,
                'converted_amount' => $convertedAmount,
                'target_currency' => $request->target_currency,
                'formatted_amount' => formatCurrency($convertedAmount, $request->target_currency)
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Currency rate not found for ' . $request->target_currency
            ], 404);
        }
    }
}
