@extends('layouts.visitor.guest')

@section('title', 'Dalam Kota')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <div class="bg-white border border-gray-300 rounded-lg shadow-lg p-10 w-full">
            <h1 class="text-center text-4xl font-bold text-gray-900 mb-10">AKDP (Antar Kota Dalam Provinsi)</h1>
            <p class="text-gray-700 text-justify sm:text-center text-lg mb-8">
                Layanan AKDP (Antar Kota Dalam Provinsi) adalah transportasi darat yang melayani perjalanan antar
                kota di dalam satu provinsi.
                Layanan ini menjadi solusi praktis dan ekonomis untuk mobilitas harian maupun perjalanan kerja atau
                kunjungan keluarga.
                Kami menyediakan informasi lengkap dan akurat mengenai jadwal keberangkatan, tarif, rute perjalanan,
                serta kontak PO (Perusahaan Otobus) untuk kenyamanan dan kemudahan Anda.
                <a href="/view-jadwal-akdp" class="text-[#0A3D91] font-semibold underline ml-1">
                    Lihat Semua Jadwal AKDP
                </a>
                Atau Cari Tujuan dan Nama Bus dibawah ini
            </p>
            <form action="{{ route('search-view-akdp') }}" method="GET" class="max-w-2xl mx-auto mb-10" onsubmit="return validateSearch()">
                @csrf
                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden shadow-sm bg-white">
                    <input type="text" name="query" id="searchInput" placeholder="Cari bus atau tujuan..."
                        value="{{ request('query') }}" class="w-full px-4 py-3 text-gray-700 focus:outline-none" />
                    <button type="submit" class="bg-[#0A3D91] text-white px-6 py-3 hover:bg-[#08306e] transition">
                        Cari
                    </button>
                </div>
            </form>
            @if(request('query'))
                @if($results->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8">
                        @foreach($results as $item)
                            <div class="bg-white border border-gray-300 rounded-lg shadow-lg overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-xl">
                                <div class="p-4">
                                    <h3 class="text-lg font-bold text-[#FF4500]">{{ $item->bus_shuttle }}</h3>
                                    <p class="text-gray-600 mt-2">Tujuan: <strong>Cirebon - {{ $item->tujuan }}</strong></p>
                                    <p class="text-gray-600 mt-2">Tarif: <strong>{{ 'Rp. ' . number_format($item->tarif, 0, ',', '.') }}</strong></p>
                                    <p class="text-gray-600 mt-2">Waktu Kedatangan: <strong>{{ $item->waktu_kedatangan }}</strong></p>
                                    <p class="text-gray-600 mt-2">Waktu Keberangkatan: <strong>{{ $item->waktu_keberangkatan }}</strong></p>
                                    <p class="text-gray-600 mt-2">Kontak PO: <strong>{{ $item->kontak_po }} ({{ $item->nama_po }})</strong></p>
                                    <p class="text-gray-600 mt-2">Keterangan: <strong>{{ $item->keterangan }}</strong></p>
                                    <p class="text-gray-600 mt-2">Terakhir di Update: <strong>{{ \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y H:i') }}</strong></p>
                                    <a href="https://wa.me/{{ $item->kontak_po }}" target="_blank"
                                        class="mt-6 block text-center w-full bg-[#0A3D91] text-white py-3 rounded-lg text-lg font-semibold hover:bg-[#08306e] transition duration-300">
                                        Hubungi PO via WhatsApp
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-gray-500 text-lg">Tidak ditemukan hasil untuk <strong>{{ request('query') }}</strong>.</p>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
    function validateSearch() {
        const input = document.getElementById('searchInput');
        if (!input.value.trim()) {
            alert('Silakan masukkan kata kunci pencarian.');
            return false;
        }
        return true;
    }
</script>
@endsection
