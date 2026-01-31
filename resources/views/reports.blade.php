@extends('layouts.app')
@section('title', "Reports")
@section('content')

<h6 class="fw-semibold mb-3">Reports & Analytics</h6>

<form action="{{ route('reports.index') }}" method="GET" id="reportForm" class="row mb-3">
    <div class="col-12 col-md-6 mb-2">
        <select name="type" id="reportType" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="monthly" {{ $type == 'monthly' ? 'selected' : '' }}>Monthly</option>
            <option value="yearly" {{ $type == 'yearly' ? 'selected' : '' }}>Yearly</option>
        </select>
    </div>
    <div class="col-12 col-md-6 mb-2">
        <input type="month" name="month" id="monthPicker" 
               class="form-control form-control-sm {{ $type == 'yearly' ? 'd-none' : '' }}" 
               value="{{ $currentMonth }}" onchange="this.form.submit()">
        
        <input type="number" name="year" id="yearPicker" 
               class="form-control form-control-sm {{ $type == 'monthly' ? 'd-none' : '' }}" 
               min="2000" max="2100" value="{{ $currentYear }}" onchange="this.form.submit()">
    </div>
</form>

<div class="row g-2">
    <div class="col-12 col-md-4">
        <div class="card p-3">
            <div class="small text-muted mb-2">Overview</div>
            <div style="height: 200px; position: relative;">
                <canvas id="overviewChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card p-3">
            <div class="small text-muted mb-2">Expense Breakdown</div>
            <div style="height: 200px; position: relative;">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card p-3">
            <div class="small text-muted mb-2">Trend</div>
            <div style="height: 200px; position: relative;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Helper to init charts with the data passed from PHP
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
    };

    new Chart(document.getElementById('overviewChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($overview['labels']) !!},
            datasets: [{
                label: 'Amount',
                data: {!! json_encode($overview['data']) !!},
                backgroundColor: ['#4e73df', '#1cc88a']
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('expenseChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode($expense['labels']) !!},
            datasets: [{
                data: {!! json_encode($expense['data']) !!},
                backgroundColor: ['#e74a3b', '#f6c23e', '#1cc88a', '#36b9cc', '#4e73df']
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($trend['labels']) !!},
            datasets: [{
                label: 'Trend',
                data: {!! json_encode($trend['data']) !!},
                borderColor: '#f6c23e',
                tension: 0.3
            }]
        },
        options: chartOptions
    });
</script>
@endpush