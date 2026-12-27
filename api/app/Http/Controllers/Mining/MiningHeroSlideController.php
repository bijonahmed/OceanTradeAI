<?php

namespace App\Http\Controllers\Mining;

use App\Http\Controllers\Controller;
use App\Models\MiningHeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MiningHeroSlideController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Active hero slides for the mining page slider, ordered by sort_order.
     */
    public function index()
    {
        $slides = MiningHeroSlide::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'badge', 'title', 'text', 'image', 'sort_order', 'status']);

        return response()->json(['data' => $slides]);
    }

    /**
     * Admin list — includes inactive slides.
     */
    public function all()
    {
        $slides = MiningHeroSlide::orderBy('sort_order')->orderBy('id')->get();

        return response()->json(['data' => $slides]);
    }

    /**
     * Single slide (for the admin edit form).
     */
    public function show(int $id)
    {
        $slide = MiningHeroSlide::findOrFail($id);

        return response()->json(['data' => $slide]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSlide($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }
        unset($data['image_file']);

        $data['sort_order'] = $data['sort_order'] ?? (MiningHeroSlide::max('sort_order') + 1);

        $slide = MiningHeroSlide::create($data);

        return response()->json(['message' => 'Slide created.', 'data' => $slide], 201);
    }

    public function update(Request $request, int $id)
    {
        $slide = MiningHeroSlide::findOrFail($id);

        $data = $this->validateSlide($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }
        unset($data['image_file']);

        $slide->update($data);

        return response()->json(['message' => 'Slide updated.', 'data' => $slide]);
    }

    public function destroy(int $id)
    {
        $slide = MiningHeroSlide::findOrFail($id);
        $slide->delete();

        return response()->json(['message' => 'Slide deleted.']);
    }

    /**
     * Validate hero slide payload. The image may be sent either as an
     * uploaded file (`image_file`) or as an existing URL/path (`image`).
     */
    private function validateSlide(Request $request): array
    {
        $data = $request->validate([
            'badge'      => 'nullable|string|max:255',
            'title'      => 'required|string|max:255',
            'text'       => 'nullable|string|max:1000',
            'image'      => 'nullable|string|max:1000',
            'image_file' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'nullable|in:0,1',
        ], [], [
            'badge'      => 'badge',
            'title'      => 'title',
            'text'       => 'text',
            'image'      => 'image',
            'image_file' => 'image',
            'sort_order' => 'sort order',
            'status'     => 'status',
        ]);

        return $data;
    }

    /**
     * Save the uploaded hero image to public/backend/hero_slides/
     * and return its public path.
     */
    private function storeImage($file): string
    {
        $directory = public_path('/backend/hero_slides/');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = Str::random(20) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($directory, $name);

        return '/backend/hero_slides/' . $name;
    }
}
