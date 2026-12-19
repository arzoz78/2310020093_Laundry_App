<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Services\OrderNumberGenerator;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(
        private PricingService $pricing,
        private OrderNumberGenerator $orderNumber,
    ) {}

    // Daftar order cabang aktif
    public function index(Request $request)
    {
        $branchId = session('active_branch_id');

        $orders = Order::where('branch_id', $branchId)
            ->with('customer')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('order_number', 'like', "%{$request->search}%")
                        ->orWhereHas('customer', function ($c) use ($request) {
                            $c->where('name', 'like', "%{$request->search}%")
                              ->orWhere('phone', 'like', "%{$request->search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    // Form order baru
    public function create()
    {
        $branchId = session('active_branch_id');
        abort_if(!$branchId, 403, 'Cabang aktif belum ditentukan.');

        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        // Layanan aktif + harga per layanan di cabang ini (disiapkan jadi array untuk JS)
        $servicesData = Service::where('is_active', true)->with('category')->get()
            ->map(function ($s) use ($branchId) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'unit' => $s->unit,
                    'price' => $this->pricing->priceFor((int) $branchId, $s->id),
                ];
            })->values()->all();

        return view('orders.create', compact('customers', 'servicesData'));
    }

    // Simpan order + item dalam transaction
    public function store(Request $request)
    {
        $branchId = session('active_branch_id');

        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.item_notes' => 'nullable|string|max:255',
        ]);

        // Validasi tambahan: layanan harus aktif & qty tidak negatif
        foreach ($data['items'] as $item) {
            $service = Service::find($item['service_id']);
            if (!$service || !$service->is_active) {
                return back()->withErrors(['items' => 'Layanan tidak aktif / tidak tersedia.'])->withInput();
            }
            if ($item['quantity'] <= 0) {
                return back()->withErrors(['items' => 'Jumlah/berat harus lebih dari nol.'])->withInput();
            }
        }

        $order = DB::transaction(function () use ($data, $branchId) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($data['items'] as $item) {
                $service = Service::find($item['service_id']);
                $unitPrice = $this->pricing->priceFor($branchId, $service->id);
                $lineSubtotal = $unitPrice * $item['quantity'];
                $subtotal += $lineSubtotal;

                $preparedItems[] = [
                    'service_id' => $service->id,
                    'service_name_snapshot' => $service->name,
                    'unit_snapshot' => $service->unit,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'discount_amount' => 0,
                    'additional_fee' => 0,
                    'subtotal' => $lineSubtotal,
                    'status' => 'received',
                    'item_notes' => $item['item_notes'] ?? null,
                ];
            }

            $order = Order::create([
                'branch_id' => $branchId,
                'customer_id' => $data['customer_id'],
                'order_number' => $this->orderNumber->generate($branchId),
                'received_at' => now(),
                'estimated_completion_at' => now()->addDay(),
                'status' => 'received',
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'additional_fee' => 0,
                'tax_amount' => 0,
                'total_amount' => $subtotal,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($preparedItems as $pi) {
                $order->items()->create($pi);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order berhasil dibuat dengan nomor ' . $order->order_number);
    }

    // Detail order
    public function show(Order $order)
    {
        $this->authorizeBranch($order);
        $order->load('customer', 'items.service', 'branch', 'creator');

        return view('orders.show', compact('order'));
    }

    // Cetak nota 58mm
    public function print(Order $order)
    {
        $this->authorizeBranch($order);
        $order->load('customer', 'items.service', 'branch', 'creator');

        return view('orders.print', compact('order'));
    }

    // Pastikan order milik cabang aktif
    private function authorizeBranch(Order $order): void
    {
        abort_unless($order->branch_id == session('active_branch_id'), 403);
    }
}
