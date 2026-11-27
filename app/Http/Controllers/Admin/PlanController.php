<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('sort_order')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'interval' => ['required', 'in:month,year'],
            'max_staff' => ['nullable', 'integer'],
            'max_bookings' => ['nullable', 'integer'],
            'sms_quota' => ['nullable', 'integer'],
            'branding_removed' => ['nullable', 'boolean'],
        ]);

        Plan::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'price' => (int) round($data['price'] * 100),
            'interval' => $data['interval'],
            'features' => [
                'max_staff' => $data['max_staff'] ?? null,
                'max_bookings' => $data['max_bookings'] ?? null,
                'sms_quota' => $data['sms_quota'] ?? 0,
                'branding_removed' => $request->boolean('branding_removed'),
            ],
        ]);

        return back()->with('status', 'Plan created.');
    }
}
