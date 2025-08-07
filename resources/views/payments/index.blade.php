@extends('layouts.app')

@section('title', 'Payments - HR Management System')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-credit-card"></i> Payment Management</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('payments.create') }}" class="btn btn-success">
                    <i class="bi bi-plus"></i> New Payment
                </a>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-download"></i> Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="exportData('pdf')"><i class="bi bi-file-pdf"></i> PDF</a></li>
                        <li><a class="dropdown-item" href="#" onclick="exportData('excel')"><i class="bi bi-file-excel"></i> Excel</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-funnel"></i> Filters</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('payments.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="location" class="form-label">Location</label>
                        <select class="form-select" name="location">
                            <option value="">All Locations</option>
                            @foreach($locations as $location)
                                <option value="{{ $location }}" {{ request('location') === $location ? 'selected' : '' }}>
                                    {{ $location }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Payments Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-table"></i> Payments List</h5>
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 300px;">
                        <input type="text" class="form-control" placeholder="Search payments..." id="searchInput">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="paymentsTable">
                        <thead>
                            <tr>
                                <th>Reg No</th>
                                <th>Description</th>
                                <th>Employee</th>
                                <th>Amount (IDR)</th>
                                <th>Amount (JPY)</th>
                                <th>Amount (SGD)</th>
                                <th>Location</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                            <tr>
                                <td>
                                    <strong class="text-primary">{{ $payment->reg_no }}</strong>
                                </td>
                                <td>
                                    <div style="max-width: 200px;">
                                        {{ Str::limit($payment->description, 50) }}
                                        @if($payment->notes)
                                            <br><small class="text-muted">{{ Str::limit($payment->notes, 30) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($payment->employee)
                                        <div>
                                            <strong>{{ $payment->employee->full_name }}</strong>
                                            <br><small class="text-muted">{{ $payment->employee->position }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">No employee</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ formatCurrency($payment->amount_idr) }}</strong>
                                </td>
                                <td>
                                    @if($payment->amount_jpy)
                                        <span class="text-success">¥{{ number_format($payment->amount_jpy, 0) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->amount_sgd)
                                        <span class="text-info">S${{ number_format($payment->amount_sgd, 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $payment->location }}</span>
                                </td>
                                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td>
                                    @if($payment->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($payment->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($payment->status === 'paid')
                                        <span class="badge bg-primary">Paid</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        @if($payment->status === 'pending' && (auth()->user()->role === 'admin' || auth()->user()->role === 'hr' || $payment->created_by === auth()->id()))
                                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        
                                        @if($payment->status === 'pending' && (auth()->user()->role === 'admin' || auth()->user()->role === 'hr'))
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-success" onclick="approvePayment({{ $payment->id }})" title="Approve">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="rejectPayment({{ $payment->id }})" title="Reject">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        @endif
                                        
                                        @if($payment->status === 'approved' && (auth()->user()->role === 'admin' || auth()->user()->role === 'hr'))
                                            <button class="btn btn-sm btn-outline-primary" onclick="markAsPaid({{ $payment->id }})" title="Mark as Paid">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        @endif
                                        
                                        @if(auth()->user()->role === 'admin')
                                            <button class="btn btn-sm btn-outline-danger" onclick="deletePayment({{ $payment->id }})" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                    <p class="mt-2 mb-0">No payments found</p>
                                    <a href="{{ route('payments.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus"></i> Create First Payment
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Showing {{ $payments->firstItem() ?? 0 }} to {{ $payments->lastItem() ?? 0 }} 
                            of {{ $payments->total() }} payments
                        </small>
                    </div>
                    <div>
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality
        $('#searchInput').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('#paymentsTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });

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

    // Delete Payment
    function deletePayment(paymentId) {
        if (!confirm('Are you sure you want to delete this payment? This action cannot be undone.')) {
            return;
        }
        
        showLoading();
        
        $.ajax({
            url: `/payments/${paymentId}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function(response) {
            hideLoading();
            location.reload();
        })
        .fail(function() {
            hideLoading();
            alert('Failed to delete payment. Please try again.');
        });
    }

    // Export Data
    function exportData(format) {
        showLoading();
        
        const params = new URLSearchParams(window.location.search);
        params.set('format', format);
        
        window.location.href = `{{ route('payments.index') }}?${params.toString()}`;
        
        setTimeout(hideLoading, 2000);
    }
</script>
@endpush
