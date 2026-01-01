@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Reports</h1>
        <p class="text-gray-600">Comprehensive analytics and business intelligence for your POS system</p>
    </div>

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    <!-- Report Categories -->
    @forelse($reports as $type => $typeReports)
        <div class="mb-10">
            <div class="flex items-center mb-4">
                <i class="fas {{ $reportCategories[$type]['icon'] ?? 'fa-chart-bar' }} text-2xl mr-3"></i>
                <h2 class="text-2xl font-bold capitalize">{{ str_replace('_', ' ', $type) }} Reports</h2>
            </div>
            <p class="text-gray-600 mb-6">{{ $reportCategories[$type]['description'] ?? '' }}</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($typeReports as $report)
                    <a href="{{ route('reports.show', $report->slug) }}" class="group">
                        <div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-lg transition-shadow h-full">
                            <div class="flex items-start mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600">
                                        {{ $report->name }}
                                    </h3>
                                </div>
                                <i class="fas {{ $report->icon }} text-2xl text-gray-400 group-hover:text-blue-600"></i>
                            </div>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                {{ $report->description }}
                            </p>
                            <div class="pt-4 border-t border-gray-100">
                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                    {{ ucfirst($report->category) }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-gray-50 rounded-lg border border-gray-200 p-12 text-center">
            <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">No reports available yet.</p>
        </div>
    @endforelse

    <!-- Quick Stats -->
    <div class="mt-12 bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-bold mb-4">Quick Stats</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 p-4 rounded">
                <p class="text-gray-600 text-sm">Total Reports</p>
                <p class="text-2xl font-bold text-blue-600">{{ $reports->reduce(fn($c, $items) => $c + count($items), 0) }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded">
                <p class="text-gray-600 text-sm">Report Categories</p>
                <p class="text-2xl font-bold text-green-600">{{ count($reports) }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded">
                <p class="text-gray-600 text-sm">Last Generated</p>
                <p class="text-sm font-semibold text-purple-600">Today</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded">
                <p class="text-gray-600 text-sm">Export Formats</p>
                <p class="text-2xl font-bold text-yellow-600">CSV, PDF</p>
            </div>
        </div>
    </div>
</div>
@endsection
