<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Daftar + cari layanan
    public function index(Request $request)
    {
        $services = Service::search($request->query('q'))
            ->with('category')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.form', [
            'service' => new Service(),
            'categories' => ServiceCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateService($request);

        Service::create($data);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('services.form', [
            'service' => $service,
            'categories' => ServiceCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validateService($request, $service);

        $service->update($data);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    private function validateService(Request $request, ?Service $service = null): array
    {
        return $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'code' => ['required', 'string', 'max:30', 'unique:services,code' . ($service?->getKey() ? ',' . $service->getKey() : '')],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'in:kg,pcs,m2,pasang,lembar'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'minimum_quantity' => ['required', 'numeric', 'min:0.01'],
            'quantity_step' => ['required', 'numeric', 'min:0.01'],
            'estimated_hours' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);
    }
}
