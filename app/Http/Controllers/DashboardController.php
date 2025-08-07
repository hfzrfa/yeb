<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Employee;
use App\Models\User;
use App\Models\CurrencyRate;

class DashboardController extends Controller
{
    // Middleware akan didefinisikan di routes

    /**
     * Display the dashboard
     */
    public function index()
    {
        // Get basic statistics
        $totalPayments = Payment::count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        $approvedPayments = Payment::where('status', 'approved')->count();
        $paidPayments = Payment::where('status', 'paid')->count();
        $totalEmployees = Employee::where('status', 'active')->count();
        
        // Calculate total amounts
        $totalAmount = Payment::where('status', '!=', 'rejected')->sum('amount_idr');
        $pendingAmount = Payment::where('status', 'pending')->sum('amount_idr');
        $approvedAmount = Payment::where('status', 'approved')->sum('amount_idr');
        $paidAmount = Payment::where('status', 'paid')->sum('amount_idr');

        // Recent payments
        $recentPayments = Payment::with(['employee', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Payments by location
        $paymentsByLocation = Payment::selectRaw('location, COUNT(*) as count, SUM(amount_idr) as total')
            ->where('status', '!=', 'rejected')
            ->groupBy('location')
            ->orderBy('total', 'desc')
            ->get();

        // Monthly payments chart data
        $monthlyPayments = Payment::selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, COUNT(*) as count, SUM(amount_idr) as total')
            ->where('payment_date', '>=', now()->subMonths(12))
            ->where('status', '!=', 'rejected')
            ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
            ->orderByRaw('YEAR(payment_date), MONTH(payment_date)')
            ->get();

        // Latest currency rates
        $latestRates = CurrencyRate::where('is_active', true)
            ->whereIn('target_currency', ['JPY', 'SGD'])
            ->orderBy('rate_date', 'desc')
            ->get()
            ->groupBy('target_currency')
            ->map(function($rates) {
                return $rates->first();
            });

        return view('dashboard.index', compact(
            'totalPayments',
            'pendingPayments', 
            'approvedPayments',
            'paidPayments',
            'totalEmployees',
            'totalAmount',
            'pendingAmount',
            'approvedAmount', 
            'paidAmount',
            'recentPayments',
            'paymentsByLocation',
            'monthlyPayments',
            'latestRates'
        ));
    }

    /**
     * Get chart data for dashboard
     */
    public function getChartData(Request $request)
    {
        $type = $request->get('type', 'monthly');
        
        if ($type === 'monthly') {
            $data = Payment::selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, COUNT(*) as count, SUM(amount_idr) as total')
                ->where('payment_date', '>=', now()->subMonths(12))
                ->where('status', '!=', 'rejected')
                ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
                ->orderByRaw('YEAR(payment_date), MONTH(payment_date)')
                ->get();
        } elseif ($type === 'status') {
            $data = Payment::selectRaw('status, COUNT(*) as count, SUM(amount_idr) as total')
                ->groupBy('status')
                ->get();
        } elseif ($type === 'location') {
            $data = Payment::selectRaw('location, COUNT(*) as count, SUM(amount_idr) as total')
                ->where('status', '!=', 'rejected')
                ->groupBy('location')
                ->orderBy('total', 'desc')
                ->get();
        }
        
        return response()->json($data ?? []);
    }
}
