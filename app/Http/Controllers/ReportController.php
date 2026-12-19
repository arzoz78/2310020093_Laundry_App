<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $report) {}

    // Dashboard (cabang / owner)
    public function dashboard()
    {
        $user = auth()->user();
        $branchId = session('active_branch_id');

        if ($user->isOwner()) {
            $data = $this->report->ownerDashboard();
            return view('reports.dashboard-owner', $data);
        }

        $data = $this->report->branchDashboard($branchId);
        return view('reports.dashboard-branch', array_merge($data, ['branchId' => $branchId]));
    }

    // Halaman laporan (filter tanggal)
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        $start = $request->get('start');
        $end = $request->get('end');

        $sales = $this->report->sales($period, $start, $end);

        return view('reports.index', [
            'sales' => $sales,
            'byService' => $this->report->byService(),
            'byBranch' => $this->report->byBranch(),
            'byMethod' => $this->report->byMethod(),
            'unpaid' => $this->report->unpaidOrders(),
            'period' => $period,
            'start' => $start,
            'end' => $end,
        ]);
    }

    // Ekspor CSV sederhana
    public function export(Request $request)
    {
        $rows = $this->report->sales(
            $request->get('period', 'daily'),
            $request->get('start'),
            $request->get('end')
        );

        $filename = 'laporan-penjualan-' . now()->format('Ymd-His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, ['Cabang', 'Total', 'Jumlah Transaksi']);
        foreach ($rows as $row) {
            fputcsv($handle, [$row->name, $row->total, $row->count]);
        }

        fclose($handle);
        exit;
    }
}
