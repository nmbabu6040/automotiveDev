<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FeaturedItemController extends Controller
{
    private array $filterTypes = [
        'body_style',
        'condition',
        'fuel_type',
        'transmission',
        'make',
        'year',
    ];

    public function index()
    {
        $featuredItems = FeaturedItem::orderBy('sort_order')
            ->latest('id')
            ->paginate(10);

        return view('admin.featured-items.index', compact('featuredItems'));
    }

    public function create()
    {
        $filterTypes = $this->filterTypes;

        return view('admin.featured-items.create', compact('filterTypes'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('featured-items', 'public');
        }

        $validated['status'] = $request->boolean('status');

        FeaturedItem::create($validated);

        return redirect()
            ->route('featured-items.index')
            ->with('success', 'Featured item created successfully.');
    }

    public function edit(FeaturedItem $featuredItem)
    {
        $filterTypes = $this->filterTypes;

        return view('admin.featured-items.edit', compact(
            'featuredItem',
            'filterTypes'
        ));
    }

    public function update(Request $request, FeaturedItem $featuredItem)
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($featuredItem->image) {
                Storage::disk('public')->delete($featuredItem->image);
            }

            $validated['image'] = $request->file('image')
                ->store('featured-items', 'public');
        }

        $validated['status'] = $request->boolean('status');

        $featuredItem->update($validated);

        return redirect()
            ->route('featured-items.index')
            ->with('success', 'Featured item updated successfully.');
    }

    public function destroy(FeaturedItem $featuredItem)
    {
        if ($featuredItem->image) {
            Storage::disk('public')->delete($featuredItem->image);
        }

        $featuredItem->delete();

        return back()->with('success', 'Featured item deleted successfully.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'back_title' => ['nullable', 'string', 'max:255'],
            'heading' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'link_url' => ['nullable', 'string', 'max:2048'],
            'detail_url' => ['nullable', 'string', 'max:2048'],
            'filter_type' => [
                'nullable',
                Rule::in($this->filterTypes),
                'required_with:filter_value',
            ],
            'filter_value' => [
                'nullable',
                'string',
                'max:255',
                'required_with:filter_type',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
        ]);
    }
}
