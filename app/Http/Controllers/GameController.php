<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'is_active' => ['sometimes', 'boolean'],
            'category' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $query = Game::query()->latest();

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar game berhasil diambil.',
            'data' => $query->paginate(15),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:games,slug'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'game_type' => ['required', 'string', 'max:50'],
            'instructions' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($validated['slug'] ?? $validated['title']);

        if ($slug === '') {
            $slug = 'game';
        }

        $baseSlug = $slug;
        $counter = 2;

        while (Game::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $game = new Game();

        $game->forceFill([
            ...$validated,
            'slug' => $slug,
            'is_active' => true,
        ]);

        $game->save();

        ActivityLogger::log(
            $request->user(),
            'game_created',
            'Menambahkan game: ' . $game->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Game berhasil ditambahkan.',
            'data' => $game,
        ], 201);
    }

    public function show(Game $game): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail game berhasil diambil.',
            'data' => $game,
        ]);
    }

    public function update(Request $request, Game $game): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('games', 'slug')->ignore($game->id),
            ],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string'],
            'thumbnail' => ['sometimes', 'nullable', 'string', 'max:255'],
            'game_type' => ['sometimes', 'required', 'string', 'max:50'],
            'instructions' => ['sometimes', 'nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $previousStatus = $game->is_active;

        $game->forceFill($validated);
        $game->save();

        $action = 'game_updated';

        if ($previousStatus && !$game->is_active) {
            $action = 'game_archived';
        } elseif (!$previousStatus && $game->is_active) {
            $action = 'game_reactivated';
        }

        ActivityLogger::log(
            $request->user(),
            $action,
            'Memperbarui game: ' . $game->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Game berhasil diperbarui.',
            'data' => $game,
        ]);
    }

    public function destroy(Request $request, Game $game): JsonResponse
    {
        // Arsipkan game agar riwayat pembelajaran tetap aman.
        if ($game->is_active) {
            $game->update(['is_active' => false]);

            ActivityLogger::log(
                $request->user(),
                'game_archived',
                'Menonaktifkan game: ' . $game->title
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Game berhasil dinonaktifkan.',
        ]);
    }
}
