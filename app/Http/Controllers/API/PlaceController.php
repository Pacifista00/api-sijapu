<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    public function index()
    {
        $places = Place::with('category')
            ->latest()
            ->paginate(10);

        return response()->json($places);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'address' => ['nullable', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'phone' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('places', 'public');
        }

        if ($request->hasFile('gallery')) {
            $gallery = [];

            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('places/gallery', 'public');
            }

            $validated['gallery'] = $gallery;
        }

        $place = Place::create($validated);

        return response()->json([
            'message' => 'Place berhasil dibuat',
            'data' => $place->load('category'),
        ], 201);
    }

    public function show(Place $place)
    {
        return response()->json(
            $place->load('category')
        );
    }

    public function update(Request $request, Place $place)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'address' => ['nullable', 'string'],
            'latitude' => ['sometimes', 'numeric'],
            'longitude' => ['sometimes', 'numeric'],
            'phone' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {

            if ($place->image) {
                Storage::disk('public')->delete($place->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('places', 'public');
        }

        if ($request->hasFile('gallery')) {

            if ($place->gallery) {
                foreach ($place->gallery as $file) {
                    Storage::disk('public')->delete($file);
                }
            }

            $gallery = [];

            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('places/gallery', 'public');
            }

            $validated['gallery'] = $gallery;
        }

        $place->update($validated);

        return response()->json([
            'message' => 'Place berhasil diperbarui',
            'data' => $place->fresh()->load('category'),
        ]);
    }

    public function destroy(Place $place)
    {
        if ($place->image) {
            Storage::disk('public')->delete($place->image);
        }

        if ($place->gallery) {
            foreach ($place->gallery as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $place->delete();

        return response()->json([
            'message' => 'Place berhasil dihapus',
        ]);
    }
}
