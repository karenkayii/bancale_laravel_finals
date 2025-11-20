<?php

namespace App\Http\Controllers;

use App\Models\Brew;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrewController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->query('category');

        $brews = Brew::with(['category', 'user'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderByDesc('created_at')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('brews.index', compact('brews', 'categories', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $sellers = User::where('role', 'seller')->orWhere('role', 'admin')->orderBy('name')->get();

        return view('brews.create', compact('categories', 'sellers'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBrew($request);
        $data['slug'] = $this->generateSlug($data['title']);

        Brew::create($data);

        return redirect()->route('brews.index')->with('success', 'Brew created successfully.');
    }

    public function show(Brew $brew)
    {
        $brew->load(['category', 'user']);
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('brews.show', compact('brew', 'customers'));
    }

    public function edit(Brew $brew)
    {
        $categories = Category::orderBy('name')->get();
        $sellers = User::where('role', 'seller')->orWhere('role', 'admin')->orderBy('name')->get();

        return view('brews.edit', compact('brew', 'categories', 'sellers'));
    }

    public function update(Request $request, Brew $brew)
    {
        $data = $this->validateBrew($request);
        $data['slug'] = $this->generateSlug($data['title'], $brew);

        $brew->update($data);

        return redirect()->route('brews.index')->with('success', 'Brew updated successfully.');
    }

    public function destroy(Brew $brew)
    {
        $brew->delete();

        return redirect()->route('brews.index')->with('success', 'Brew removed.');
    }

    protected function validateBrew(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'image_url' => 'nullable|url|max:255',
            'featured' => 'sometimes|boolean',
        ]);

        $validated['featured'] = $request->boolean('featured');

        return $validated;
    }

    protected function generateSlug(string $title, Brew $brew = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $count = 1;

        while (Brew::where('slug', $slug)
            ->when($brew, fn ($query) => $query->where('id', '<>', $brew->id))
            ->exists()) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }
}
