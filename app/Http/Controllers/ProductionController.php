<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\ProductionService;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function __construct(private ProductionService $production) {}

    // Antrean produksi per cabang, filter status & tanggal
    public function index(Request $request)
    {
        $branchId = session('active_branch_id');

        $items = OrderItem::whereHas('order', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->with(['order.customer', 'service'])
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('date'), function ($q) use ($request) {
                $q->whereDate('created_at', $request->date);
            })
            ->orderBy('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('production.index', [
            'items' => $items,
            'statuses' => ProductionService::ITEM_STATUSES,
        ]);
    }

    // Ubah status item (via service, simpan histori)
    public function updateStatus(Request $request, OrderItem $item)
    {
        $data = $request->validate([
            'status' => 'required|string|in:' . implode(',', array_keys(ProductionService::ITEM_STATUSES)),
            'note' => 'nullable|string|max:255',
        ]);

        // Pastikan item milik cabang aktif
        abort_unless($item->order->branch_id == session('active_branch_id'), 403);

        $this->production->changeItemStatus($item, $data['status'], $data['note'] ?? null, auth()->id());

        return back()->with('success', 'Status item berhasil diperbarui.');
    }

    // Halaman QC: order yang semua item ready
    public function qc(Request $request)
    {
        $branchId = session('active_branch_id');

        $orders = Order::where('branch_id', $branchId)
            ->where('status', 'ready')
            ->with('customer', 'items')
            ->latest()
            ->paginate(20);

        return view('production.qc', compact('orders'));
    }

    // Penyerahan order -> completed
    public function complete(Order $order)
    {
        abort_unless($order->branch_id == session('active_branch_id'), 403);

        $this->production->completeOrder($order);

        return back()->with('success', 'Order ' . $order->order_number . ' sudah diserahkan ke pelanggan.');
    }
}
