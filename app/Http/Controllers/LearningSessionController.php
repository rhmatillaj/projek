<?php

namespace App\Http\Controllers;

use App\Models\LearningSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LearningSessionController extends Controller
{
    public function store(Request $request)
    {
        if (!in_array($request->user()->role, ['admin', 'teacher'])) {
            abort(403, 'Anda tidak memiliki akses membuat sesi.');
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
        ]);



        $student = Student::findOrFail($validated['student_id']);

        if (!$student->is_active) {
            return back()->withErrors([
                'student_id' => 'Siswa tidak aktif.',
            ]);
        }

        $token = Str::random(64);

        $session = LearningSession::create([
            'student_id' => $student->id,
            'user_id' => $request->user()->id,
            'started_at' => now(),
            'status' => 'ongoing',
            'access_token_hash' => hash('sha256', $token),
            'expires_at' => now()->addHours(2),
            'access_enabled' => true,
        ]);

        $url = url('/student/play/' . $token);

        return response()->json([
            'message' => 'Sesi belajar berhasil dibuat.',
            'session_id' => $session->id,
            'student' => $student->name,
            'access_url' => $url,
        ], 201);
    }

    public function play(string $token)
    {
        abort_unless(
            preg_match('/\A[A-Za-z0-9]{64}\z/', $token),
            403
        );

        $session = LearningSession::query()
            ->where('access_token_hash', hash('sha256', $token))
            ->where('access_enabled', true)
            ->where('status', 'ongoing')
            ->where('expires_at', '>', now())
            ->first();

        if (!$session) {
            abort(403, 'Sesi tidak tersedia atau sudah berakhir.');
        }

        return response()->json([
            'message' => 'Akses sesi berhasil.',
            'session_id' => $session->id,
        ]);
    }
}
