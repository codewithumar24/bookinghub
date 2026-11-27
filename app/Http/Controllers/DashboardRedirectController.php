<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return match (true) {
            $user->isSuperAdmin() => redirect()->route('admin.dashboard'),
            $user->isBusinessOwner() => redirect()->route('business.dashboard'),
            $user->isStaff() => redirect()->route('staff.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
