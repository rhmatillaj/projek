<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\LearningSession;
use App\Models\Material;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard admin.
     */
    public function admin(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data dashboard admin berhasil diambil.',
            'data' => [
                'statistics' => [
                    'total_teachers' => User::where('role', 'teacher')
                        ->where('is_active', true)
                        ->count(),

                    'total_students' => Student::count(),

                    'active_students' => Student::where('is_active', true)
                        ->count(),

                    'total_games' => Game::count(),

                    'active_games' => Game::where('is_active', true)
                        ->count(),

                    'total_materials' => Material::count(),
                    'active_materials' => Material::where('is_active', true)
                        ->count(),

                    'total_sessions' => LearningSession::count(),

                    'ongoing_sessions' => LearningSession::where(
                        'status',
                        'ongoing'
                    )->count(),
                ],

                'latest_students' => Student::with('creator:id,name')
                    ->latest()
                    ->limit(5)
                    ->get(),

                'latest_sessions' => LearningSession::with([
                    'student:id,name',
                    'teacher:id,name',
                ])
                    ->latest()
                    ->limit(5)
                    ->get(),
            ],
        ]);
    }

    /**
     * Dashboard guru.
     */
    public function teacher(Request $request): JsonResponse
    {
        $user = $request->user();

        $studentsQuery = Student::where('created_by', $user->id);

        $sessionsQuery = LearningSession::where(
            'user_id',
            $user->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard guru berhasil diambil.',
            'data' => [
                'statistics' => [
                    'total_students' => (clone $studentsQuery)->count(),

                    'active_students' => (clone $studentsQuery)
                        ->where('is_active', true)
                        ->count(),

                    'total_sessions' => (clone $sessionsQuery)->count(),

                    'ongoing_sessions' => (clone $sessionsQuery)
                        ->where('status', 'ongoing')
                        ->count(),

                    'completed_sessions' => (clone $sessionsQuery)
                        ->where('status', 'completed')
                        ->count(),

                    'total_games' => Game::where('is_active', true)
                        ->count(),

                    'total_materials' => Material::where('is_active', true)
                        ->count(),
                ],

                'latest_students' => (clone $studentsQuery)
                    ->withCount([
                        'learningSessions' => function ($query) use ($user) {
                            $query->where('user_id', $user->id);
                        },
                    ])
                    ->latest()
                    ->limit(5)
                    ->get(),

                'latest_sessions' => (clone $sessionsQuery)
                    ->with('student:id,name')
                    ->latest()
                    ->limit(5)
                    ->get(),
            ],
        ]);
    }
}
