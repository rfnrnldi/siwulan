@extends('layouts.visitor.guest')

@section('title', 'Detail Berita')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8 bg-white">
    <div class="mx-auto max-w-4xl py-20">
        <div class="mb-10">
            <a href="/berita" class="inline-block mb-6 text-[#0A3D91] hover:underline">
                ← Kembali ke Halaman Berita
            </a>

            @if ($article->featured_image)
                <img src="{{ Storage::url($article->featured_image) }}" class="w-full h-[400px] object-cover rounded-lg mb-8">
            @endif

            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

            <div class="text-gray-500 text-sm flex flex-col md:flex-row md:justify-between mb-6">
                <div>
                    <p><span class="font-semibold">{{ $article->author->name }}</span> • {{ $article->created_at->format('d F Y H:i') }}</p>
                </div>
                <div>
                    <p>{{ number_format($article->views_count) }} views • {{ $article->reading_time ?? 5 }} menit baca</p>
                </div>
            </div>

            <div class="bg-gray-100 p-4 rounded mb-6">
                <h2 class="text-base font-semibold mb-2 text-gray-700">Ringkasan:</h2>
                <p class="text-gray-700">{{ $article->excerpt }}</p>
            </div>

            <div class="prose max-w-none text-justify mb-8">
                {!! nl2br(e($article->content)) !!}
            </div>

            @if ($article->tags->count() > 0)
                <div class="mb-6">
                    <h2 class="text-base font-semibold mb-2 text-gray-700">Tags:</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <span class="inline-block bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white border-t pt-6 mt-10 text-sm text-gray-500">
                <p>Status:
                    @if ($article->status == 'published')
                        <span class="text-green-600 font-semibold">Published</span>
                    @elseif($article->status == 'draft')
                        <span class="text-gray-600 font-semibold">Draft</span>
                    @else
                        <span class="text-red-600 font-semibold">Archived</span>
                    @endif
                </p>
                <p>Kategori:
                    <span class="font-semibold" style="color: white; background-color: {{ $article->category->color }}; padding: 2px 8px; border-radius: 4px;">
                        {{ $article->category->name }}
                    </span>
                </p>
                <p>Slug: <code>{{ $article->slug }}</code></p>
                @if ($article->published_at)
                    <p>Tanggal Publish: {{ $article->published_at->format('d F Y H:i') }}</p>
                @endif
                <p>Terakhir Update: {{ $article->updated_at->format('d F Y H:i') }}</p>
                @if ($article->is_featured)
                    <p><span class="inline-block bg-yellow-400 text-white px-2 py-1 rounded mt-2">Artikel Unggulan</span></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
