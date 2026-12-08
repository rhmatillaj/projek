<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Memvalidasi filter tanggal laporan.
     */
    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'from' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'to' => [
                'sometimes',
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:from',
            ],
        ]);
    }

    /**
     * Membatasi data guru hanya pada sesi miliknya.
     */
    private function applyTeacherScope($query, Request $request): void
    {
        if ($request->user()->role === 'teacher') {
            $query->where(
                'ls.user_id',
                $request->user()->id
            );
        }
    }

    /**
     * Filter tanggal berdasarkan waktu sesi.
     */
    private function applySessionDateFilter(
        $query,
        array $filters
    ): void {
        if (!empty($filters['from'])) {
            $query->whereDate('ls.started_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('ls.started_at', '<=', $filters['to']);
        }
    }

    /**
     * Ringkasan laporan pembelajaran.
     */
    public function overview(Request $request): JsonResponse
    {
        $filters = $this->validateFilters($request);

        $sessionQuery = DB::table('learning_sessions as ls');

        $this->applyTeacherScope($sessionQuery, $request);
        $this->applySessionDateFilter($sessionQuery, $filters);

        $totalSessions = (clone $sessionQuery)->count();

        $totalStudents = DB::table('students')
            ->when(
                $request->user()->role === 'teacher',
                fn($query) => $query->where(
                    'created_by',
                    $request->user()->id
                )
            )
            ->count();

        $resultQuery = DB::table('learning_results as lr')
            ->join(
                'session_games as sg',
                'lr.session_game_id',
                '=',
                'sg.id'
            )
            ->join(
                'learning_sessions as ls',
                'sg.session_id',
                '=',
                'ls.id'
            );

        $this->applyTeacherScope($resultQuery, $request);
        $this->applySessionDateFilter($resultQuery, $filters);

        $totalResults = (clone $resultQuery)->count();

        $responseSummary = (clone $resultQuery)
            ->select('lr.response', DB::raw('COUNT(*) as total'))
            ->groupBy('lr.response')
            ->get();

        $assistanceSummary = (clone $resultQuery)
            ->select(
                'lr.assistance_level',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('lr.assistance_level')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan laporan berhasil diambil.',
            'data' => [
                'statistics' => [
                    'total_students' => $totalStudents,
                    'total_sessions' => $totalSessions,
                    'total_results' => $totalResults,
                ],
                'response_summary' => $responseSummary,
                'assistance_summary' => $assistanceSummary,
                'filters' => $filters,
            ],
        ]);
    }

    /**
     * Daftar siswa beserta jumlah sesi dan hasil pembelajaran.
     */
    public function students(Request $request): JsonResponse
    {
        $filters = $this->validateFilters($request);

        $query = Student::query()
            ->withCount([
                'learningSessions as sessions_count' => function ($sessionQuery) use ($request, $filters) {
                    if ($request->user()->role === 'teacher') {
                        $sessionQuery->where(
                            'user_id',
                            $request->user()->id
                        );
                    }

                    if (!empty($filters['from'])) {
                        $sessionQuery->whereDate(
                            'started_at',
                            '>=',
                            $filters['from']
                        );
                    }

                    if (!empty($filters['to'])) {
                        $sessionQuery->whereDate(
                            'started_at',
                            '<=',
                            $filters['to']
                        );
                    }
                },
            ])
            ->when(
                !empty($filters['from']) || !empty($filters['to']),
                function ($query) use ($request, $filters) {
                    $query->whereHas(
                        'learningSessions',
                        function ($sessionQuery) use ($request, $filters) {
                            if ($request->user()->role === 'teacher') {
                                $sessionQuery->where(
                                    'user_id',
                                    $request->user()->id
                                );
                            }

                            if (!empty($filters['from'])) {
                                $sessionQuery->whereDate(
                                    'started_at',
                                    '>=',
                                    $filters['from']
                                );
                            }

                            if (!empty($filters['to'])) {
                                $sessionQuery->whereDate(
                                    'started_at',
                                    '<=',
                                    $filters['to']
                                );
                            }
                        }
                    );
                }
            )
            ->latest();

        $students = $query->paginate(15);

        $studentIds = $students->getCollection()
            ->pluck('id');

        $resultsQuery = DB::table('learning_results as lr')
            ->join(
                'session_games as sg',
                'lr.session_game_id',
                '=',
                'sg.id'
            )
            ->join(
                'learning_sessions as ls',
                'sg.session_id',
                '=',
                'ls.id'
            )
            ->whereIn('ls.student_id', $studentIds);

        $this->applyTeacherScope($resultsQuery, $request);
        $this->applySessionDateFilter($resultsQuery, $filters);

        $resultsCounts = (clone $resultsQuery)
            ->select(
                'ls.student_id',
                DB::raw('COUNT(lr.id) as results_count')
            )
            ->groupBy('ls.student_id')
            ->pluck('results_count', 'student_id');

        $students->getCollection()->transform(
            function ($student) use ($resultsCounts) {
                $student->results_count = (int) (
                    $resultsCounts[$student->id] ?? 0
                );

                return $student;
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'Laporan siswa berhasil diambil.',
            'data' => $students,
        ]);
    }


    /**
     * Laporan detail satu siswa.
     */
    public function student(
        Request $request,
        Student $student
    ): JsonResponse {
        $filters = $this->validateFilters($request);

        if (
            $request->user()->role === 'teacher' &&
            (int) $student->created_by !== (int) $request->user()->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke laporan siswa ini.');
        }

        $sessionsQuery = DB::table('learning_sessions as ls')
            ->where('ls.student_id', $student->id);

        $this->applyTeacherScope($sessionsQuery, $request);
        $this->applySessionDateFilter($sessionsQuery, $filters);

        $sessions = (clone $sessionsQuery)
            ->orderByDesc('ls.started_at')
            ->select('ls.*')
            ->paginate(10);

        $resultQuery = DB::table('learning_results as lr')
            ->join(
                'session_games as sg',
                'lr.session_game_id',
                '=',
                'sg.id'
            )
            ->join(
                'learning_sessions as ls',
                'sg.session_id',
                '=',
                'ls.id'
            )
            ->join(
                'materials as m',
                'lr.material_id',
                '=',
                'm.id'
            )

            ->join(
                'games as g',
                'm.game_id',
                '=',
                'g.id'
            )

            ->where('ls.student_id', $student->id);

        $this->applyTeacherScope($resultQuery, $request);
        $this->applySessionDateFilter($resultQuery, $filters);

        $results = (clone $resultQuery)
            ->select(
                'lr.id',
                'lr.response',
                'lr.assistance_level',
                'lr.notes',
                'lr.recorded_at',
                'm.title as material_title',
                'ls.id as session_id',
                'g.title as game_title',
            )
            ->orderByDesc('lr.recorded_at')
            ->paginate(15);

        $responseSummary = (clone $resultQuery)
            ->select('lr.response', DB::raw('COUNT(*) as total'))
            ->groupBy('lr.response')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Laporan siswa berhasil diambil.',
            'data' => [
                'student' => $student,
                'total_sessions' => (clone $sessionsQuery)->count(),
                'total_results' => (clone $resultQuery)->count(),
                'response_summary' => $responseSummary,
                'sessions' => $sessions,
                'results' => $results,
                'filters' => $filters,
            ],
        ]);
    }
}
