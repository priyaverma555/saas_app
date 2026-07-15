<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $userId = Auth::id();

        return view('tenant.dashboard', [
            'taskCount' => Task::where('user_id', $userId)->count(),
            'pendingCount' => Task::where('user_id', $userId)->where('status', 'pending')->count(),
            'inProgressCount' => Task::where('user_id', $userId)->where('status', 'in_progress')->count(),
            'completedCount' => Task::where('user_id', $userId)->where('status', 'completed')->count(),
            'recentTasks' => Task::where('user_id', $userId)->latest()->take(5)->get(),
        ]);
    }
}
