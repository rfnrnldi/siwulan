@extends('layouts.visitor.guest')

@section('title', 'Hasil Pencarian Jalur Trayek')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8">
    <div class="mx-auto max-w-7xl py-12 sm:py-16 lg:py-20">
        <h1 class="text-center text-4xl font-bold text-gray-900 mb-6">Cari Jalur Trayek Angkot</h1>
        <div class="flex justify-center mb-10">
            <form action="{{ route('search-view-trayek') }}" method="GET" class="w-full max-w-2xl flex flex-col sm:flex-row gap-4" onsubmit="return validateSearch()">
                @csrf
                <input type="text" name="query" id="searchInput" placeholder="Masukkan kode trayek atau nama jalan..." value="{{ request('query') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <button type="submit" class="w-full sm:w-auto bg-[#0A3D91] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#08306e] transition duration-300">
                    Cari
                </button>
            </form>
        </div>

        @if($results->isEmpty())
            <div class="text-center text-gray-600 text-lg mt-10">
                Tidak ada hasil ditemukan untuk pencarian <span class="font-semibold">"{{ request('query') }}"</span>.
            </div>
        @else
            <h2 class="text-2xl font-semibold text-gray-800 text-center mb-8">
                Menampilkan {{ $results->count() }} hasil untuk <span class="text-blue-600">"{{ request('query') }}"</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-8">
                @foreach ($results as $item)
                <div class="bg-white border border-gray-300 rounded-lg shadow-lg overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-xl">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            {{ $item->kode_trayek }}
                        </h3>
                        <p class="text-gray-700 text-md">
                            {{ $item->jalur_trayek }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

    </div>
</div>

<script>
function validateSearch() {
    var input = document.getElementById('searchInput').value;
    if (input.trim() === '') {
        alert('Silakan masukkan kata kunci pencarian.');
        return false;
    }
    return true;
}
</script>
@endsection
