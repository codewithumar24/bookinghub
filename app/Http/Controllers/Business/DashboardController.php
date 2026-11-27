<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Tenant scope is active here (EnsureTenantScope middleware).
        $today = Booking::whereDate('starts_at', today())
            ->with(['service', 'staff', 'customer'])
            ->orderBy('starts_at')
            ->get();

        $upcoming = Booking::upcoming()->count();

        $revenueThisMonth = Payment::where('status', 'paid')
            ->where('type', '!=', 'refund')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $topServices = Booking::selectRaw('service_id, count(*) as total')
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->with('service:id,name')
            ->take(5)
            ->get();

        // Last 14 days booking counts for the chart.
        $trend = Booking::selectRaw('DATE(starts_at) as d, count(*) as c')
            ->where('starts_at', '>=', now()->subDays(14))
            ->groupBy('d')->orderBy('d')->pluck('c', 'd');

        return view('business.dashboard', compact('today', 'upcoming', 'revenueThisMonth', 'topServices', 'trend'));
    }
}
