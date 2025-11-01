<div class="relative isolate px-6 pt-10 lg:px-8">
    <div class="mx-auto max-w-7xl py-16 sm:py-24 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-left">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">Layanan Transportasi Lebih
                    Mudah</h1>
                <p class="mt-6 text-base text-gray-600 sm:text-lg lg:text-xl">
                    Kelola perjalanan Anda dengan <b>SIWULAN</b>. Dapatkan informasi jadwal, rute, dan tarif angkutan
                    dengan cepat dan akurat.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row sm:items-center gap-4">
                    <a href="/view-semua-jadwal"
                        class="rounded-[16px] px-6 py-3 text-base sm:text-lg font-semibold bg-[#0A3D91] text-white hover:bg-[#08306e] transition duration-300 text-center">
                        Lihat Semua Jadwal
                    </a>
                </div>
            </div>
            <div class="bg-gray-100 px-6 sm:px-8 py-4 sm:py-6 rounded-2xl shadow-lg max-w-lg mx-5 sm:mx-auto"
                x-data="{ slide: 1 }">
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 mb-4 sm:mb-6">
                    <h4
                        class="text-lg sm:text-2xl lg:text-3xl font-semibold tracking-tight text-gray-900 text-center sm:text-left">
                        Yuk cari Angkutan Umum di sini
                    </h4>
                </div>

                <div class="mb-4 sm:mb-6 flex justify-between items-center text-sm sm:text-base">
                    <button @click="slide = 1"
                        :class="slide === 1 ? 'bg-[#0A3D91] text-white' : 'bg-gray-200 text-gray-700'"
                        class="w-1/3 py-2 rounded-l-lg font-semibold transition duration-300">
                        Angkot
                    </button>
                    <button @click="slide = 2"
                        :class="slide === 2 ? 'bg-[#0A3D91] text-white' : 'bg-gray-200 text-gray-700'"
                        class="w-1/3 py-2 font-semibold transition duration-300">
                        Bus
                    </button>
                    <button @click="slide = 3"
                        :class="slide === 3 ? 'bg-[#0A3D91] text-white' : 'bg-gray-200 text-gray-700'"
                        class="w-1/3 py-2 rounded-r-lg font-semibold transition duration-300">
                        BRT
                    </button>
                </div>

                <div class="flex flex-col gap-4 text-sm sm:text-base">
                    <div x-show="slide === 1" class="space-y-4">
                        <form id="searchFormTrayek" action="{{ route('search-view-trayek') }}" method="GET"
                            onsubmit="return validateSearch()" class="flex flex-col gap-4">
                            @csrf
                            <div class="flex items-center border border-gray-300 rounded-lg shadow-sm bg-white">
                                <input type="text" name="query" placeholder="Cari kode trayek atau nama jalan..."
                                    value="{{ request('query') }}"
                                    class="w-full px-4 py-2 sm:py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#1E71FA]" />
                            </div>
                            <button type="submit"
                                class="w-full bg-[#0A3D91] text-white py-2 sm:py-3 rounded-lg text-sm sm:text-lg font-semibold hover:bg-[#08306e] transition duration-300">
                                Cari Jadwal Trayek
                            </button>
                        </form>
                    </div>

                    <div x-show="slide === 2" class="space-y-4">
                        <form id="busForm" action="{{ route('search-view-akap') }}" method="GET"
                            onsubmit="return validateSearch()" class="flex flex-col gap-4">
                            @csrf

                            <select id="busSelect"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 sm:py-3 bg-gray-200 focus:border-[#1E71FA] focus:ring-2 focus:ring-[#1E71FA]">
                                <option value="{{ route('search-view-akdp') }}">Bus AKDP</option>
                                <option value="{{ route('search-view-akap') }}">Bus AKAP</option>
                            </select>

                            <input type="text" name="query" placeholder="Nama bus atau tujuan..."
                                value="{{ request('query') }}"
                                class="w-full px-4 py-2 sm:py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#1E71FA]" />

                            <button type="submit"
                                class="w-full bg-[#0A3D91] text-white py-2 sm:py-3 rounded-lg text-sm sm:text-lg font-semibold hover:bg-[#08306e] transition duration-300">
                                Cari Jadwal Bus
                            </button>
                        </form>

                        <script>
                            const select = document.getElementById('busSelect');
                            const form = document.getElementById('busForm');

                            select.addEventListener('change', function () {
                                form.action = this.value;
                            });
                        </script>

                    </div>

                    <div x-show="slide === 3" class="space-y-4">
                        <form id="searchFormBRT" action="{{ route('search-view-brt') }}" method="GET"
                            class="flex flex-col gap-4">
                            @csrf
                            <div class="flex items-center border border-gray-300 rounded-lg shadow-sm bg-white">
                                <input type="text" name="halte" placeholder="Titik Lokasi Pemberhentian"
                                    value="{{ request('halte') }}"
                                    class="w-full px-4 py-2 sm:py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#1E71FA]" />
                            </div>
                            <input type="hidden" id="waktuInput" name="waktu" value="{{ request('waktu') }}" />
                            <p class="text-center text-sm text-gray-600">Waktu saat ini: <span id="currentTime"></span>
                            </p>
                            <button type="submit"
                                class="w-full bg-[#0A3D91] text-white py-2 sm:py-3 rounded-lg text-sm sm:text-lg font-semibold hover:bg-[#08306e] transition duration-300">
                                Cari Titik Lokasi Pemberhentian
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.onload = function() {
    const input = document.getElementById('waktuInput');
    const now = new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' });
    const jakartaTime = new Date(now);
    const currentHours = String(jakartaTime.getHours()).padStart(2, '0');
    const currentMinutes = String(jakartaTime.getMinutes()).padStart(2, '0');
    document.getElementById('currentTime').textContent = `${currentHours}:${currentMinutes}`;
    jakartaTime.setMinutes(jakartaTime.getMinutes() + 15);
    const estimatedHours = String(jakartaTime.getHours()).padStart(2, '0');
    const estimatedMinutes = String(jakartaTime.getMinutes()).padStart(2, '0');
    input.value = `${estimatedHours}:${estimatedMinutes}`;
    }
</script>
