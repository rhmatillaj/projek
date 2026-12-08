<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'game_id' => ['sometimes', 'integer', 'exists:games,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
        
        $query = Material::query()
            ->with('game')
            ->orderBy('sequence');

        if ($request->filled('game_id')) {
            $query->where('game_id', $request->game_id);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar materi berhasil diambil.',
            'data' => $query->paginate(15),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'game_id' => [
                'required',
                'integer',
                Rule::exists('games', 'id')->where('is_active', true),
            ],
            'title' => ['required', 'string', 'max:255'],
            'instruction' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'audio_path' => ['nullable', 'string', 'max:255'],
            'sequence' => ['sometimes', 'integer', 'min:1'],
            'config' => ['nullable', 'array'],
        ]);

        $material = new Material();

        $material->forceFill([
            ...$validated,
            'is_active' => true,
        ]);

        $material->save();

        ActivityLogger::log(
            $request->user(),
            'material_created',
            'Menambahkan materi: ' . $material->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil ditambahkan.',
            'data' => $material,
        ], 201);
    }

    public function show(Material $material): JsonResponse
    {
        $material->load('game');

        return response()->json([
            'success' => true,
            'message' => 'Detail materi berhasil diambil.',
            'data' => $material,
        ]);
    }

    public function update(Request $request, Material $material): JsonResponse
    {
        $validated = $request->validate([
            'game_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('games', 'id')->where('is_active', true),
            ],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'instruction' => ['sometimes', 'nullable', 'string'],
            'image_path' => ['sometimes', 'nullable', 'string', 'max:255'],
            'audio_path' => ['sometimes', 'nullable', 'string', 'max:255'],
            'sequence' => ['sometimes', 'integer', 'min:1'],
            'config' => ['sometimes', 'nullable', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $previousStatus = $material->is_active;

        $material->forceFill($validated);
        $material->save();

        $action = 'material_updated';

        if ($previousStatus && !$material->is_active) {
            $action = 'material_archived';
        } elseif (!$previousStatus && $material->is_active) {
            $action = 'material_reactivated';
        }

        ActivityLogger::log(
            $request->user(),
            $action,
            'Memperbarui materi: ' . $material->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil diperbarui.',
            'data' => $material,
        ]);
    }

    public function destroy(Request $request, Material $material): JsonResponse
    {
        // Arsipkan materi, bukan menghapus permanen.
        if ($material->is_active) {
            $material->update(['is_active' => false]);

            ActivityLogger::log(
                $request->user(),
                'material_archived',
                'Menonaktifkan materi: ' . $material->title
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil dinonaktifkan.',
        ]);
    }
}
