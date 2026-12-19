<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    // Daftar komplain
    public function index()
    {
        $branchId = session('active_branch_id');

        $complaints = Complaint::whereHas('order', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->with('order')
            ->latest()
            ->paginate(20);

        return view('complaints.index', compact('complaints'));
    }

    // Form komplain untuk order
    public function create(Order $order)
    {
        abort_unless($order->branch_id == session('active_branch_id'), 403);

        return view('complaints.create', ['order' => $order]);
    }

    // Simpan komplain (foto opsional, private storage)
    public function store(Request $request, Order $order)
    {
        abort_unless($order->branch_id == session('active_branch_id'), 403);

        $data = $request->validate([
            'description' => 'required|string',
            'item_id' => 'nullable|integer',
            // Validasi upload: MIME + ukuran, simpan di private storage
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            // Simpan di private storage (storage/app/private) — tidak bisa diakses publik
            $photoPath = $request->file('photo')->store('complaints', 'local');
        }

        Complaint::create([
            'order_id' => $order->id,
            'item_id' => $data['item_id'] ?? null,
            'description' => $data['description'],
            'status' => 'open',
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Komplain berhasil dicatat.');
    }
}
