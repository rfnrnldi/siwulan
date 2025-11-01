<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\NewsTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Rules\NoScriptRule;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = NewsArticle::with(['category', 'author']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search dengan XSS protection
        if ($request->filled('search')) {
            $search = strip_tags($request->search); // Sanitasi search input
            $search = htmlspecialchars($search, ENT_QUOTES, 'UTF-8');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest()->paginate(10);
        $categories = NewsCategory::where('is_active', true)->get();

        return view('admin.blog.articles.index', compact('articles', 'categories'));
    }

    public function create()
    {
        $categories = NewsCategory::where('is_active', true)->get();
        $tags = NewsTag::all();

        return view('admin.blog.articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', new NoScriptRule],
            'excerpt' => ['required', 'string', 'max:500', new NoScriptRule],
            'content' => ['required', 'string', 'max:50000'], // Akan disanitasi dengan HTML Purifier
            'category_id' => 'required|exists:news_categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'tags' => 'array',
            'tags.*' => 'exists:news_tags,id',
            'published_at' => 'nullable|date'
        ]);

        // Sanitasi input untuk mencegah XSS
        $validated['title'] = htmlspecialchars($validated['title'], ENT_QUOTES, 'UTF-8');
        $validated['excerpt'] = htmlspecialchars($validated['excerpt'], ENT_QUOTES, 'UTF-8');

        // Untuk content, gunakan HTML Purifier (akan diinstall terpisah)
        // $validated['content'] = \Purifier::clean($validated['content'], 'articles');

        // Sementara gunakan strip_tags dengan allowed tags
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><h5><h6><blockquote><a>';
        $validated['content'] = strip_tags($validated['content'], $allowedTags);

        $validated['user_id'] = Auth::id();
        $validated['slug'] = $this->generateUniqueSlug($validated['title']);

        // Handle image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('news-images', 'public');
        }

        // Set published_at if status is published and published_at is not provided
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $article = NewsArticle::create($validated);

        // Attach tags
        if ($request->filled('tags')) {
            $article->tags()->attach($request->tags);
        }

        return redirect()->route('blog.articles.index')
            ->with('success', 'Artikel berhasil dibuat!');
    }

    public function show(NewsArticle $article)
    {
        $article->load(['category', 'author', 'tags']);
        return view('admin.blog.articles.show', compact('article'));
    }

    public function edit(NewsArticle $article)
    {
        $categories = NewsCategory::where('is_active', true)->get();
        $tags = NewsTag::all();
        $article->load('tags');

        return view('admin.blog.articles.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, NewsArticle $article)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', new NoScriptRule],
            'excerpt' => ['required', 'string', 'max:500', new NoScriptRule],
            'content' => ['required', 'string', 'max:50000'],
            'category_id' => 'required|exists:news_categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'tags' => 'array',
            'tags.*' => 'exists:news_tags,id',
            'published_at' => 'nullable|date'
        ]);

        // Sanitasi input untuk mencegah XSS
        $validated['title'] = htmlspecialchars($validated['title'], ENT_QUOTES, 'UTF-8');
        $validated['excerpt'] = htmlspecialchars($validated['excerpt'], ENT_QUOTES, 'UTF-8');

        // Sanitasi content
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><h5><h6><blockquote><a>';
        $validated['content'] = strip_tags($validated['content'], $allowedTags);

        $validated['slug'] = $this->generateUniqueSlug($validated['title'], $article->id);

        // Handle image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }

            $validated['featured_image'] = $request->file('featured_image')
                ->store('news-images', 'public');
        }

        // Set published_at if status changed to published
        if (
            $validated['status'] === 'published' &&
            $article->status !== 'published' &&
            empty($validated['published_at'])
        ) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        // Sync tags
        if ($request->filled('tags')) {
            $article->tags()->sync($request->tags);
        } else {
            $article->tags()->detach();
        }

        return redirect()->route('blog.articles.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(NewsArticle $article)
    {
        // Delete image
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }

        $article->delete();

        return redirect()->route('blog.articles.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    public function toggleFeatured(NewsArticle $article)
    {
        $article->update([
            'is_featured' => !$article->is_featured
        ]);

        $status = $article->is_featured ? 'ditampilkan' : 'disembunyikan';

        return response()->json([
            'success' => true,
            'message' => "Artikel berhasil {$status} dari featured!",
            'is_featured' => $article->is_featured
        ]);
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        // Sanitasi title sebelum membuat slug
        $cleanTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $slug = Str::slug($cleanTitle);
        $originalSlug = $slug;
        $count = 1;

        while ($this->slugExists($slug, $ignoreId)) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    private function slugExists($slug, $ignoreId = null)
    {
        $query = NewsArticle::where('slug', $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }
}
