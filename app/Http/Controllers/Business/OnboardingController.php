<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\WorkingHour;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        $business = $request->user()->currentBusiness();
        $categories = Category::orderBy('sort_order')->get();

        return view('business.onboarding', compact('business', 'categories'));
    }

    public function store(Request $request)
    {
        $business = $request->user()->currentBusiness();
        abort_if($business === null, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:2'],
            'address' => ['nullable', 'string', 'max:255'],
            'timezone' => ['required', 'timezone'],
            'currency' => ['required', 'string', 'size:3'],
            'brand_color' => ['nullable', 'string', 'max:9'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'open_days' => ['required', 'array', 'min:1'],
            'open_days.*' => ['integer', 'between:0,6'],
        ]);

        $business->update([
            'name' => $data['name'],
            'slug' => Business::uniqueSlug($data['name']),
            'category_id' => $data['category_id'] ?? null,
            'description' => $data['description'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $data['country'] ?? null,
            'address' => $data['address'] ?? null,
            'timezone' => $data['timezone'],
            'currency' => strtoupper($data['currency']),
            'status' => 'active',
            'settings' => array_merge($business->settings ?? [], [
                'brand_color' => $data['brand_color'] ?? '#4f46e5',
                'gateways' => ['manual'],
                'slot_granularity' => 15,
            ]),
        ]);

        // Seed working hours for the whole week.
        for ($day = 0; $day <= 6; $day++) {
            $open = in_array($day, $data['open_days'], true);
            WorkingHour::updateOrCreate(
                ['owner_type' => Business::class, 'owner_id' => $business->id, 'day_of_week' => $day],
                [
                    'is_closed' => ! $open,
                    'start_time' => $open ? $data['open_time'] : null,
                    'end_time' => $open ? $data['close_time'] : null,
                ]
            );
        }

        return redirect()->route('business.dashboard')
            ->with('status', 'Your business is live! Add your services next.');
    }
}
