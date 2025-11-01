@extends('layouts.visitor.guest')

@section('title', 'Tentang Kami')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8 bg-white">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <div class="text-center">
            <h2 class="text-4xl font-bold text-gray-900">Tentang</h2>
        </div>

        <div class="text-center p-6">
            <p class="text-lg font-semibold text-gray-700">
                Sistem Informasi <span class="font-bold text-gray-900">W</span>adah Untuk Layanan
                <span class="font-bold text-gray-900">A</span>ngkutan
            </p>
        </div>

        <div class="flex justify-center p-6 ">
            <div class="w-full max-w-5xl rounded-lg ">
                <div class="flex flex-col lg:flex-row items-start gap-8">
                    <h2 class="text-xl font-semibold w-full lg:w-1/4 text-gray-900 mt-8">Siapa Kami?</h2>
                    <div class="border-l-4 border-[#0A3D91] pl-6 w-full lg:w-3/4 text-gray-700 leading-relaxed">
                        <p>
                            <span class="font-bold text-gray-900">SIWULAN</span> (Sistem Informasi Wadah Untuk Layanan Angkutan)
                            adalah platform digital inovatif yang dikembangkan khusus untuk meningkatkan layanan transportasi umum di Kota Cirebon.
                            Diluncurkan pada tahun 2025, SIWULAN hadir sebagai solusi terpadu untuk menghubungkan masyarakat dengan layanan angkutan umum,
                            memberikan informasi jadwal real-time, dan meningkatkan efisiensi sistem transportasi kota.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
