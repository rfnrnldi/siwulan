@extends('layouts.visitor.guest')

@section('title', '404 Not Found')
@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8" style="background-image: url('/img/cowboy-going-old-western-town.jpg'); background-size: cover; background-position: center;">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40 relative">
        <div class="relative text-center text-white mt-48">
            <h1 class="text-5xl font-bold">404</h1>
            <p class="text-3xl font-semibold mb-4">Page not found</p>
            <p class="mt-2 text-lg">Sorry, we couldn't find the page you're looking for.</p>
            <a href="/" class="mt-6 inline-block px-6 py-3 bg-white text-black font-semibold rounded-lg shadow-md hover:bg-gray-200 transition">Back to home</a>
        </div>
    </div>
</div>
@endsection
