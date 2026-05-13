<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function store(Request $request, Car $car): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'is_primary' => 'sometimes|boolean',
        ]);

        $path = $request->file('image')->store('cars', 'public');

        if ($request->boolean('is_primary')) {
            $car->images()->update(['is_primary' => false]);
        }

        $image = $car->images()->create([
            'image_path' => $path,
            'is_primary' => $request->boolean('is_primary', !$car->images()->exists()),
        ]);

        $image->image_url = Storage::disk('public')->url($path);

        return response()->json($image, 201);
    }

    public function destroy(Image $image): JsonResponse
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['message' => 'Image deleted']);
    }
}
