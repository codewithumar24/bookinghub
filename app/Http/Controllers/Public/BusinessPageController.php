<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Business;

class BusinessPageController extends Controller
{
    public function show(Business $business)
    {
        abort_unless($business->status === 'active', 404);

        $business->load([
            'category',
            'services' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'),
            'staff',
        ]);

        $reviews = $business->reviews()
            ->where('is_approved', true)
            ->with('customer:id,name,avatar')
            ->latest()
            ->take(8)
            ->get();

        return view('public.business-page', [
            'business' => $business,
            'reviews' => $reviews,
            'rating' => $business->averageRating(),
            'reviewsCount' => $business->reviewsCount(),
        ]);
    }
}
