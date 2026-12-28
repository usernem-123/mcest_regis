<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use Inertia\Inertia;

class BackupController extends Controller
{
    public function backup()
{
    $disk = Storage::disk('local');

    $files = collect($disk->files('backups'))
        ->map(fn ($file) => [
            'filename' => basename($file),
            'size' => $disk->size($file),
            'created_at' => date(
                'Y-m-d H:i:s',
                $disk->lastModified($file)
            ),
        ])
        ->sortByDesc('created_at')
        ->values();

    return Inertia::render('SuperAdmin/Backup/Index', [
        'backups' => $files,
    ]);
}

public function createBackup(Request $request)
{
    $db = config('database.connections.pgsql');

    $disk = Storage::disk('local');

    $disk->makeDirectory('backups');

    $filename = 'mcest_registrar_' .
        now()->format('Ymd_His') . '_' .
        Str::random(6) . '.dump';

    $path = $disk->path('backups/' . $filename);

    try {
        $result = Process::env([
            'PGPASSWORD' => (string) $db['password'],
        ])
            ->timeout(600)
            ->run([
                'pg_dump',
                '--format=custom',
                '--no-owner',
                '--no-acl',
                '--host=' . $db['host'],
                '--port=' . $db['port'],
                '--username=' . $db['username'],
                '--dbname=' . $db['database'],
                '--file=' . $path,
            ]);

        if (! $result->successful()) {
            throw new \RuntimeException(
                'pg_dump failed: ' . $result->errorOutput()
            );
        }

        if (! file_exists($path) || filesize($path) === 0) {
            throw new \RuntimeException('Backup file is empty.');
        }

        $this->recordBackupLog(
            $request,
            'CREATE_BACKUP',
            'SUCCESS',
            'Database backup created.',
            ['filename' => $filename]
        );

        return back()->with('success', 'Backup created successfully.');

    } catch (Throwable $e) {

        if (file_exists($path)) {
            unlink($path);
        }

        $this->recordBackupLog(
            $request,
            'CREATE_BACKUP',
            'FAILED',
            'Database backup failed.',
            ['error' => $e->getMessage()]
        );

        report($e);

        return back()->withErrors([
            'backup' => 'Backup failed. Check the Laravel logs.',
        ]);
    }
}

public function downloadBackup(string $filename)
{
    abort_unless(
        preg_match('/\Amcest_registrar_[a-zA-Z0-9_]+\.dump\z/', $filename),
        404
    );

    $path = 'backups/' . $filename;

    abort_unless(
        Storage::disk('local')->exists($path),
        404
    );

    return Storage::disk('local')->download($path);
}

public function deleteBackup(Request $request, string $filename)
{
    abort_unless(
        preg_match('/\Amcest_registrar_[a-zA-Z0-9_]+\.dump\z/', $filename),
        404
    );

    $path = 'backups/' . $filename;

    abort_unless(
        Storage::disk('local')->exists($path),
        404
    );

    Storage::disk('local')->delete($path);

    $this->recordBackupLog(
        $request,
        'DELETE_BACKUP',
        'SUCCESS',
        'Database backup deleted.',
        ['filename' => $filename]
    );

    return back()->with('success', 'Backup deleted successfully.');
}

private function recordBackupLog(
    Request $request,
    string $action,
    string $status,
    string $description,
    array $metadata = []
): void {
    SystemLog::create([
        'user_id' => $request->user()->id,
        'log_type' => 'BACKUP',
        'action' => $action,
        'description' => $description,
        'status' => $status,
        'metadata' => $metadata,
        'ip_address' => $request->ip(),
        'created_at' => now(),
    ]);
}
}
