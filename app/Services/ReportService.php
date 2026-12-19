<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function __construct(private BranchContext $branchContext) {}

    /**
     * Dashboard cabang: order hari ini, dalam proses, siap diambil, omzet hari ini.
     */
    public function branchDashboard(int $branchId): array
    {
        $today = now()->toDateString();

        $ordersToday = Order::where('branch_id', $branchId)
            ->whereDate('received_at', $today)->count();

        $inProcess = Order::where('branch_id', $branchId)
            ->where('status', 'process')->count();

        $ready = Order::where('branch_id', $branchId)
            ->where('status', 'ready')->count();

        $omzetToday = Payment::where('branch_id', $branchId)
            ->whereDate('paid_at', $today)->sum('amount');

        return compact('ordersToday', 'inProcess', 'ready', 'omzetToday');
    }

    /**
     * Dashboard owner: konsolidasi semua cabang, perbandingan omzet, order belum lunas.
     */
    public function ownerDashboard(): array
    {
        $today = now()->toDateString();

        $omzetPerCabang = Payment::whereDate('paid_at', $today)
            ->join('branches', 'branches.id', '=', 'payments.branch_id')
            ->groupBy('branches.id', 'branches.name')
            ->select('branches.name', DB::raw('SUM(payments.amount) as total'))
            ->orderByDesc('total')
            ->get();

        $totalOmzet = $omzetPerCabang->sum('total');

        $belumLunas = Order::where('payment_status', '!=', 'paid')->count();

        return compact('omzetPerCabang', 'totalOmzet', 'belumLunas');
    }

    /**
     * Laporan penjualan harian/mingguan/bulanan. Branch scope diterapkan.
     */
    public function sales(string $period, ?string $start, ?string $end)
    {
        $query = Payment::query();

        // Branch scope: owner semua, non-owner hanya cabangnya
        $query = $this->branchContext->scope($query);

        if ($period === 'daily') {
            $query->whereDate('paid_at', $start ?? now()->toDateString());
        } elseif ($period === 'weekly') {
            $query->whereBetween('paid_at', [$start, $end]);
        } elseif ($period === 'monthly') {
            $query->whereYear('paid_at', date('Y', strtotime($start ?? now())))
                  ->whereMonth('paid_at', date('m', strtotime($start ?? now())));
        }

        return $query->join('branches', 'branches.id', '=', 'payments.branch_id')
            ->groupBy('branches.id', 'branches.name')
            ->select('branches.name', DB::raw('SUM(payments.amount) as total'), DB::raw('COUNT(payments.id) as count'))
            ->get();
    }

    /**
     * Laporan penjualan per layanan.
     */
    public function byService()
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->when(!auth()->user()?->isOwner(), function ($q) {
                $q->whereIn('orders.branch_id', auth()->user()->branches()->pluck('branches.id'));
            })
            ->groupBy('order_items.service_name_snapshot')
            ->select('order_items.service_name_snapshot as service', DB::raw('SUM(order_items.subtotal) as total'), DB::raw('SUM(order_items.quantity) as qty'))
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Laporan penjualan per cabang.
     */
    public function byBranch()
    {
        return Payment::query()
            ->join('branches', 'branches.id', '=', 'payments.branch_id')
            ->groupBy('branches.id', 'branches.name')
            ->select('branches.name', DB::raw('SUM(payments.amount) as total'))
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Laporan pembayaran per metode.
     */
    public function byMethod()
    {
        $query = Payment::query();
        $query = $this->branchContext->scope($query);

        return $query->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
            ->groupBy('payment_methods.id', 'payment_methods.name')
            ->select('payment_methods.name', DB::raw('SUM(payments.amount) as total'))
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Daftar order belum lunas / piutang sederhana.
     */
    public function unpaidOrders()
    {
        $query = Order::where('payment_status', '!=', 'paid')->with('customer');
        return $this->branchContext->scope($query)->get();
    }
}
