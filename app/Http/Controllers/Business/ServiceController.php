<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('bookings')->orderBy('sort_order')->paginate(15);

        return view('business.services.index', compact('services'));
    }

    public function create()
    {
        return view('business.services.form', ['service' => new Service]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Service::create($data);

        return redirect()->route('business.services.index')->with('status', 'Service created.');
    }

    public function edit(Service $service)
    {
        return view('business.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return redirect()->route('business.services.index')->with('status', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return back()->with('status', 'Service removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration_min' => ['required', 'integer', 'min:5', 'max:1440'],
            'price' => ['required', 'numeric', 'min:0'],
            'deposit' => ['nullable', 'numeric', 'min:0'],
            'buffer_before' => ['nullable', 'integer', 'min:0', 'max:240'],
            'buffer_after' => ['nullable', 'integer', 'min:0', 'max:240'],
            'max_per_day' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Money is stored as integer minor units to avoid float rounding.
        $data['price'] = (int) round(((float) $data['price']) * 100);
        $data['deposit'] = (int) round(((float) ($data['deposit'] ?? 0)) * 100);
        $data['buffer_before'] = (int) ($data['buffer_before'] ?? 0);
        $data['buffer_after'] = (int) ($data['buffer_after'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
