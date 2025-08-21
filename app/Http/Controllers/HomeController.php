<?php
namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Artwork;
use App\Models\Faq;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArtworks = Artwork::where('is_featured', true)
            ->limit(6)
            ->get()
            ->map(function ($artwork) {
                return [
                    'id' => $artwork->id,
                    'title' => $artwork->title,
                    'image' => $artwork->images[0] ?? null,
                    'priceRange' => $artwork->price_range,
                    'category' => $artwork->category
                ];
            });

        return Inertia::render('Home', [
            'featuredArtworks' => $featuredArtworks,
            'date' => now()->format('F j, Y'),
            'time' => now()->format('h:i:s A')
        ]);
    }
}

// app/Http/Controllers/FaqController.php
namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $faqs = Faq::when($request->search, function($query, $search) {
                $query->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%");
            })
            ->orderBy('order')
            ->get();

        return Inertia::render('Faq/Index', [
            'faqs' => $faqs,
            'filters' => $request->only(['search'])
        ]);
    }
}