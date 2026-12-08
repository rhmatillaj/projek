<?php

namespace App\Http\Controllers;

use App\Models\LearningSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use chillerlan\QRCode\QRCode;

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
            return response()->json([
                'message' => 'Siswa tidak aktif.',
            ], 422);
        }

        // Membuat token QR unik
        $token = Str::random(64);

        // Membuat kode akses 8 digit
        do {
            $accessCode = (string) random_int(10000000, 99999999);
            $codeHash = hash('sha256', $accessCode);
        } while (
            LearningSession::where('access_code_hash', $codeHash)->exists()
        );

        // Membuat sesi belajar
        $session = LearningSession::create([
            'student_id' => $student->id,
            'user_id' => $request->user()->id,
            'started_at' => now(),
            'status' => 'ongoing',
            'access_token_hash' => hash('sha256', $token),
            'access_code_hash' => $codeHash,
            'expires_at' => now()->addHours(2),
            'access_enabled' => true,
        ]);

        // Membuat URL akses siswa
        $url = url('/student/play/' . $token);

        // Menghasilkan QR Code SVG dalam data URI
        $qrCode = (new QRCode())->render($url);

        return response()->json([
            'message' => 'Sesi belajar berhasil dibuat.',
            'session_id' => $session->id,
            'student' => $student->name,
            'access_url' => $url,
            'access_code' => $accessCode,
            'qr_code' => $qrCode,
            'expires_at' => $session->expires_at,
        ], 201);
    }

    // Akses menggunakan QR Code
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

    // Akses menggunakan kode 8 digit
    public function playByCode(Request $request)
    {
        $validated = $request->validate([
            'access_code' => [
                'required',
                'digits:8',
            ],
        ]);

        $codeHash = hash(
            'sha256',
            $validated['access_code']
        );

        $session = LearningSession::query()
            ->where('access_code_hash', $codeHash)
            ->where('access_enabled', true)
            ->where('status', 'ongoing')
            ->where('expires_at', '>', now())
            ->first();

        if (!$session) {
            return response()->json([
                'message' => 'Kode salah atau sesi sudah berakhir.',
            ], 403);
        }

        return response()->json([
            'message' => 'Akses sesi berhasil.',
            'session_id' => $session->id,
        ]);
    }
}
