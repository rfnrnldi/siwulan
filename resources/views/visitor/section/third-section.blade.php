<div id="transportasi-section" class="relative isolate px-6 pt-10 lg:px-8 bg-blue-50">
    <div class="mx-auto max-w-7xl py-24 sm:py-36 lg:py-40">
        <h4 class="text-xl sm:text-2xl lg:text-4xl font-semibold tracking-tight text-gray-900 mb-10 text-center">
            Jumlah Layanan Transportasi
        </h4>
        <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-4">
            <div
                class="mx-auto flex max-w-xs flex-col gap-y-4 scale-100 transition-transform duration-300 hover:scale-105">
                <dt class="text-base/7 text-gray-600">BRT (Bus Rapid Transit)</dt>
                <dd class="count order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl"
                    data-target="{{ $total_titik_brt }}">{{ $total_titik_brt }}</dd>
            </div>
            <div
                class="mx-auto flex max-w-xs flex-col gap-y-4 scale-100 transition-transform duration-300 hover:scale-105">
                <dt class="text-base/7 text-gray-600">AKDP</dt>
                <dd class="count order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl"
                    data-target="{{ $total_akdp }}">{{ $total_akdp }}</dd>
            </div>
            <div
                class="mx-auto flex max-w-xs flex-col gap-y-4 scale-100 transition-transform duration-300 hover:scale-105">
                <dt class="text-base/7 text-gray-600">AKAP (Antar Kota Antar Provinsi)</dt>
                <dd class="count order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl"
                    data-target="{{ $total_akap }}">{{ $total_akap }}</dd>
            </div>
            <div
                class="mx-auto flex max-w-xs flex-col gap-y-4 scale-100 transition-transform duration-300 hover:scale-105">
                <dt class="text-base/7 text-gray-600">Angkot</dt>
                <dd class="count order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl"
                    data-target="{{ $total_semua_angkot }}">{{ $total_semua_angkot }}</dd>
            </div>
        </dl>
    </div>
</div>
