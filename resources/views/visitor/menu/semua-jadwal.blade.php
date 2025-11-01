@extends('layouts.visitor.guest')

@section('title', 'Semua Jadwal Transportasi')

@section('content')

<div class="relative isolate px-6 pt-10 lg:px-8 bg-white">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40 ">
        <h4 class="text-xl sm:text-2xl lg:text-4xl font-semibold tracking-tight text-gray-900 mb-4 text-center">
           Semua Jadwal
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">
            <a href="/view-jadwal-akap" class="block bg-white border border-gray-300 rounded-lg p-6 shadow-md hover:shadow-lg hover:bg-gray-50 transition duration-300">
                <div class="flex items-start gap-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#0A3D91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h1l1-2h13l1 2h1m-4 0v10m-6-10v10m-6-10v10m16 0H2" />
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">AKAP</h3>
                        <p class="text-gray-600 mt-1">Angkutan Antar Kota Antar Provinsi dengan rute jarak jauh dan jaringan luas.</p>
                    </div>
                </div>
            </a>

            <a href="/view-jadwal-akdp" class="block bg-white border border-gray-300 rounded-lg p-6 shadow-md hover:shadow-lg hover:bg-gray-50 transition duration-300">
                <div class="flex items-start gap-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#0A3D91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A2 2 0 013 15.382V6.618a2 2 0 01.553-1.382L9 2m6 0l5.447 2.724A2 2 0 0121 6.618v8.764a2 2 0 01-.553 1.382L15 20M9 2v18m6-18v18" />
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">AKDP</h3>
                        <p class="text-gray-600 mt-1">Angkutan Antar Kota Dalam Provinsi untuk rute lokal dalam satu provinsi.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
