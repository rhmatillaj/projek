<?php

namespace App\Http\Controllers;

use App\Models\LearningResult;
use App\Models\LearningSession;
use App\Models\Material;
use App\Models\MaterialOption;
use App\Models\SessionGame;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentGameController extends Controller
{
    /**
     * Mengambil sesi siswa yang sudah diverifikasi.
     */
    private function getStudentSession(): LearningSession
    {
        $sessionId = session('student_learning_session_id');

        if (!$sessionId) {
            abort(403, 'Silakan masuk menggunakan QR Code atau kode akses.');
        }

        $learningSession = LearningSession::query()
            ->whereKey($sessionId)
            ->where('status', 'ongoing')
            ->where('access_enabled', true)
            ->where('expires_at', '>', now())
            ->first();

        if (!$learningSession) {
            session()->forget('student_learning_session_id');

            abort(403, 'Sesi pembelajaran sudah berakhir.');
        }

        return $learningSession;
    }

    /**
     * Memastikan game termasuk dalam sesi siswa.
     */
    private function getSessionGame(
        LearningSession $session,
        int $sessionGameId
    ): SessionGame {
        return SessionGame::query()
            ->whereKey($sessionGameId)
            ->where('session_id', $session->id)
            ->whereIn('status', ['pending', 'ongoing'])
            ->with('game')
            ->firstOrFail();
    }

    /**
     * Menentukan respons berdasarkan jenis game.
     */
    private function determineResponse(
        string $gameType,
        ?MaterialOption $selectedOption
    ): string {
        if (!$selectedOption) {
            return 'no_answer';
        }

        // Ayo Duduk mencatat partisipasi,
        // bukan menilai anak benar atau salah.
        if ($gameType === 'readiness') {
            return 'participated';
        }

        return $selectedOption->is_target
            ? 'correct'
            : 'incorrect';
    }

    /**
     * Daftar game yang dipilih guru.
     */
    public function games(): JsonResponse
    {
        $session = $this->getStudentSession();

        return response()->json([
            'success' => true,
            'data' => $session->sessionGames()
                ->with('game')
                ->whereIn('status', ['pending', 'ongoing'])
                ->orderBy('sequence')
                ->get(),
        ]);
    }

    /**
     * Mengambil materi game.
     */
    public function materials(int $sessionGameId): JsonResponse
    {
        $session = $this->getStudentSession();

        $sessionGame = $this->getSessionGame(
            $session,
            $sessionGameId
        );

        if ($sessionGame->status !== 'ongoing') {
            return response()->json([
                'success' => false,
                'message' => 'Game belum dimulai oleh guru.',
            ], 403);
        }

        $materials = $sessionGame->game
            ->materials()
            ->where('is_active', true)
            ->with([
                'options' => function ($query) {
                    $query->select([
                        'id',
                        'material_id',
                        'label',
                        'image_path',
                        'audio_path',
                        'is_target',
                        'sequence',
                    ])->orderBy('sequence');
                },
            ])
            ->orderBy('sequence')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'game' => $sessionGame->game,
                'materials' => $materials,
            ],
        ]);
    }

    /**
     * Detail satu materi.
     */
    public function material(
        int $sessionGameId,
        int $materialId
    ): JsonResponse {
        $session = $this->getStudentSession();

        $sessionGame = $this->getSessionGame(
            $session,
            $sessionGameId
        );

        if ($sessionGame->status !== 'ongoing') {
            abort(403, 'Game belum dimulai.');
        }

        $material = Material::query()
            ->where('game_id', $sessionGame->game_id)
            ->where('is_active', true)
            ->with([
                'options' => function ($query) {
                    $query->select([
                        'id',
                        'material_id',
                        'label',
                        'image_path',
                        'audio_path',
                        'is_target',
                        'sequence',
                    ])->orderBy('sequence');
                },
            ])
            ->findOrFail($materialId);

        return response()->json([
            'success' => true,
            'data' => $material,
        ]);
    }

    /**
     * Menyimpan respons permainan siswa.
     */
    public function submitAnswer(
        Request $request,
        int $sessionGameId
    ): JsonResponse {
        $session = $this->getStudentSession();

        $sessionGame = $this->getSessionGame(
            $session,
            $sessionGameId
        );

        if (
            $sessionGame->status !== 'ongoing' ||
            $session->status !== 'ongoing'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Game belum dimulai atau sudah selesai.',
            ], 403);
        }

        $validated = $request->validate([
            'material_id' => [
                'required',
                'integer',
                'exists:materials,id',
            ],
            'selected_option_id' => [
                'nullable',
                'integer',
                'exists:material_options,id',
            ],
        ]);

        $material = Material::query()
            ->where('game_id', $sessionGame->game_id)
            ->where('is_active', true)
            ->findOrFail($validated['material_id']);

        $selectedOption = null;

        if (!empty($validated['selected_option_id'])) {
            $selectedOption = $material->options()
                ->whereKey($validated['selected_option_id'])
                ->first();

            if (!$selectedOption) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pilihan jawaban tidak sesuai dengan materi.',
                ], 422);
            }
        }

        $response = $this->determineResponse(
            $sessionGame->game->game_type,
            $selectedOption
        );

        $result = LearningResult::create([
            'session_game_id' => $sessionGame->id,
            'material_id' => $material->id,
            'selected_option_id' => $selectedOption?->id,
            'response' => $response,
            'assistance_level' => null,
            'notes' => null,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Respons pembelajaran berhasil disimpan.',
            'data' => [
                'id' => $result->id,
                'material_id' => $result->material_id,
                'selected_option_id' => $result->selected_option_id,
                'response' => $result->response,
                'recorded_at' => $result->recorded_at,
            ],
        ], 201);
    }
}
