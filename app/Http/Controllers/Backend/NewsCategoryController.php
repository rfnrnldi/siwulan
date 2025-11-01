<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Rules\NoScriptRule;

class NewsCategoryController extends Controller
{
    public function index()
    {
        $categories = NewsCategory::withCount('articles')->latest()->paginate(10);
        return view('admin.blog.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('blog.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:news_categories,name', new NoScriptRule],
            'description' => ['nullable', 'string', 'max:500', new NoScriptRule],
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean'
        ]);

        // Sanitasi input
        $validated['name'] = htmlspecialchars($validated['name'], ENT_QUOTES, 'UTF-8');

        if (!empty($validated['description'])) {
            $validated['description'] = htmlspecialchars($validated['description'], ENT_QUOTES, 'UTF-8');
        }

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        NewsCategory::create($validated);

        return redirect()->route('blog.categories.index')
            ->with('success', 'Kategori berhasil dibuat!');
    }

    public function edit(NewsCategory $category)
    {
        return view('blog.categories.edit', compact('category'));
    }

    public function update(Request $request, NewsCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:news_categories,name,' . $category->id, new NoScriptRule],
            'description' => ['nullable', 'string', 'max:500', new NoScriptRule],
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean'
        ]);

        // Sanitasi input
        $validated['name'] = htmlspecialchars($validated['name'], ENT_QUOTES, 'UTF-8');

        if (!empty($validated['description'])) {
            $validated['description'] = htmlspecialchars($validated['description'], ENT_QUOTES, 'UTF-8');
        }

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        $category->update($validated);

        return redirect()->route('blog.categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(NewsCategory $category)
    {
        // Check if category has articles
        if ($category->articles()->count() > 0) {
            return redirect()->route('blog.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel!');
        }

        $category->delete();

        return redirect()->route('blog.categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
