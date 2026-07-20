<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['role', 'modul', 'tanggal']);

        $logs = ActivityLog::with('user')
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['modul'] ?? null, fn ($query, $modul) => $query->where('modul', $modul))
            ->when($filters['tanggal'] ?? null, fn ($query, $tanggal) => $query->whereDate('created_at', $tanggal))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $modulOptions = ActivityLog::query()
            ->whereNotNull('modul')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        return view('admin.activity-logs.index', compact('logs', 'filters', 'modulOptions'));
    }
}
