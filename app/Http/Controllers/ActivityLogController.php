<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan daftar aktivitas.
     * Admin dapat melihat semua aktivitas.
     * Guru hanya dapat melihat aktivitas miliknya.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'action' => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = ActivityLog::with('user:id,name,email')
            ->latest('created_at');

        if ($user->role === 'teacher') {
            $query->where('user_id', $user->id);
        }

        if ($user->role === 'admin' && !empty($validated['user_id'])) {
            $query->where('user_id', $validated['user_id']);
        }

        if (!empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }

        if (!empty($validated['from'])) {
            $query->whereDate('created_at', '>=', $validated['from']);
        }

        if (!empty($validated['to'])) {
            $query->whereDate('created_at', '<=', $validated['to']);
        }

        $logs = $query->paginate($validated['per_page'] ?? 15);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat aktivitas berhasil diambil.',
            'data' => $logs,
        ]);
    }

    /**
     * Menampilkan detail satu aktivitas.
     */
    public function show(Request $request, ActivityLog $activityLog): JsonResponse
    {
        $user = $request->user();

        if (
            $user->role === 'teacher' &&
            $activityLog->user_id !== $user->id
        ) {
            abort(403, 'Kamu tidak memiliki akses ke aktivitas ini.');
        }

        $activityLog->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'message' => 'Detail aktivitas berhasil diambil.',
            'data' => $activityLog,
        ]);
    }
}
