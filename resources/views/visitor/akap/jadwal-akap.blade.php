@extends('layouts.visitor.guest')

@section('title', 'Jadwal AKAP')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8" x-data="{ slide: 1 }">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <h1 class="text-center text-4xl font-bold text-gray-900 mb-10">Jadwal AKAP (Antar Kota Antar Provinsi)</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8">
            @foreach ($data as $item)
            <div
                class="bg-white border border-gray-300 rounded-lg shadow-lg overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-xl">
                <div class="p-4">
                    <h3 class="text-lg font-bold text-[#FF4500]">{{ $item->bus_shuttle }}</h3>
                    <p class="text-gray-600 mt-2">Tujuan: <strong>Cirebon - {{ $item->tujuan }}</strong></p>
                    <p class="text-gray-600 mt-2">Tarif: <strong>{{ 'Rp. ' . number_format($item->tarif, 0, ',', '.')
                            }}</strong></p>
                    <p class="text-gray-600 mt-2">Waktu Kedatangan: <strong>{{ $item->waktu_kedatangan }}</strong></p>
                    <p class="text-gray-600 mt-2">Waktu Keberangkatan: <strong>{{ $item->waktu_keberangkatan }}</strong>
                    </p>
                    <p class="text-gray-600 mt-2">Kontak PO: <strong>{{ $item->kontak_po }} ({{ $item->nama_po
                            }})</strong></p>
                    <p class="text-gray-600 mt-2">Keterangan: <strong>{{ $item->keterangan }}</strong></p>
                    <p class="text-gray-600 mt-2">Terakhir di Update: <strong>{{
                            \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y H:i') }}</strong></p>
                    <a href="https://wa.me/{{ $item->kontak_po }}" target="_blank"
                        class="mt-6 block text-center w-full bg-[#0A3D91] text-white py-3 rounded-lg text-lg font-semibold hover:bg-[#08306e] transition duration-300">
                        Hubungi PO via WhatsApp
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8 text-center">
            <div class="inline-block">
                {{ $data->appends(request()->input())->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection
