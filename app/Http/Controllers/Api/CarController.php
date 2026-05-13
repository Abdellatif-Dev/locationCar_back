<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Commande;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('images')->get();
        return response()->json($cars);
    }

    public function show($id)
    {
        $car = Car::with('images')->findOrFail($id);
        return response()->json($car);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'marque' => 'required|string',
            'modele' => 'required|string',
            'annee' => 'required|integer',
            'matricule' => 'required|string|unique:cars',
            'prix_par_jour' => 'required|numeric',
            'carburant' => 'required|in:essence,diesel,electrique',
            'transmission' => 'required|in:automatique,manuelle',
            'places' => 'required|integer',
            'description' => 'nullable|string',
            'statut' => 'required|in:disponible,louee,maintenance',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $car = Car::create($request->except('images'));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('car', 'public');
                $car->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0
                ]);
            }
        }

        return response()->json($car->load('images'), 201);
    }

    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $validated = $request->validate([
            'marque' => 'sometimes|string',
            'modele' => 'sometimes|string',
            'annee' => 'sometimes|integer',
            'matricule' => 'sometimes|string|unique:cars,matricule,' . $id,
            'prix_par_jour' => 'sometimes|numeric',
            'carburant' => 'sometimes|in:essence,diesel,electrique',
            'transmission' => 'sometimes|in:automatique,manuelle',
            'places' => 'sometimes|integer',
            'description' => 'nullable|string',
            'statut' => 'sometimes|in:disponible,louee,maintenance',
        ]);

        $car->update($validated);

        if ($request->hasFile('images')) {
            $hasPrimary = $car->images()->where('is_primary', true)->exists();
            foreach ($request->file('images') as $file) {
                $path = $file->store('car', 'public');
                $car->images()->create([
                    'image_path' => $path,
                    'is_primary' => !$hasPrimary
                ]);
                $hasPrimary = true;
            }
        }

        return response()->json($car->load('images'));
    }
    public function getReservedDates($id)
    {
        // كنجيبو غير الطلبيات اللي مقبولة (confirmee أو en_cours)
        $dates = Commande::where('car_id', $id)
            ->whereIn('statut', ['confirmee', 'en_cours', 'terminee'])
            ->get(['date_debut', 'date_fin']);

        $reserved = [];
        foreach ($dates as $date) {
            $start = new \DateTime($date->date_debut);
            $end = new \DateTime($date->date_fin);

            // كنزيدو يوم على الـ end باش يدخل حتى هو فالحساب
            $end->modify('+1 day');

            $period = new \DatePeriod($start, new \DateInterval('P1D'), $end);

            foreach ($period as $d) {
                $reserved[] = $d->format('Y-m-d');
            }
        }

        // إرجاع القيم الفريدة فقط (باش ما يكونش تكرار)
        return response()->json(array_values(array_unique($reserved)));
    }
    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function deleteImage($imageId)
    {
        $image = \App\Models\Image::findOrFail($imageId);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['message' => 'Image deleted successfully']);
    }
}
