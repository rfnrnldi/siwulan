<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsTagController extends Controller
{
    public function index()
    {
        $tags = NewsTag::withCount('articles')->latest()->paginate(15);
        return view('admin.blog.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:news_tags,name'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        NewsTag::create($validated);

        return redirect()->route('blog.tags.index')
            ->with('success', 'Tag berhasil dibuat!');
    }

    public function update(Request $request, NewsTag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:news_tags,name,' . $tag->id
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $tag->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tag berhasil diperbarui!',
            'tag' => $tag
        ]);
    }

    public function destroy(NewsTag $tag)
    {
        $tag->delete();

        return redirect()->route('blog.tags.index')
            ->with('success', 'Tag berhasil dihapus!');
    }
}
