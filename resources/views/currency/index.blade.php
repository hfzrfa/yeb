@extends('layouts.app')

@section('title', 'Currency Rates - HR Management System')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-currency-exchange"></i> Currency Exchange Rates</h2>
            <div class="d-flex gap-2">
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'hr')
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRateModal">
                        <i class="bi bi-plus"></i> Add Rate
                    </button>
                    <button class="btn btn-primary" onclick="updateFromAPI()">
                        <i class="bi bi-cloud-download"></i> Update from API
                    </button>
                @endif
                <button class="btn btn-outline-primary" onclick="refreshRates()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Current Rates Cards -->
<div class="row mb-4">
    <div class="col-12">
        <h5><i class="bi bi-clock"></i> Current Exchange Rates</h5>
    </div>
    @if($latestRates->count() > 0)
        @foreach($latestRates as $currency => $rate)
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h3 class="text-primary">{{ $currency }}</h3>
                    <p class="mb-1">
                        <strong>1 IDR = {{ number_format($rate->rate, 6) }} {{ $currency }}</strong>
                    </p>
                    <small class="text-muted">
                        Updated: {{ $rate->rate_date->format('d M Y, H:i') }}
                    </small>
                    <br>
                    <span class="badge bg-{{ $rate->source === 'api' ? 'success' : 'warning' }}">
                        {{ ucfirst($rate->source) }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                No currency rates available. Please add rates manually or update from API.
            </div>
        </div>
    @endif
</div>

<!-- Currency Converter -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calculator"></i> Currency Converter</h5>
            </div>
            <div class="card-body">
                <form id="converterForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Amount (IDR)</label>
                            <input type="number" class="form-control" id="amount" placeholder="Enter amount in IDR" min="0" step="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="targetCurrency" class="form-label">Convert to</label>
                            <select class="form-select" id="targetCurrency">
                                <option value="">Select Currency</option>
                                <option value="JPY">Japanese Yen (JPY)</option>
                                <option value="SGD">Singapore Dollar (SGD)</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-repeat"></i> Convert
                    </button>
                </form>
                
                <div id="conversionResult" class="mt-3 d-none">
                    <div class="alert alert-success">
                        <h6>Conversion Result:</h6>
                        <p class="mb-0" id="resultText"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Exchange Rate Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="rateChart" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Rates History Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-table"></i> Exchange Rate History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="ratesTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Rate</th>
                                <th>Source</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rates as $rate)
                            <tr>
                                <td>{{ $rate->rate_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $rate->base_currency }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $rate->target_currency }}</span>
                                </td>
                                <td>
                                    <strong>{{ number_format($rate->rate, 6) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $rate->source === 'api' ? 'success' : 'warning' }}">
                                        {{ ucfirst($rate->source) }}
                                    </span>
                                </td>
                                <td>
                                    @if($rate->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="testConversion({{ $rate->rate }}, '{{ $rate->target_currency }}')">
                                        <i class="bi bi-calculator"></i> Test
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0">No exchange rate data available</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{ $rates->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Rate Modal -->
@if(auth()->user()->role === 'admin' || auth()->user()->role === 'hr')
<div class="modal fade" id="addRateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Exchange Rate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('currency.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="base_currency" class="form-label">Base Currency</label>
                        <select class="form-select" name="base_currency" required>
                            <option value="IDR" selected>Indonesian Rupiah (IDR)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="target_currency" class="form-label">Target Currency</label>
                        <select class="form-select" name="target_currency" required>
                            <option value="">Select Currency</option>
                            <option value="JPY">Japanese Yen (JPY)</option>
                            <option value="SGD">Singapore Dollar (SGD)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rate" class="form-label">Exchange Rate</label>
                        <input type="number" class="form-control" name="rate" step="0.000001" min="0" required>
                        <div class="form-text">Example: 0.0098 for JPY, 0.000089 for SGD</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rate_date" class="form-label">Rate Date</label>
                        <input type="datetime-local" class="form-control" name="rate_date" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Rate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#ratesTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 25
        });
    });

    // Currency Converter
    $('#converterForm').on('submit', function(e) {
        e.preventDefault();
        
        const amount = $('#amount').val();
        const targetCurrency = $('#targetCurrency').val();
        
        if (!amount || !targetCurrency) {
            alert('Please fill in all fields');
            return;
        }
        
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
    });

    // Update from API
    function updateFromAPI() {
        if (!confirm('This will update exchange rates from external API. Continue?')) {
            return;
        }
        
        showLoading();
        
        $.post('{{ route("currency.update-api") }}')
        .done(function(response) {
            hideLoading();
            if (response.success) {
                alert('Exchange rates updated successfully!');
                location.reload();
            } else {
                alert('Failed to update rates: ' + response.message);
            }
        })
        .fail(function() {
            hideLoading();
            alert('Failed to update exchange rates. Please try again.');
        });
    }

    // Refresh rates
    function refreshRates() {
        location.reload();
    }

    // Test conversion
    function testConversion(rate, currency) {
        const amount = prompt('Enter amount in IDR to convert:');
        if (amount && !isNaN(amount) && amount > 0) {
            const converted = parseFloat(amount) * parseFloat(rate);
            alert(`${formatCurrency(amount)} = ${formatCurrency(converted, currency)}`);
        }
    }

    // Rate trend chart (placeholder data)
    const ctx = document.getElementById('rateChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'JPY Rate',
                data: [0.0095, 0.0096, 0.0098, 0.0097, 0.0099, 0.0098],
                borderColor: '#0d6efd',
                tension: 0.1
            }, {
                label: 'SGD Rate',
                data: [0.000085, 0.000087, 0.000089, 0.000088, 0.000090, 0.000089],
                borderColor: '#198754',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: false
                }
            }
        }
    });
</script>
@endpush
