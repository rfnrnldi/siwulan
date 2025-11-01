@extends('layouts.visitor.guest')

@section('title', 'Dalam Kota')

@section('content')
<div class="relative isolate px-6 pt-10 lg:px-8 bg-white">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <h1 class="text-center text-4xl font-bold text-gray-900 mb-10">Transportasi Dalam Kota</h1>
        <div class="grid grid-cols-1 lg:grid-cols-1 gap-12 items-start">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-6xl mx-auto">
                <div class="space-y-4">
                    <h1 class="text-xl font-semibold text-gray-900">BRT?</h1>
                    <p class="text-[18px] text-left text-gray-700">
                        <b>Bus Rapid Transit (BRT)</b> adalah sistem transportasi umum berbasis bus yang dirancang untuk
                        memberikan layanan secepat, seefisien, dan senyaman sistem kereta, namun dengan biaya
                        pembangunan dan operasional yang lebih rendah.
                        BRT biasanya memiliki jalur khusus (dedicated lane) yang hanya digunakan oleh bus BRT, sehingga
                        dapat menghindari kemacetan lalu lintas umum.
                        Sistem ini juga dilengkapi dengan halte modern, sistem pembayaran elektronik, jadwal operasional
                        yang teratur, dan aksesibilitas yang baik untuk semua kalangan termasuk penyandang disabilitas.
                        Tujuan utama BRT adalah meningkatkan kecepatan perjalanan, mengurangi waktu tunggu, meningkatkan
                        kenyamanan penumpang, serta mendorong lebih banyak masyarakat untuk beralih dari kendaraan
                        pribadi ke transportasi umum
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="relative isolate px-6 pt-10 lg:px-8 bg-blue-50" x-data="{ slide: 1 }">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div class="text-center">
                <img src="{{ asset('img/angkot.png') }}" alt="Angkot Cirebon" class="w-[70%] h-[60%] object-cover">
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-3xl mx-auto overflow-x-auto">
                <div class="mb-6 flex justify-between items-center">
                    <button @click="slide = 1"
                        :class="slide === 1 ? 'bg-[#0A3D91] text-white' : 'bg-gray-200 text-gray-700'"
                        class="w-full py-2 rounded-l-lg font-semibold transition duration-300">Tentang</button>
                    <button @click="slide = 2"
                        :class="slide === 2 ? 'bg-[#0A3D91] text-white' : 'bg-gray-200 text-gray-700'"
                        class="w-full py-2 rounded-r-lg font-semibold transition duration-300">Lintasan Jalan</button>
                </div>

                <div x-show="slide === 1" class="space-y-4">
                    <h2 class="text-xl font-semibold text-gray-900">Apa itu Trayek?</h2>
                    <p class="text-[18px] text-gray-700">
                        Trayek adalah lintasan kendaraan umum untuk pelayanan jasa angkutan orang dengan mobil penumpang
                        umum yang mempunyai asal dan tujuan perjalanan, lintasan, serta jadwal tetap.
                    </p>
                    <p class="text-[18px] font-normal text-gray-600">
                        <b>Angkot</b> adalah singkatan dari Angkutan Kota, yaitu kendaraan umum kecil yang digunakan
                        untuk mengangkut penumpang dalam kota.
                    </p>
                </div>

                <div x-show="slide === 2" class="overflow-x-auto max-h-[70vh]">
                    <table class="w-full text-sm text-left text-gray-700 bg-white mt-4">
                        <tbody>
                            @foreach ($data as $item)
                            <tr class="bg-white border-b border-gray-200">
                                <th scope="row" class="text-[20px] px-6 py-4 font-bold text-gray-900 whitespace-nowrap">
                                    {{ $item->kode_trayek }}
                                </th>
                            </tr>
                            <tr class="bg-white border-b border-gray-200">
                                <td class="text-[18px] px-6 py-4 text-gray-900">
                                    {{ $item->jalur_trayek }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
