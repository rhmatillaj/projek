<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\LearningSession;
use App\Models\SessionGame;
use App\Models\Student;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use chillerlan\QRCode\QRCode;
use Illuminate\Validation\Rule;

class LearningSessionController extends Controller
{
    private function authorizeSession(
        Request $request,
        LearningSession $session
    ): void {
        if (
            $request->user()->role === 'teacher' &&
            $session->user_id !== $request->user()->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke sesi ini.');
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'game_ids' => ['required', 'array', 'min:1'],
            'game_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:games,id',
            ],
            'general_notes' => ['nullable', 'string'],
        ]);

        $student = Student::findOrFail($validated['student_id']);

        if (!$student->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak aktif.',
            ], 422);
        }

        if (
            $request->user()->role === 'teacher' &&
            $student->created_by !== $request->user()->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
        }

        $games = Game::whereIn('id', $validated['game_ids'])
            ->where('is_active', true)
            ->get();

        if ($games->count() !== count($validated['game_ids'])) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat game yang tidak aktif atau tidak tersedia.',
            ], 422);
        }

        $token = Str::random(64);

        do {
            $accessCode = (string) random_int(10000000, 99999999);
            $codeHash = hash('sha256', $accessCode);
        } while (
            LearningSession::where('access_code_hash', $codeHash)->exists()
        );

        $session = DB::transaction(function () use ($request, $validated, $token, $codeHash) {
            $session = LearningSession::create([
                'student_id' => $validated['student_id'],
                'user_id' => $request->user()->id,
                'started_at' => now(),
                'status' => 'ongoing',
                'general_notes' => $validated['general_notes'] ?? null,
                'access_token_hash' => hash('sha256', $token),
                'access_code_hash' => $codeHash,
                'expires_at' => now()->addHours(2),
                'access_enabled' => true,
            ]);

            foreach ($validated['game_ids'] as $index => $gameId) {
                $session->sessionGames()->create([
                    'game_id' => $gameId,
                    'sequence' => $index + 1,
                    'status' => 'pending',
                ]);
            }

            return $session;
        });

        ActivityLogger::log(
            $request->user(),
            'session_created',
            'Membuat sesi pembelajaran untuk siswa: ' . $student->name
        );

        $url = url('/student/play/' . $token);
        $qrCode = (new QRCode())->render($url);

        return response()->json([
            'success' => true,
            'message' => 'Sesi pembelajaran berhasil dibuat.',
            'data' => [
                'session_id' => $session->id,
                'student' => $student->name,
                'games' => $session->sessionGames()->with('game')->get(),
                'access_url' => $url,
                'access_code' => $accessCode,
                'qr_code' => $qrCode,
                'expires_at' => $session->expires_at,
            ],
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $query = LearningSession::with([
            'student',
            'sessionGames.game',
        ])->latest();

        if ($request->user()->role === 'teacher') {
            $query->where('user_id', $request->user()->id);
        }

        $validated = $request->validate([
            'status' => [
                'sometimes',
                'nullable',
                Rule::in(['ongoing', 'completed']),
            ],
        ]);

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return response()->json([
            'success' => true,
            'data' => $query->paginate(15),
        ]);
    }

    public function show(
        Request $request,
        LearningSession $session
    ): JsonResponse {
        $this->authorizeSession($request, $session);

        return response()->json([
            'success' => true,
            'data' => $session->load([
                'student',
                'sessionGames.game.materials',
                'sessionGames.learningResults',
            ]),
        ]);
    }

    public function startGame(
        Request $request,
        SessionGame $sessionGame
    ): JsonResponse {
        $session = $sessionGame->learningSession;

        $this->authorizeSession($request, $session);

        if (
            $session->status !== 'ongoing' ||
            !$session->access_enabled ||
            !$session->expires_at ||
            $session->expires_at->isPast()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi pembelajaran sudah tidak aktif atau kedaluwarsa.',
            ], 422);
        }

        if ($sessionGame->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Game tidak berada dalam status menunggu.',
            ], 422);
        }

        $sessionGame->update([
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        ActivityLogger::log(
            $request->user(),
            'session_game_started',
            'Memulai game: ' . $sessionGame->game->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Game berhasil dimulai.',
            'data' => $sessionGame->load('game'),
        ]);
    }

    public function finishGame(
        Request $request,
        SessionGame $sessionGame
    ): JsonResponse {
        $session = $sessionGame->learningSession;

        $this->authorizeSession($request, $session);

        if ($sessionGame->status !== 'ongoing') {
            return response()->json([
                'success' => false,
                'message' => 'Game belum dimulai atau sudah selesai.',
            ], 422);
        }

        if ($session->status !== 'ongoing') {
            return response()->json([
                'success' => false,
                'message' => 'Sesi pembelajaran sudah berakhir.',
            ], 422);
        }

        $sessionGame->update([
            'status' => 'completed',
            'ended_at' => now(),
        ]);

        ActivityLogger::log(
            $request->user(),
            'session_game_finished',
            'Menyelesaikan game: ' . $sessionGame->game->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Game berhasil diselesaikan.',
            'data' => $sessionGame,
        ]);
    }

    public function finish(
        Request $request,
        LearningSession $session
    ): JsonResponse {
        $this->authorizeSession($request, $session);

        if ($session->status !== 'ongoing') {
            return response()->json([
                'success' => false,
                'message' => 'Sesi sudah berakhir.',
            ], 422);
        }

        $validated = $request->validate([
            'general_notes' => ['sometimes', 'nullable', 'string'],
        ]);

        DB::transaction(function () use ($session, $validated) {
            $session->update([
                'status' => 'completed',
                'ended_at' => now(),
                'access_enabled' => false,
                'expires_at' => now(),
                ...$validated,
            ]);

            $session->sessionGames()
                ->where('status', 'ongoing')
                ->update([
                    'status' => 'completed',
                    'ended_at' => now(),
                ]);
        });

        ActivityLogger::log(
            $request->user(),
            'session_finished',
            'Mengakhiri sesi pembelajaran ID: ' . $session->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Sesi pembelajaran berhasil diakhiri.',
            'data' => $session->fresh(),
        ]);
    }

    public function play(string $token): JsonResponse
    {
        abort_unless(
            preg_match('/\A[A-Za-z0-9]{64}\z/', $token),
            403
        );

        $session = LearningSession::where(
            'access_token_hash',
            hash('sha256', $token)
        )
            ->where('access_enabled', true)
            ->where('status', 'ongoing')
            ->where('expires_at', '>', now())
            ->with([
                'student:id,name',
                'sessionGames.game.materials',
            ])
            ->first();

        if (!$session) {
            abort(403, 'Sesi tidak tersedia atau sudah berakhir.');
        }

        $request = request();

        $request->session()->regenerate();

        $request->session()->put(
            'student_learning_session_id',
            $session->id
        );

        return $this->studentSessionResponse($session);
    }

    public function playByCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'access_code' => ['required', 'digits:8'],
        ]);

        $session = LearningSession::where(
            'access_code_hash',
            hash('sha256', $validated['access_code'])
        )
            ->where('access_enabled', true)
            ->where('status', 'ongoing')
            ->where('expires_at', '>', now())
            ->with([
                'student:id,name',
                'sessionGames.game.materials',
            ])
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Kode salah atau sesi sudah berakhir.',
            ], 403);
        }

        // Simpan sesi siswa ke browser session.
        $request->session()->regenerate();

        $request->session()->put(
            'student_learning_session_id',
            $session->id
        );

        return $this->studentSessionResponse($session);
    }

    private function studentSessionResponse(
        LearningSession $session
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => 'Akses sesi berhasil.',
            'data' => [
                'session_id' => $session->id,
                'student' => $session->student,
                'games' => $session->sessionGames
                    ->where('status', '!=', 'completed')
                    ->values(),
            ],
        ]);
    }
}
