@extends('layouts.app')

@section('title', 'Payment Details - HR Management System')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-receipt"></i> Payment Details</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
                
                @if($payment->status === 'pending' && (auth()->user()->role === 'admin' || auth()->user()->role === 'hr' || $payment->created_by === auth()->id()))
                    <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                @endif
                
                @if($payment->status === 'pending' && (auth()->user()->role === 'admin' || auth()->user()->role === 'hr'))
                    <button class="btn btn-success" onclick="approvePayment({{ $payment->id }})">
                        <i class="bi bi-check"></i> Approve
                    </button>
                    <button class="btn btn-danger" onclick="rejectPayment({{ $payment->id }})">
                        <i class="bi bi-x"></i> Reject
                    </button>
                @endif
                
                @if($payment->status === 'approved' && (auth()->user()->role === 'admin' || auth()->user()->role === 'hr'))
                    <button class="btn btn-primary" onclick="markAsPaid({{ $payment->id }})">
                        <i class="bi bi-check-circle"></i> Mark as Paid
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Payment Information Card -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Payment Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Registration Number</label>
                        <div class="fw-bold text-primary fs-5">{{ $payment->reg_no }}</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Status</label>
                        <div>
                            @if($payment->status === 'pending')
                                <span class="badge bg-warning fs-6">Pending</span>
                            @elseif($payment->status === 'approved')
                                <span class="badge bg-success fs-6">Approved</span>
                            @elseif($payment->status === 'paid')
                                <span class="badge bg-primary fs-6">Paid</span>
                            @else
                                <span class="badge bg-danger fs-6">Rejected</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label text-muted">Description</label>
                        <div class="fw-bold">{{ $payment->description }}</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Payment Date</label>
                        <div>{{ $payment->payment_date->format('d F Y') }}</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Payment Method</label>
                        <div>{{ $payment->payment_method ?? 'Not specified' }}</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Location</label>
                        <div><span class="badge bg-secondary">{{ $payment->location }}</span></div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Created Date</label>
                        <div>{{ $payment->created_at->format('d F Y, H:i') }}</div>
                    </div>
                    
                    @if($payment->notes)
                    <div class="col-12 mb-3">
                        <label class="form-label text-muted">Notes</label>
                        <div class="p-3 bg-light rounded">{{ $payment->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Amount Card -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-currency-dollar"></i> Amount</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Indonesian Rupiah</label>
                    <div class="fw-bold fs-4 text-primary">{{ formatCurrency($payment->amount_idr) }}</div>
                </div>
                
                @if($payment->amount_jpy)
                <div class="mb-3">
                    <label class="form-label text-muted">Japanese Yen</label>
                    <div class="fw-bold fs-5 text-success">¥{{ number_format($payment->amount_jpy, 0) }}</div>
                </div>
                @endif
                
                @if($payment->amount_sgd)
                <div class="mb-3">
                    <label class="form-label text-muted">Singapore Dollar</label>
                    <div class="fw-bold fs-5 text-info">S${{ number_format($payment->amount_sgd, 2) }}</div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Currency Converter -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-calculator"></i> Quick Converter</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <button class="btn btn-sm btn-outline-primary w-100" onclick="convertCurrency('JPY')">
                        Convert to JPY
                    </button>
                </div>
                <div class="mb-2">
                    <button class="btn btn-sm btn-outline-info w-100" onclick="convertCurrency('SGD')">
                        Convert to SGD
                    </button>
                </div>
                <div id="conversionResult" class="mt-2 d-none">
                    <div class="alert alert-success">
                        <small id="resultText"></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employee Information -->
@if($payment->employee)
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person"></i> Employee Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Employee Code</label>
                        <div class="fw-bold">{{ $payment->employee->employee_code }}</div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Full Name</label>
                        <div class="fw-bold">{{ $payment->employee->full_name }}</div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Position</label>
                        <div>{{ $payment->employee->position }}</div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Department</label>
                        <div>{{ $payment->employee->department }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Approval Information -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-check"></i> Created By</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $payment->creator->name }}</div>
                        <div class="text-muted">{{ $payment->creator->email }}</div>
                        <div class="text-muted small">{{ $payment->created_at->format('d F Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if($payment->approver)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-check-fill"></i> Approved By</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-person-check-fill fs-1 text-success"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $payment->approver->name }}</div>
                        <div class="text-muted">{{ $payment->approver->email }}</div>
                        <div class="text-muted small">{{ $payment->approved_at->format('d F Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Actions History (Future Feature) -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Payment Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Payment Created</h6>
                            <p class="mb-1">Payment was created by {{ $payment->creator->name }}</p>
                            <small class="text-muted">{{ $payment->created_at->format('d F Y, H:i') }}</small>
                        </div>
                    </div>
                    
                    @if($payment->approved_at)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Payment {{ ucfirst($payment->status) }}</h6>
                            <p class="mb-1">Payment was {{ $payment->status }} by {{ $payment->approver->name }}</p>
                            <small class="text-muted">{{ $payment->approved_at->format('d F Y, H:i') }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #0d6efd;
}
</style>
@endpush

@push('scripts')
<script>
    // Approve Payment
    function approvePayment(paymentId) {
        if (!confirm('Are you sure you want to approve this payment?')) {
            return;
        }
        
        showLoading();
        
        $.post(`/payments/${paymentId}/approve`)
        .done(function(response) {
            hideLoading();
            location.reload();
        })
        .fail(function() {
            hideLoading();
            alert('Failed to approve payment. Please try again.');
        });
    }

    // Reject Payment
    function rejectPayment(paymentId) {
        const reason = prompt('Please provide a reason for rejection:');
        if (!reason) {
            return;
        }
        
        showLoading();
        
        $.post(`/payments/${paymentId}/reject`, { reason: reason })
        .done(function(response) {
            hideLoading();
            location.reload();
        })
        .fail(function() {
            hideLoading();
            alert('Failed to reject payment. Please try again.');
        });
    }

    // Mark as Paid
    function markAsPaid(paymentId) {
        if (!confirm('Mark this payment as paid?')) {
            return;
        }
        
        showLoading();
        
        $.post(`/payments/${paymentId}/mark-paid`)
        .done(function(response) {
            hideLoading();
            location.reload();
        })
        .fail(function() {
            hideLoading();
            alert('Failed to mark payment as paid. Please try again.');
        });
    }

    // Convert Currency
    function convertCurrency(targetCurrency) {
        const amount = {{ $payment->amount_idr }};
        
        showLoading();
        
        $.get('{{ route("currency.convert") }}', {
            amount: amount,
            target_currency: targetCurrency
        })
        .done(function(response) {
            hideLoading();
            if (response.success) {
                $('#resultText').html(
                    `<strong>${formatCurrency(response.original_amount)} = ${response.formatted_amount}</strong>`
                );
                $('#conversionResult').removeClass('d-none');
            } else {
                alert(response.message);
            }
        })
        .fail(function() {
            hideLoading();
            alert('Conversion failed. Please try again.');
        });
    }
</script>
@endpush
