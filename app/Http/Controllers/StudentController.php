<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $query = Student::query()->latest();

        if ($request->user()->role === 'teacher') {
            $query->where('created_by', $request->user()->id);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar siswa berhasil diambil.',
            'data' => $query->paginate(15),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_code' => [
                'nullable',
                'string',
                'max:50',
                'unique:students,student_code',
            ],
            'name' => ['required', 'string', 'max:255'],
            'class_name' => ['nullable', 'string', 'max:100'],
            'photo_path' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $student = new Student();

        $student->forceFill([
            ...$validated,
            'created_by' => $request->user()->id,
            'is_active' => true,
        ]);

        $student->save();

        ActivityLogger::log(
            $request->user(),
            'student_created',
            'Menambahkan siswa: ' . $student->name
        );

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil ditambahkan.',
            'data' => $student,
        ], 201);
    }

    public function show(Request $request, Student $student): JsonResponse
    {
        $this->authorizeStudent($request, $student);

        return response()->json([
            'success' => true,
            'message' => 'Detail siswa berhasil diambil.',
            'data' => $student,
        ]);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $this->authorizeStudent($request, $student);

        $validated = $request->validate([
            'student_code' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
                Rule::unique('students', 'student_code')
                    ->ignore($student->id),
            ],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'class_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'photo_path' => ['sometimes', 'nullable', 'string', 'max:255'],
            'notes' => ['sometimes', 'nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $previousStatus = $student->is_active;

        $student->forceFill($validated);
        $student->save();

        $action = 'student_updated';

        if ($previousStatus && !$student->is_active) {
            $action = 'student_archived';
        } elseif (!$previousStatus && $student->is_active) {
            $action = 'student_reactivated';
        }

        ActivityLogger::log(
            $request->user(),
            $action,
            'Memperbarui data siswa: ' . $student->name
        );

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil diperbarui.',
            'data' => $student,
        ]);
    }

    public function destroy(Request $request, Student $student): JsonResponse
    {
        $this->authorizeStudent($request, $student);

        if ($student->is_active) {
            $student->update(['is_active' => false]);

            ActivityLogger::log(
                $request->user(),
                'student_archived',
                'Mengarsipkan siswa: ' . $student->name
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Siswa berhasil diarsipkan.',
        ]);
    }

    private function authorizeStudent(
        Request $request,
        Student $student
    ): void {
        if (
            $request->user()->role === 'teacher' &&
            (int) $student->created_by !== (int) $request->user()->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
        }
    }
}
