<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class ArtworkController extends Controller
{
    // Return all artworks for admin
    public function adminIndex()
    {
        $artworks = Artwork::orderBy('created_at', 'desc')->get();

        $artworksArray = $artworks->map(function ($artwork) {
            $artworkData = $artwork->toArray();
            $artworkData['images'] = array_map(function ($img) {
                if (! $img) return '';
                $relative = ltrim($img, '/');
                $dir = trim(str_replace('\\', '/', dirname($relative)), '.');
                $base = basename($relative);
                $encoded = ($dir && $dir !== '/') ? ($dir . '/' . rawurlencode($base)) : rawurlencode($base);
                return '/' . ltrim($encoded, '/');
            }, $artwork->images ?? []);
            return $artworkData;
        });

        return response()->json(['artworks' => $artworksArray]);
    }

    // Store a new artwork
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:prints-for-fans,limited-editions,originals',
            'subcategory' => 'nullable|required_if:category,originals|string|max:255',
            'base_price' => 'required|numeric|min:0',
            'min_price' => 'nullable|numeric|min:0|lt:base_price',
            'sizes' => 'required|array|min:1',
            'sizes.*' => 'string|in:S,M,L',
            'status' => 'nullable|in:available,sold',
            // Allow any file type/size per request
            'image' => 'required|file',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $original = $image->getClientOriginalName();
                $safeBase = preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
                $imageName = time() . '_' . $safeBase;
                $destination = public_path('artworks');
                if (!File::exists($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }
                $image->move($destination, $imageName);
                $imagePath = 'artworks/' . $imageName;
            }

            $artwork = Artwork::create([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'base_price' => $request->base_price,
                'min_price' => $request->min_price,
                'images' => $imagePath ? [$imagePath] : [],
                'sizes' => $request->sizes,
                'status' => $request->status ?? 'available',
                'is_featured' => false,
            ]);

            $artworkArray = $artwork->toArray();
            $artworkArray['images'] = array_map(function ($img) {
                if (! $img) return '';
                $relative = ltrim($img, '/');
                $dir = trim(str_replace('\\', '/', dirname($relative)), '.');
                $base = basename($relative);
                $encoded = ($dir && $dir !== '/') ? ($dir . '/' . rawurlencode($base)) : rawurlencode($base);
                return '/' . ltrim($encoded, '/');
            }, $artwork->images ?? []);

            return response()->json([
                'message' => 'Artwork added successfully!',
                'artwork' => $artworkArray
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add artwork',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Return all available artworks for users
    public function index()
    {
        $artworks = Artwork::where('status', 'available')->orderBy('created_at', 'desc')->get();

        $artworksArray = $artworks->map(function ($artwork) {
            $artworkData = $artwork->toArray();
            $artworkData['images'] = array_map(function ($img) {
                if (! $img) return '';
                $relative = ltrim($img, '/');
                $dir = trim(str_replace('\\', '/', dirname($relative)), '.');
                $base = basename($relative);
                $encoded = ($dir && $dir !== '/') ? ($dir . '/' . rawurlencode($base)) : rawurlencode($base);
                return '/' . ltrim($encoded, '/');
            }, $artwork->images ?? []);
            return $artworkData;
        });

        return response()->json(['artworks' => $artworksArray]);
    }

    // Return single artwork
    public function show($id)
    {
        $artwork = Artwork::findOrFail($id);
        $artworkArray = $artwork->toArray();
        $artworkArray['images'] = array_map(function ($img) {
            if (! $img) return '';
            $relative = ltrim($img, '/');
            $dir = trim(str_replace('\\', '/', dirname($relative)), '.');
            $base = basename($relative);
            $encoded = ($dir && $dir !== '/') ? ($dir . '/' . rawurlencode($base)) : rawurlencode($base);
            return '/' . ltrim($encoded, '/');
        }, $artwork->images ?? []);
        return response()->json(['artwork' => $artworkArray]);
    }

    // Update artwork
    public function update(Request $request, $id)
    {
        $artwork = Artwork::findOrFail($id);

        // Allow partial updates with "sometimes" to avoid 422 on missing unchanged fields
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'category' => 'sometimes|in:prints-for-fans,limited-editions,originals',
            'subcategory' => 'sometimes|nullable|required_if:category,originals|string|max:255',
            'base_price' => 'sometimes|numeric|min:0',
            'min_price' => 'sometimes|nullable|numeric|min:0|lt:base_price',
            'sizes' => 'sometimes|array|min:1',
            'sizes.*' => 'string|in:S,M,L',
            'status' => 'sometimes|nullable|in:available,sold',
            // Allow any file type/size per request
            'image' => 'sometimes|nullable|file',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->except(['image']);

            if ($request->hasFile('image')) {
                // Delete old images from public/artworks
                if ($artwork->images && count($artwork->images) > 0) {
                    foreach ($artwork->images as $oldImage) {
                        $relative = ltrim(str_replace('/storage/', '', $oldImage), '/');
                        $publicPath = public_path($relative);
                        if (File::exists($publicPath)) {
                            File::delete($publicPath);
                        }
                    }
                }
                $image = $request->file('image');
                $original = $image->getClientOriginalName();
                $safeBase = preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
                $imageName = time() . '_' . $safeBase;
                $destination = public_path('artworks');
                if (!File::exists($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }
                $image->move($destination, $imageName);
                $data['images'] = ['artworks/' . $imageName];
            }

            $artwork->update($data);

            $artworkArray = $artwork->toArray();
            $artworkArray['images'] = array_map(function ($img) {
                if (! $img) return '';
                $relative = ltrim($img, '/');
                $dir = trim(str_replace('\\', '/', dirname($relative)), '.');
                $base = basename($relative);
                $encoded = ($dir && $dir !== '/') ? ($dir . '/' . rawurlencode($base)) : rawurlencode($base);
                return '/' . ltrim($encoded, '/');
            }, $artwork->images ?? []);

            return response()->json([
                'message' => 'Artwork updated successfully!',
                'artwork' => $artworkArray
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update artwork',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete artwork
    public function destroy($id)
    {
        try {
            $artwork = Artwork::findOrFail($id);
            if ($artwork->images) {
                foreach ($artwork->images as $image) {
                    $relative = ltrim(str_replace('/storage/', '', $image), '/');
                    $publicPath = public_path($relative);
                    if (File::exists($publicPath)) {
                        File::delete($publicPath);
                    }
                }
            }
            $artwork->delete();
            return response()->json(['message' => 'Artwork deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete artwork',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
