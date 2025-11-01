@extends('layouts.visitor.guest')

@section('title', 'Berita SIWULAN')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8 bg-white">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <h1 class="text-center text-4xl font-bold text-gray-900 mb-10">Berita Terkini</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($articles as $article)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-xl flex flex-col h-full">
                @if ($article->featured_image)
                <img src="{{ Storage::url($article->featured_image) }}" class="w-full h-64 object-cover">
                @endif

                <div class="flex flex-col justify-between flex-1 p-4">
                    <div>
                        <h3 class="text-lg font-bold text-[#FF4500]">{{ $article->title }}</h3>
                        <p class="text-gray-600 mt-2">{{ Str::limit($article->excerpt, 150) }}</p>
                    </div>
                    <a href="{{ route('berita.show', $article) }}" class="mt-6 block text-center w-full bg-[#0A3D91] text-white py-3 rounded-lg text-lg font-semibold hover:bg-[#08306e] transition duration-300">
                        Lihat Selengkapnya
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
