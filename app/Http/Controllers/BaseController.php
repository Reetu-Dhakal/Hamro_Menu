<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class BaseController extends Controller
{
    public function sendSuccess($data, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function sendError(string $message = 'Error', int $code = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $code);
    }

    public function paginate($query, Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', $perPage);
        $perPage = min(max($perPage, 1), 100);

        return $query->paginate($perPage);
    }

    public function uploadImage($file, string $path = 'uploads'): ?string
    {
        if (! $file) {
            return null;
        }

        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        return $file->storeAs($path, $filename, 'public');
    }

    public function generateSlug(string $string): string
    {
        $slug = Str::slug($string, '-');
        $originalSlug = $slug;
        $counter = 1;

        while ($this->slugExists($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $models = [
            \App\Models\Restaurant::class,
            \App\Models\Category::class,
            \App\Models\MenuItem::class,
        ];

        foreach ($models as $model) {
            if ($model::where('slug', $slug)->exists()) {
                return true;
            }
        }

        return false;
    }
}
