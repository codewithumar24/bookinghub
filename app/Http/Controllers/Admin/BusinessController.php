<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        $businesses = Business::with(['owner', 'category', 'plan'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.businesses.index', compact('businesses'));
    }

    public function updateStatus(Request $request, Business $business)
    {
        $request->validate(['status' => ['required', 'in:pending,active,suspended']]);
        $business->update(['status' => $request->status]);

        return back()->with('status', "Business marked {$request->status}.");
    }

    /** Impersonate a business owner for support / debugging. */
    public function impersonate(Request $request, Business $business)
    {
        session(['impersonator_id' => $request->user()->id]);
        Auth::login($business->owner);

        return redirect()->route('business.dashboard')
            ->with('status', "You are now impersonating {$business->name}.");
    }

    public function stopImpersonating(Request $request)
    {
        if ($adminId = session('impersonator_id')) {
            Auth::loginUsingId($adminId);
            session()->forget('impersonator_id');
        }

        return redirect()->route('admin.businesses.index');
    }
}
