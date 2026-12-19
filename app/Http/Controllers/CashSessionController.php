<?php

namespace App\Http\Controllers;

use App\Models\CashSession;
use App\Models\Payment;
use Illuminate\Http\Request;

class CashSessionController extends Controller
{
    // Daftar sesi kas cabang
    public function index()
    {
        $branchId = session('active_branch_id');

        $sessions = CashSession::where('branch_id', $branchId)
            ->with('kasir')
            ->latest()
            ->paginate(20);

        return view('cash-sessions.index', compact('sessions'));
    }

    // Buka kas (kas awal)
    public function open(Request $request)
    {
        $data = $request->validate([
            'kas_awal' => 'required|numeric|min:0',
        ]);

        CashSession::create([
            'branch_id' => session('active_branch_id'),
            'kasir_id' => auth()->id(),
            'buka' => now(),
            'kas_awal' => $data['kas_awal'],
            'status' => 'open',
        ]);

        return back()->with('success', 'Kas berhasil dibuka.');
    }

    // Tutup kas: hitung kas sistem (penerimaan tunai), bandingkan kas fisik, catat selisih
    public function close(Request $request, CashSession $session)
    {
        $data = $request->validate([
            'kas_fisik' => 'required|numeric|min:0',
        ]);

        // Total penerimaan tunai pada sesi ini (metode cash)
        $cashMethodIds = \App\Models\PaymentMethod::where('type', 'cash')->pluck('id');
        $kasSistem = Payment::where('branch_id', $session->branch_id)
            ->whereBetween('paid_at', [$session->buka, now()])
            ->whereIn('payment_method_id', $cashMethodIds)
            ->sum('amount');

        $session->update([
            'tutup' => now(),
            'kas_sistem' => $kasSistem,
            'kas_fisik' => $data['kas_fisik'],
            'selisih' => $data['kas_fisik'] - $kasSistem,
            'status' => 'closed',
        ]);

        return back()->with('success', 'Kas berhasil ditutup. Selisih tercatat.');
    }
}
