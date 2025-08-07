@extends('layouts.app')

@section('title', 'Dashboard - HR Management System')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" onclick="refreshData()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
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

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ number_format($totalPayments) }}</h3>
                    <p class="mb-0">Total Payments</p>
                </div>
                <i class="bi bi-credit-card" style="font-size: 2rem; opacity: 0.7;"></i>
            </div>
            <div class="mt-2">
                <small><i class="bi bi-currency-dollar"></i> {{ formatCurrency($totalAmount) }}</small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ number_format($pendingPayments) }}</h3>
                    <p class="mb-0">Pending</p>
                </div>
                <i class="bi bi-clock" style="font-size: 2rem; opacity: 0.7;"></i>
            </div>
            <div class="mt-2">
                <small><i class="bi bi-currency-dollar"></i> {{ formatCurrency($pendingAmount) }}</small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ number_format($approvedPayments) }}</h3>
                    <p class="mb-0">Approved</p>
                </div>
                <i class="bi bi-check-circle" style="font-size: 2rem; opacity: 0.7;"></i>
            </div>
            <div class="mt-2">
                <small><i class="bi bi-currency-dollar"></i> {{ formatCurrency($approvedAmount) }}</small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ number_format($totalEmployees) }}</h3>
                    <p class="mb-0">Active Employees</p>
                </div>
                <i class="bi bi-people" style="font-size: 2rem; opacity: 0.7;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-8 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Monthly Payment Trends</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Payment Status</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Currency Rates & Recent Payments -->
<div class="row mb-4">
    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-currency-exchange"></i> Currency Rates</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="updateCurrencyRates()">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            <div class="card-body">
                @if($latestRates->count() > 0)
                    @foreach($latestRates as $currency => $rate)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                        <div>
                            <strong>{{ $currency }}</strong>
                            <br>
                            <small class="text-muted">1 IDR = {{ number_format($rate->rate, 6) }} {{ $currency }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-info">{{ $rate->rate_date->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="bi bi-info-circle"></i>
                        <p>No currency rates available</p>
                        <button class="btn btn-sm btn-primary" onclick="updateCurrencyRates()">
                            Update Rates
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-8 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Payments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Reg No</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPayments as $payment)
                            <tr>
                                <td>
                                    <strong>{{ $payment->reg_no }}</strong>
                                </td>
                                <td>
                                    {{ Str::limit($payment->description, 30) }}
                                    @if($payment->employee)
                                        <br><small class="text-muted">{{ $payment->employee->full_name }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ formatCurrency($payment->amount_idr) }}</strong>
                                    @if($payment->amount_jpy)
                                        <br><small>¥{{ number_format($payment->amount_jpy, 0) }}</small>
                                    @endif
                                    @if($payment->amount_sgd)
                                        <br><small>S${{ number_format($payment->amount_sgd, 2) }}</small>
                                    @endif
                                </td>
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
                                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0">No recent payments</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payments by Location -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Payments by Location</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($paymentsByLocation as $location)
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h6 class="mb-2">{{ $location->location }}</h6>
                            <div class="d-flex justify-content-between">
                                <span>{{ $location->count }} payments</span>
                                <strong>{{ formatCurrency($location->total) }}</strong>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center text-muted py-4">
                        <i class="bi bi-info-circle"></i>
                        <p class="mb-0">No payment data by location</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Helper function to format currency in JavaScript
    function formatCurrency(amount, currency = 'IDR') {
        if (currency === 'IDR') {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(amount);
        }
        return amount;
    }

    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    const monthlyData = @json($monthlyPayments);
    
    const monthlyChart = new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => {
                const date = new Date(item.year, item.month - 1);
                return date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
            }),
            datasets: [{
                label: 'Payment Count',
                data: monthlyData.map(item => item.count),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                yAxisID: 'y'
            }, {
                label: 'Total Amount (IDR)',
                data: monthlyData.map(item => item.total),
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        afterLabel: function(context) {
                            if (context.datasetIndex === 1) {
                                return 'IDR ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                }
            }
        }
    });

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Paid', 'Rejected'],
            datasets: [{
                data: [{{ $pendingPayments }}, {{ $approvedPayments }}, {{ $paidPayments }}, {{ $totalPayments - $pendingPayments - $approvedPayments - $paidPayments }}],
                backgroundColor: ['#ffc107', '#198754', '#0d6efd', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Refresh Data
    function refreshData() {
        showLoading();
        location.reload();
    }

    // Update Currency Rates
    function updateCurrencyRates() {
        showLoading();
        
        fetch('{{ route("currency.update-api") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update currency rates: ' + data.message);
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            alert('Error updating currency rates');
        });
    }

    // Export Data
    function exportData(format) {
        showLoading();
        
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'GET';
        form.action = '/dashboard/export';
        
        const formatInput = document.createElement('input');
        formatInput.type = 'hidden';
        formatInput.name = 'format';
        formatInput.value = format;
        
        form.appendChild(formatInput);
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        
        setTimeout(hideLoading, 2000);
    }
</script>
@endpush
