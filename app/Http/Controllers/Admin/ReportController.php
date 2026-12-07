<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $report = $this->report($request);

        return view('admin.reports.index', [
            'report' => $report,
            'totals' => $report->totals(),
            'daily' => $report->daily(),
            'topProducts' => $report->topProducts(10),
            'byCategory' => $report->byCategory(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $report = $this->report($request);
        $filename = 'nuvora-sales-'.$report->from->toDateString().'-to-'.$report->to->toDateString().'.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['date', 'orders', 'revenue_idr']);
            foreach ($report->daily() as $day) {
                fputcsv($out, [$day['date'], $day['orders'], $day['revenue']]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function report(Request $request): SalesReport
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from', 'before_or_equal:today'],
        ]);

        if (empty($data['from']) || empty($data['to'])) {
            return SalesReport::lastDays(30);
        }

        $from = CarbonImmutable::parse($data['from'])->startOfDay();
        $to = CarbonImmutable::parse($data['to'])->endOfDay();

        // Keep reports to one year so the daily table stays readable.
        if ($from->diffInDays($to) > 366) {
            $from = $to->subDays(365)->startOfDay();
        }

        return new SalesReport($from, $to);
    }
}
