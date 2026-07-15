<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'tenantCount' => Tenant::count(),
            'activeCount' => Tenant::where('status', true)->count(),
            'inactiveCount' => Tenant::where('status', false)->count(),
            'recentTenants' => Tenant::latest()->take(5)->get(),
        ]);
    }
}
