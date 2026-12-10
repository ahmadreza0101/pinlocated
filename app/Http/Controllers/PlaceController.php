<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    
    public function index()
    {
        $places = Place::with('category')->latest()->get();

        $categories = Category::orderBy('name')->get();

        $placesForMap = $places->map(fn ($place) => [
            'id' => $place->id,
            'name' => $place->name,
            'category' => $place->category->name,
            'address' => $place->address,
            'latitude' => (float) $place->latitude,
            'longitude' => (float) $place->longitude,
        ]);

        return view('places.index', compact('places', 'categories', 'placesForMap'));
    }

    
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('places.create', compact('categories'));
    }

 
    public function store(Request $request)
    {
        $validated = $this->validatePlace($request);

        Place::create($validated);

        return redirect()->route('places.index')->with('success', 'Tempat favorit berhasil ditambahkan.');
    }

   
    public function edit(Place $place)
    {
        $categories = Category::orderBy('name')->get();

        return view('places.edit', compact('place', 'categories'));
    }

  
    public function update(Request $request, Place $place)
    {
        $validated = $this->validatePlace($request);

        $place->update($validated);

        return redirect()->route('places.index')->with('success', 'Tempat favorit berhasil diperbarui.');
    }

    
    public function destroy(Place $place)
    {
        $place->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('places.index')->with('success', 'Tempat favorit berhasil dihapus.');
    }

    
    private function validatePlace(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'visited_at' => ['nullable', 'date'],
        ]);
    }
}
