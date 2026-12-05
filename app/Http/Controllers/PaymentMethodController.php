<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    // Daftar + cari metode bayar (bisa by kode atau nama)
    public function index(Request $request)
    {
        $paymentMethods = PaymentMethod::search($request->query('q'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('payment-methods.form', ['paymentMethod' => new PaymentMethod()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:payment_methods,code'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:cash,qris,transfer,ewallet'],
            'is_active' => ['boolean'],
        ]);

        PaymentMethod::create($data);

        return redirect()->route('payment-methods.index')->with('success', 'Metode bayar berhasil ditambahkan.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.form', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:payment_methods,code,' . $paymentMethod->id],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:cash,qris,transfer,ewallet'],
            'is_active' => ['boolean'],
        ]);

        $paymentMethod->update($data);

        return redirect()->route('payment-methods.index')->with('success', 'Metode bayar berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')->with('success', 'Metode bayar berhasil dihapus.');
    }
}
