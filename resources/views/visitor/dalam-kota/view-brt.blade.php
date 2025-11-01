@extends('layouts.visitor.guest')

@section('title', 'Hasil Pencarian Jalur Trayek')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8">
    <div class="mx-auto max-w-7xl py-12 sm:py-16 lg:py-20">

        <h1 class="text-center text-4xl font-bold text-gray-900 mb-6">Rekomendasi Tempat BRT Berhenti</h1>

        @if($results->isEmpty())
        <div class="text-center text-gray-600 text-lg mt-10">
            Jadwal sedang sibuk atau Istirahat <span class="font-semibold">"{{ request('query') }}"</span>.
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
                        {{ $item->nama_jalan }}
                    </h3>
                    <p class="text-gray-700 text-md">
                        {{ $item->lokasi_pemberhentian_bus }}
                    </p>
                    <p class="text-gray-700 text-md">
                        {{ $item->titik_bus_stop_halte }}
                    </p>
                    <p class="text-gray-700 text-md">
                        Jadwal: {{ $item->waktu }}
                    </p>
                    <p class="text-gray-700 text-md font-semibold">
                        @if ($item->estimasi_menit < 0)
                            Telah lewat {{ abs($item->estimasi_menit) }} menit
                        @else
                            {{ $item->estimasi_menit }} menit lagi
                        @endif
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
