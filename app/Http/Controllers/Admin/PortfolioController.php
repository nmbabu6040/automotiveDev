<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->paginate(15);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $portfolio = new Portfolio();

        return view('admin.portfolios.create', compact('portfolio'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => [
                'required',
                'string',
                'max:100',
                Rule::in([
                    'convertible',
                    'coupe',
                    'hardtop',
                    'sedan',
                    'sports-car',
                    'suv',
                ]),
            ],
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['image'] = $request->file('image')->store('portfolios', 'public');
        $validated['sort_order'] = $request->sort_order ?? 0;
        $validated['status'] = $request->boolean('status');

        Portfolio::create($validated);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio created successfully.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => [
                'required',
                'string',
                'max:100',
                Rule::in([
                    'convertible',
                    'coupe',
                    'hardtop',
                    'sedan',
                    'sports-car',
                    'suv',
                ]),
            ],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }

            $validated['image'] = $request->file('image')->store('portfolios', 'public');
        }

        $validated['sort_order'] = $request->sort_order ?? 0;
        $validated['status'] = $request->boolean('status');

        $portfolio->update($validated);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio deleted successfully.');
    }
}
