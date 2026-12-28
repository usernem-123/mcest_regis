<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\SystemLog;


class SystemLogController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'log_type' => ['nullable', 'in:AUDIT,BACKUP'],
            'status' => ['nullable', 'in:SUCCESS,FAILED'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $logs = SystemLog::with('user')
            ->when($validated['log_type'] ?? null, function ($query, $type) {
                $query->where('log_type', $type);
            })
            ->when($validated['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('action', 'ILIKE', "%{$search}%")
                        ->orWhere('description', 'ILIKE', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('SuperAdmin/SystemLogs/Index', [
            'logs' => $logs,
            'filters' => $validated,
        ]);
    }
}
