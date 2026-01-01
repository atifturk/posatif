@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-start">
        <div>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
                <i class="fas fa-arrow-left"></i> Back to Reports
            </a>
            <h1 class="text-3xl font-bold">{{ $reportData['title'] }}</h1>
            <p class="text-gray-600 mt-1">Period: {{ $reportData['period'] }}</p>
        </div>
        <div class="flex gap-3">
            <button onclick="exportReport('csv')" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                <i class="fas fa-download"></i> CSV
            </button>
            <button onclick="exportReport('pdf')" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                <i class="fas fa-file-pdf"></i> PDF
            </button>
            <button onclick="toggleFilter()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>
    </div>

    <!-- Filter Panel -->
    <div id="filterPanel" class="hidden mb-8 bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="font-bold mb-4">Report Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-2">From Date</label>
                <input type="date" id="dateFrom" value="{{ $dateFrom }}" class="w-full px-3 py-2 border rounded">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">To Date</label>
                <input type="date" id="dateTo" value="{{ $dateTo }}" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="flex items-end gap-2">
                <button onclick="applyFilter()" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Apply Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    @if($reportData['summary'])
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach($reportData['summary'] as $key => $value)
                @if(!is_array($value))
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <p class="text-gray-600 text-sm">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">
                            @if(is_numeric($value) && $key !== 'count' && $key !== 'items' && !str_contains($key, 'count') && !str_contains($key, 'percent'))
                                ₨ {{ number_format($value, 2) }}
                            @elseif(str_contains($key, 'percent') || str_contains($key, 'margin'))
                                {{ number_format($value, 2) }}%
                            @else
                                {{ is_numeric($value) ? number_format($value) : $value }}
                            @endif
                        </p>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    <!-- Chart -->
    @if($reportData['chart'])
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-8">
            <h3 class="text-lg font-bold mb-4">Visual Analysis</h3>
            <canvas id="reportChart" style="max-height: 400px;"></canvas>
        </div>
    @endif

    <!-- Data Table -->
    @if($reportData['data'])
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-bold">Report Details</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            @if(is_array($reportData['data'][0]))
                                @foreach(array_keys($reportData['data'][0]) as $header)
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">
                                        {{ str_replace('_', ' ', $header) }}
                                    </th>
                                @endforeach
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['data'] as $row)
                            <tr class="border-t hover:bg-gray-50">
                                @foreach($row as $cell)
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        @if(is_numeric($cell) && !str_contains(strtolower((string)$cell), 'id'))
                                            @if(filter_var($cell, FILTER_VALIDATE_FLOAT) && strpos($cell, '.') !== false)
                                                ₨ {{ number_format($cell, 2) }}
                                            @else
                                                {{ number_format($cell) }}
                                            @endif
                                        @else
                                            {{ $cell }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100%" class="px-6 py-4 text-center text-gray-500">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const reportSlug = '{{ $report->slug }}';
const chartData = @json($reportData['chart'] ?? null);

function toggleFilter() {
    const panel = document.getElementById('filterPanel');
    panel.classList.toggle('hidden');
}

function applyFilter() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    if (!dateFrom || !dateTo) {
        alert('Please select both dates');
        return;
    }
    
    window.location.href = `{{ route('reports.show', $report->slug) }}?date_from=${dateFrom}&date_to=${dateTo}`;
}

function exportReport(format) {
    const dateFrom = '{{ $dateFrom }}';
    const dateTo = '{{ $dateTo }}';
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('reports.export') }}';
    
    form.innerHTML = `
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="report_slug" value="${reportSlug}">
        <input type="hidden" name="date_from" value="${dateFrom}">
        <input type="hidden" name="date_to" value="${dateTo}">
        <input type="hidden" name="format" value="${format}">
    `;
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

// Initialize Chart.js
if (chartData) {
    const ctx = document.getElementById('reportChart').getContext('2d');
    
    const config = {
        type: chartData.type || 'bar',
        data: {
            labels: chartData.labels || [],
            datasets: chartData.datasets || []
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000) {
                                return '₨' + (value / 1000).toFixed(0) + 'K';
                            }
                            return '₨' + value;
                        }
                    }
                }
            }
        }
    };

    // Override for pie/doughnut charts (no y-axis)
    if (['pie', 'doughnut', 'polarArea'].includes(chartData.type)) {
        delete config.options.scales;
    }

    new Chart(ctx, config);
}
</script>
@endsection
