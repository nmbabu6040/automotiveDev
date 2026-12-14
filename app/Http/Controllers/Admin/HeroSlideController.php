<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. Display All Hero Slides
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // সব Hero Slide order অনুযায়ী নিয়ে আসবে
        $slides = HeroSlide::orderBy('sort_order', 'asc')
            ->latest('updated_at')
            ->paginate(10);

        return view('admin.hero-slides.index', compact('slides'));
    }


    /*
    |--------------------------------------------------------------------------
    | 2. Show Create Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.hero-slides.create');
    }


    /*
    |--------------------------------------------------------------------------
    | 3. Store New Hero Slide
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // Form validation
        $validated = $request->validate([

            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'bottom_text' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:2048',
            'position' => 'required|in:left,right',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        // Image upload
        $validated['image'] = $request->file('image')
            ->store('hero-slides', 'public');

        // Checkbox checked না থাকলে status হবে 0
        $validated['status'] = $request->boolean('status');

        // Database-এ নতুন slide save
        HeroSlide::create($validated);

        return redirect()
            ->route('hero-slides.index')
            ->with('success', 'Hero slide created successfully!');
    }


    /*
    |--------------------------------------------------------------------------
    | 4. Show Edit Form
    |--------------------------------------------------------------------------
    */

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }


    /*
    |--------------------------------------------------------------------------
    | 5. Update Existing Hero Slide
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, HeroSlide $heroSlide)
    {
        // Form validation
        $validated = $request->validate([

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'bottom_text' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:2048',
            'position' => 'required|in:left,right',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        // আগের image path সংরক্ষণ
        $oldImage = $heroSlide->image;

        // নতুন image upload হলে
        if ($request->hasFile('image')) {

            $validated['image'] = $request->file('image')
                ->store('hero-slides', 'public');
        } else {

            // নতুন image না দিলে আগের image থাকবে
            unset($validated['image']);
        }

        // Status update
        $validated['status'] = $request->boolean('status');

        // Database update
        $heroSlide->update($validated);

        // Update সফল হলে পুরোনো image delete
        if (isset($validated['image']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('hero-slides.index')
            ->with('success', 'Hero slide updated successfully!');
    }


    /*
    |--------------------------------------------------------------------------
    | 6. Delete Hero Slide
    |--------------------------------------------------------------------------
    */

    public function destroy(HeroSlide $heroSlide)
    {
        // Database থেকে image path নিয়ে রাখবে
        $image = $heroSlide->image;

        // Slide delete করবে
        $heroSlide->delete();

        // Storage থেকে image delete করবে
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('hero-slides.index')
            ->with('success', 'Hero slide deleted successfully!');
    }
}
