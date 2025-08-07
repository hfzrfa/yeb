<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Payment;
use App\Models\Employee;
use App\Models\CurrencyRate;

class PaymentController extends Controller
{
    // Middleware akan didefinisikan di routes

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['employee', 'creator', 'approver']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by location
        if ($request->has('location') && $request->location != '') {
            $query->where('location', $request->location);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('payment_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('payment_date', '<=', $request->end_date);
        }

        // Search by description or reg_no
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('description', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('reg_no', 'LIKE', '%' . $request->search . '%');
            });
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);

        $locations = Payment::distinct()->pluck('location')->filter();

        return view('payments.index', compact('payments', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employees = Employee::active()->orderBy('full_name')->get();
        return view('payments.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required|string|max:1000',
            'amount_idr' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'employee_id' => 'nullable|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $payment = Payment::create([
            'reg_no' => Payment::generateRegNo(),
            'description' => $request->description,
            'amount_idr' => $request->amount_idr,
            'payment_method' => $request->payment_method,
            'location' => $request->location,
            'payment_date' => $request->payment_date,
            'employee_id' => $request->employee_id,
            'created_by' => Auth::id(),
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        // Auto-convert currency
        $payment->convertCurrency();

        return redirect()->route('payments.index')
            ->with('success', 'Payment berhasil dibuat dengan nomor: ' . $payment->reg_no);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $payment->load(['employee', 'creator', 'approver']);
        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        // Only creator or admin/hr can edit pending payments
        if ($payment->status !== 'pending' || 
            (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr' && $payment->created_by !== Auth::id())) {
            abort(403, 'Unauthorized');
        }

        $employees = Employee::active()->orderBy('full_name')->get();
        return view('payments.edit', compact('payment', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        // Only creator or admin/hr can edit pending payments
        if ($payment->status !== 'pending' || 
            (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr' && $payment->created_by !== Auth::id())) {
            abort(403, 'Unauthorized');
        }

        $validator = Validator::make($request->all(), [
            'description' => 'required|string|max:1000',
            'amount_idr' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'employee_id' => 'nullable|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $payment->update([
            'description' => $request->description,
            'amount_idr' => $request->amount_idr,
            'payment_method' => $request->payment_method,
            'location' => $request->location,
            'payment_date' => $request->payment_date,
            'employee_id' => $request->employee_id,
            'notes' => $request->notes,
        ]);

        // Auto-convert currency
        $payment->convertCurrency();

        return redirect()->route('payments.index')
            ->with('success', 'Payment berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        // Only admin can delete payments
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment berhasil dihapus!');
    }

    /**
     * Approve payment
     */
    public function approve(Payment $payment)
    {
        // Only admin or hr can approve
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr') {
            abort(403, 'Unauthorized');
        }

        $payment->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Payment berhasil diapprove!');
    }

    /**
     * Reject payment
     */
    public function reject(Payment $payment)
    {
        // Only admin or hr can reject
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr') {
            abort(403, 'Unauthorized');
        }

        $payment->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Payment berhasil direject!');
    }

    /**
     * Mark payment as paid
     */
    public function markAsPaid(Payment $payment)
    {
        // Only admin or hr can mark as paid
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'hr') {
            abort(403, 'Unauthorized');
        }

        if ($payment->status !== 'approved') {
            return back()->withErrors(['error' => 'Hanya payment yang sudah approved yang bisa dimark sebagai paid.']);
        }

        $payment->update(['status' => 'paid']);

        return back()->with('success', 'Payment berhasil dimark sebagai paid!');
    }
}
