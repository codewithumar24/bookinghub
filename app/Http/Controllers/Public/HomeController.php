<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\Plan;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->get();

        $featured = Business::query()
            ->where('status', 'active')
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)])
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'businesses' => Business::where('status', 'active')->count(),
            'bookings' => \App\Models\Booking::withoutGlobalScopes()->count(),
            'cities' => Business::whereNotNull('city')->distinct('city')->count('city'),
        ];

        return view('public.home', compact('categories', 'featured', 'stats'));
    }

    public function pricing()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();

        return view('public.pricing', compact('plans'));
    }
}
