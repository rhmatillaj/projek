<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialOption;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialOptionController extends Controller
{
    /**
     * Daftar pilihan jawaban.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'material_id' => [
                'sometimes',
                'integer',
                'exists:materials,id',
            ],
        ]);

        $query = MaterialOption::query()
            ->with('material')
            ->orderBy('sequence');

        if (!empty($validated['material_id'])) {
            $query->where('material_id', $validated['material_id']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pilihan jawaban berhasil diambil.',
            'data' => $query->paginate(15),
        ]);
    }

    /**
     * Menambahkan pilihan jawaban.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'material_id' => [
                'required',
                'integer',
                Rule::exists('materials', 'id')
                    ->where('is_active', true),
            ],
            'label' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'audio_path' => ['nullable', 'string', 'max:255'],
            'is_target' => ['required', 'boolean'],
            'sequence' => ['sometimes', 'integer', 'min:1'],
        ]);

        $material = Material::findOrFail(
            $validated['material_id']
        );

        $option = new MaterialOption();

        $option->forceFill($validated);
        $option->save();

        ActivityLogger::log(
            $request->user(),
            'material_option_created',
            'Menambahkan pilihan jawaban pada materi: '
                . $material->title
        );

        return response()->json([
            'success' => true,
            'message' => 'Pilihan jawaban berhasil ditambahkan.',
            'data' => $option,
        ], 201);
    }

    /**
     * Detail pilihan jawaban.
     */
    public function show(MaterialOption $materialOption): JsonResponse
    {
        $materialOption->load('material');

        return response()->json([
            'success' => true,
            'message' => 'Detail pilihan jawaban berhasil diambil.',
            'data' => $materialOption,
        ]);
    }

    /**
     * Memperbarui pilihan jawaban.
     */
    public function update(
        Request $request,
        MaterialOption $materialOption
    ): JsonResponse {
        $validated = $request->validate([
            'label' => ['sometimes', 'nullable', 'string', 'max:255'],
            'image_path' => ['sometimes', 'nullable', 'string', 'max:255'],
            'audio_path' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_target' => ['sometimes', 'required', 'boolean'],
            'sequence' => ['sometimes', 'integer', 'min:1'],
        ]);

        $materialOption->forceFill($validated);
        $materialOption->save();

        ActivityLogger::log(
            $request->user(),
            'material_option_updated',
            'Memperbarui pilihan jawaban ID: '
                . $materialOption->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Pilihan jawaban berhasil diperbarui.',
            'data' => $materialOption,
        ]);
    }

    /**
     * Menghapus pilihan jawaban jika belum digunakan.
     */
    public function destroy(
        Request $request,
        MaterialOption $materialOption
    ): JsonResponse {
        if ($materialOption->learningResults()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Pilihan jawaban sudah digunakan dalam hasil pembelajaran dan tidak dapat dihapus.',
            ], 409);
        }

        $optionId = $materialOption->id;

        $materialOption->delete();

        ActivityLogger::log(
            $request->user(),
            'material_option_deleted',
            'Menghapus pilihan jawaban ID: ' . $optionId
        );

        return response()->json([
            'success' => true,
            'message' => 'Pilihan jawaban berhasil dihapus.',
        ]);
    }
}
