<?php

namespace App\Http\Controllers;

use App\Models\LearningResult;
use App\Models\SessionGame;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\ActivityLogger;

class LearningResultController extends Controller
{
    /**
     * Memeriksa hak akses pengguna terhadap sesi.
     */
    private function authorizeSession(
        Request $request,
        SessionGame $sessionGame
    ): void {
        $session = DB::table('learning_sessions')
            ->where('id', $sessionGame->session_id)
            ->first();

        abort_if(
            !$session,
            404,
            'Sesi pembelajaran tidak ditemukan.'
        );

        if (
            $request->user()->role === 'teacher' &&
            (int) $session->user_id !== (int) $request->user()->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke sesi ini.');
        }
    }

    /**
     * Memastikan hasil termasuk dalam session game.
     */
    private function authorizeResult(
        SessionGame $sessionGame,
        LearningResult $result
    ): void {
        abort_unless(
            $result->session_game_id === $sessionGame->id,
            404,
            'Hasil permainan tidak ditemukan.'
        );
    }

    /**
     * Menampilkan seluruh hasil permainan.
     */
    public function index(
        Request $request,
        SessionGame $sessionGame
    ): JsonResponse {
        $this->authorizeSession($request, $sessionGame);

        $results = LearningResult::query()
            ->where('session_game_id', $sessionGame->id)
            ->with(['material', 'selectedOption'])
            ->orderByDesc('recorded_at')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Hasil permainan berhasil diambil.',
            'data' => $results,
        ]);
    }

    /**
     * Menampilkan detail hasil permainan.
     */
    public function show(
        Request $request,
        SessionGame $sessionGame,
        LearningResult $result
    ): JsonResponse {
        $this->authorizeSession($request, $sessionGame);

        $this->authorizeResult($sessionGame, $result);

        return response()->json([
            'success' => true,
            'message' => 'Detail hasil permainan berhasil diambil.',
            'data' => $result->load([
                'material',
                'selectedOption',
            ]),
        ]);
    }

    /**
     * Guru memperbarui tingkat bantuan dan catatan pengamatan.
     */
    public function update(
        Request $request,
        SessionGame $sessionGame,
        LearningResult $result
    ): JsonResponse {
        $this->authorizeSession($request, $sessionGame);

        $this->authorizeResult($sessionGame, $result);

        $validated = $request->validate([
            'assistance_level' => [
                'sometimes',
                'nullable',
                Rule::in([
                    'independent',
                    'verbal',
                    'visual',
                    'physical',
                ]),
            ],
        ]);

        $result->fill($validated);
        $result->save();

        ActivityLogger::log(
            $request->user(),
            'learning_result_updated',
            'Memperbarui catatan hasil pembelajaran ID: ' . $result->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Catatan hasil pembelajaran berhasil diperbarui.',
            'data' => $result->load([
                'material',
                'selectedOption',
            ]),
        ]);
    }
}
