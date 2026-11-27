<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Business;
use App\Models\Payment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'businesses' => Business::count(),
            'active' => Business::where('status', 'active')->count(),
            'customers' => User::role('customer')->count(),
            'bookings' => Booking::withoutGlobalScopes()->count(),
            'revenue' => Payment::withoutGlobalScopes()->where('status', 'paid')->where('type', '!=', 'refund')->sum('amount'),
        ];

        $signups = Business::with('owner')->latest()->take(8)->get();

        $trend = Business::selectRaw('DATE(created_at) as d, count(*) as c')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('d')->orderBy('d')->pluck('c', 'd');

        return view('admin.dashboard', compact('stats', 'signups', 'trend'));
    }
}
