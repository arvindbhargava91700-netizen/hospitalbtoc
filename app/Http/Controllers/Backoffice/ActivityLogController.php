<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $actorType = trim((string) $request->query('actor_type', ''));
        $action = trim((string) $request->query('action', ''));
        $module = trim((string) $request->query('module', ''));
        $date = trim((string) $request->query('date', ''));
        $perPage = (int) $request->query('per_page', 15);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $logs = ActivityLog::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('actor_name', 'like', "%{$search}%")
                        ->orWhere('actor_email', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhere('browser', 'like', "%{$search}%")
                        ->orWhere('module', 'like', "%{$search}%");
                });
            })
            ->when($actorType !== '', fn ($q) => $q->where('actor_type', $actorType))
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->when($module !== '', fn ($q) => $q->where('module', $module))
            ->when($date !== '', fn ($q) => $q->whereDate('created_at', $date))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('backoffice.activity-logs.index', compact(
            'logs',
            'modules',
            'actions',
            'search',
            'actorType',
            'action',
            'module',
            'date',
            'perPage'
        ));
    }

    public function destroy(ActivityLog $activityLog): RedirectResponse
    {
        $activityLog->delete();

        return redirect()->route('backoffice.activity_logs.index')
            ->with('success', 'Activity log entry deleted.');
    }

    public function clearAll(): RedirectResponse
    {
        ActivityLog::truncate();

        return redirect()->route('backoffice.activity_logs.index')
            ->with('success', 'All activity logs cleared.');
    }
}
