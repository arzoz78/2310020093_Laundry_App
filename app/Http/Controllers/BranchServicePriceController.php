<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use Illuminate\Http\Request;

class BranchServicePriceController extends Controller
{
    // Daftar harga per cabang
    public function index(Request $request)
    {
        $prices = BranchServicePrice::with(['branch', 'service'])
            ->when($request->query('branch_id'), function ($q) use ($request) {
                $q->where('branch_id', $request->query('branch_id'));
            })
            ->orderByDesc('effective_from')
            ->paginate(10)
            ->withQueryString();

        $branches = Branch::orderBy('name')->get();

        return view('branch-prices.index', compact('prices', 'branches'));
    }

    public function create()
    {
        return view('branch-prices.form', [
            'price' => new BranchServicePrice(),
            'branches' => Branch::where('is_active', true)->orderBy('name')->get(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePrice($request);

        BranchServicePrice::create($data);

        return redirect()->route('branch-prices.index')->with('success', 'Harga cabang berhasil ditambahkan.');
    }

    public function edit(BranchServicePrice $branch_price)
    {
        return view('branch-prices.form', [
            'price' => $branch_price,
            'branches' => Branch::where('is_active', true)->orderBy('name')->get(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, BranchServicePrice $branch_price)
    {
        $data = $this->validatePrice($request, $branch_price);

        $branch_price->update($data);

        return redirect()->route('branch-prices.index')->with('success', 'Harga cabang berhasil diperbarui.');
    }

    public function destroy(BranchServicePrice $branch_price)
    {
        $branch_price->delete();

        return redirect()->route('branch-prices.index')->with('success', 'Harga cabang berhasil dihapus.');
    }

    private function validatePrice(Request $request, ?BranchServicePrice $price = null): array
    {
        return $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'service_id' => ['required', 'exists:services,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'effective_from' => ['required', 'date'],
            'effective_until' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);
    }
}
