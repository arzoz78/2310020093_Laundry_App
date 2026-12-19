<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    // Daftar pembayaran (filter tanggal)
    public function index(Request $request)
    {
        $branchId = session('active_branch_id');

        $payments = Payment::where('branch_id', $branchId)
            ->with(['order.customer', 'method', 'receiver'])
            ->when($request->filled('date'), function ($q) use ($request) {
                $q->whereDate('paid_at', $request->date);
            })
            ->latest('paid_at')
            ->paginate(20)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    // Form pembayaran untuk order tertentu
    public function create(Order $order)
    {
        abort_unless($order->branch_id == session('active_branch_id'), 403);

        $order->load('customer', 'items');
        $methods = PaymentMethod::where('is_active', true)->get();
        $totalPaid = $order->payments()->sum('amount');
        $sisa = $order->total_amount - $totalPaid;

        return view('payments.create', [
            'order' => $order,
            'methods' => $methods,
            'totalPaid' => $totalPaid,
            'sisa' => $sisa,
        ]);
    }

    // Simpan pembayaran (DP / pelunasan)
    public function store(Request $request, Order $order)
    {
        abort_unless($order->branch_id == session('active_branch_id'), 403);

        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'reference_number' => 'nullable|string|max:100',
        ]);

        // Idempotency key dibuat per-request (form kirim token unik)
        $idempotencyKey = $request->input('idempotency_key')
            ?: (string) \Illuminate\Support\Str::uuid();

        $this->paymentService->pay([
            'order_id' => $order->id,
            'payment_method_id' => $data['payment_method_id'],
            'amount' => $data['amount'],
            'reference_number' => $data['reference_number'] ?? null,
            'received_by' => auth()->id(),
            'idempotency_key' => $idempotencyKey,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }
}
