<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    // Display listing of all reports
    public function index()
    {
        $reports = Report::where('status', 'active')->get()->groupBy('type');
        
        $reportCategories = [
            'sales' => [
                'icon' => 'fa-chart-line',
                'color' => 'bg-blue-100',
                'description' => 'Sales analytics and performance metrics'
            ],
            'inventory' => [
                'icon' => 'fa-boxes',
                'color' => 'bg-purple-100',
                'description' => 'Stock levels and inventory management'
            ],
            'financial' => [
                'icon' => 'fa-wallet',
                'color' => 'bg-green-100',
                'description' => 'Financial statements and analysis'
            ],
            'customer' => [
                'icon' => 'fa-users',
                'color' => 'bg-yellow-100',
                'description' => 'Customer insights and purchase history'
            ],
            'supplier' => [
                'icon' => 'fa-truck',
                'color' => 'bg-red-100',
                'description' => 'Supplier performance and metrics'
            ],
            'operational' => [
                'icon' => 'fa-cogs',
                'color' => 'bg-indigo-100',
                'description' => 'Employee performance and system logs'
            ],
        ];

        return view('reports.index', compact('reports', 'reportCategories'));
    }

    // Show report with filters
    public function show(Request $request, $reportSlug)
    {
        $report = Report::where('slug', $reportSlug)->first();
        
        if (!$report) {
            return redirect()->route('reports.index')->with('error', 'Report not found.');
        }

        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::now()->toDateString());

        $this->reportService->setDateRange($dateFrom, $dateTo);
        $reportData = $this->reportService->generateReport($reportSlug);

        if (!$reportData) {
            return redirect()->route('reports.index')->with('error', 'Unable to generate report.');
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($reportData);
        }

        return view('reports.show', compact('report', 'reportData', 'dateFrom', 'dateTo'));
    }

    // Generate report (AJAX endpoint)
    public function generate(Request $request)
    {
        $reportSlug = $request->get('report_slug');
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::now()->toDateString());

        $this->reportService->setDateRange($dateFrom, $dateTo);
        $reportData = $this->reportService->generateReport($reportSlug);

        if (!$reportData) {
            return response()->json(['error' => 'Unable to generate report'], 400);
        }

        return response()->json($reportData);
    }

    // Export report to CSV
    public function export(Request $request)
    {
        $reportSlug = $request->get('report_slug');
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::now()->toDateString());
        $format = $request->get('format', 'csv');

        $this->reportService->setDateRange($dateFrom, $dateTo);
        $reportData = $this->reportService->generateReport($reportSlug);

        if (!$reportData) {
            return response()->json(['error' => 'Unable to generate report'], 400);
        }

        if ($format === 'csv') {
            return $this->exportToCSV($reportSlug, $reportData);
        } elseif ($format === 'pdf') {
            return $this->exportToPDF($reportSlug, $reportData);
        }

        return response()->json(['error' => 'Invalid export format'], 400);
    }

    protected function exportToCSV($reportSlug, $reportData)
    {
        $filename = $reportSlug . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = array(
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        $data = $reportData['data'] ?? [];
        $summary = $reportData['summary'] ?? [];

        $callback = function() use ($data, $summary) {
            $file = fopen('php://output', 'w');

            // Write title
            fputcsv($file, [$reportData['title']]);
            fputcsv($file, [$reportData['period']]);
            fputcsv($file, []);

            // Write headers
            if (!empty($data) && is_array($data[0])) {
                fputcsv($file, array_keys($data[0]));

                // Write data rows
                foreach ($data as $row) {
                    fputcsv($file, $row);
                }
            }

            fputcsv($file, []);
            fputcsv($file, ['Summary']);
            foreach ($summary as $key => $value) {
                if (!is_array($value)) {
                    fputcsv($file, [ucfirst(str_replace('_', ' ', $key)), $value]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function exportToPDF($reportSlug, $reportData)
    {
        $filename = $reportSlug . '_' . date('Y-m-d_H-i-s') . '.pdf';
        
        // Simple PDF generation - can be enhanced with DomPDF
        return response()->json([
            'message' => 'PDF export coming soon',
            'filename' => $filename
        ]);
    }
}
