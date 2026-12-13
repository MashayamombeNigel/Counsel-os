<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Matter;
use App\Models\Task;
use App\Services\AttentionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AttentionService $attention): View
    {
        $today = now()->startOfDay();

        return view('dashboard', [
            'attention' => $attention->items(),
            'matters' => Matter::query()
                ->with('client:id,name')
                ->where('status', '!=', 'closed')
                ->withCount([
                    'documents',
                    'tasks as open_tasks_count' => fn ($q) => $q->where('status', '!=', 'done'),
                ])
                ->latest('updated_at')
                ->get(),
            // Open tasks beyond the attention window, so nothing scheduled is invisible.
            'later' => Task::query()
                ->with('matter:id,title')
                ->where('status', '!=', 'done')
                ->where(fn ($q) => $q->whereNull('due_date')->orWhereDate('due_date', '>', $today->copy()->addDays(14)))
                ->whereHas('matter', fn ($q) => $q->where('status', '!=', 'closed'))
                ->orderByRaw('due_date is null, due_date')
                ->limit(6)
                ->get(),
            'recentActivity' => ActivityLog::with('matter:id,title')->latest()->limit(6)->get(),
        ]);
    }
}
