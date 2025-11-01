@extends('admin.dashboard')
@section('content')
    <div class="container-xxl">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Edit Data BRT</h4>
            </div>
            <div class="mt-3 mt-sm-0">
                <a href="{{ route('brt.index') }}" class="btn btn-secondary">
                    <i data-feather="arrow-left" class="icon-xs me-1"></i> Kembali
                </a>
            </div>
        </div>

        <!-- start row -->
        <div class="row">
            <div class="col-md-12 col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                                <i data-feather="edit" class="widgets-icons"></i>
                            </div>
                            <h5 class="card-title mb-0">Form Edit Data BRT</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h5 class="fw-semibold">Terjadi Kesalahan!</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('brt.update', $brt->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card border">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="card-title mb-0 text-white">Informasi Halte</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="nama_jalan" class="form-label">Nama Jalan <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="nama_jalan"
                                                            name="nama_jalan"
                                                            value="{{ old('nama_jalan', $brt->nama_jalan) }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="lokasi_pemberhentian_bus" class="form-label">Lokasi
                                                            Pemberhentian Bus <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control"
                                                            id="lokasi_pemberhentian_bus" name="lokasi_pemberhentian_bus"
                                                            value="{{ old('lokasi_pemberhentian_bus', $brt->lokasi_pemberhentian_bus) }}"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="titik_bus_stop_halte" class="form-label">Titik Bus
                                                            Stop/Halte</label>
                                                        <textarea class="form-control" id="titik_bus_stop_halte" name="titik_bus_stop_halte" rows="3">{{ old('titik_bus_stop_halte', $brt->titik_bus_stop_halte) }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="jenis_prasarana" class="form-label">Jenis Prasarana
                                                            <span class="text-danger">*</span></label>
                                                        <select class="form-select" id="jenis_prasarana"
                                                            name="jenis_prasarana" required>
                                                            <option value="">-- Pilih Jenis --</option>
                                                            <option value="BUS STOP"
                                                                {{ old('jenis_prasarana', $brt->jenis_prasarana) == 'BUS STOP' ? 'selected' : '' }}>
                                                                BUS STOP</option>
                                                            <option value="HALTE"
                                                                {{ old('jenis_prasarana', $brt->jenis_prasarana) == 'HALTE' ? 'selected' : '' }}>
                                                                HALTE</option>
                                                            <option value="SHELTER"
                                                                {{ old('jenis_prasarana', $brt->jenis_prasarana) == 'SHELTER' ? 'selected' : '' }}>
                                                                SHELTER</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Jadwal Section -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="card border">
                                        <div class="card-header bg-info text-white">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5 class="card-title mb-0 text-white">Jadwal BRT</h5>
                                                <button type="button" onclick="tambahJadwal()"
                                                    class="btn btn-sm btn-light">
                                                    <i data-feather="plus" class="icon-xs"></i> Tambah Jadwal
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Bus</th>
                                                            <th>Rute</th>
                                                            <th>Waktu</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="jadwalContainer">
                                                        @forelse($brt->jadwal as $index => $jadwal)
                                                            <tr class="jadwal-item">
                                                                <td>
                                                                    <select name="jadwal[{{ $index }}][nomor_bus]"
                                                                        class="form-select">
                                                                        @foreach ($buses as $bus)
                                                                            <option value="{{ $bus }}"
                                                                                {{ $jadwal->nomor_bus == $bus ? 'selected' : '' }}>
                                                                                Bus {{ $bus }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="jadwal[{{ $index }}][nomor_rute]"
                                                                        class="form-select">
                                                                        @foreach ($rutes as $rute)
                                                                            <option value="{{ $rute }}"
                                                                                {{ $jadwal->nomor_rute == $rute ? 'selected' : '' }}>
                                                                                Rute {{ $rute }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="time"
                                                                        name="jadwal[{{ $index }}][waktu]"
                                                                        class="form-control"
                                                                        value="{{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}">
                                                                </td>
                                                                <td>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger btn-remove-jadwal"
                                                                        {{ $index == 0 ? 'disabled' : '' }}>
                                                                        <i data-feather="trash-2" class="icon-xs"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr class="jadwal-item">
                                                                <td>
                                                                    <select name="jadwal[0][nomor_bus]"
                                                                        class="form-select">
                                                                        @foreach ($buses as $bus)
                                                                            <option value="{{ $bus }}">Bus
                                                                                {{ $bus }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="jadwal[0][nomor_rute]"
                                                                        class="form-select">
                                                                        @foreach ($rutes as $rute)
                                                                            <option value="{{ $rute }}">Rute
                                                                                {{ $rute }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="time" name="jadwal[0][waktu]"
                                                                        class="form-control">
                                                                </td>
                                                                <td>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger btn-remove-jadwal"
                                                                        disabled>
                                                                        <i data-feather="trash-2" class="icon-xs"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row mt-4">
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i data-feather="save" class="icon-xs me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-xxl -->
@endsection

@section('js')
    <script>
        // Inisialisasi jadwal index
        var jadwalIndex = {{ $brt->jadwal->count() > 0 ? $brt->jadwal->count() - 1 : 0 }};

        // Fungsi untuk menambah jadwal
        function tambahJadwal() {
            jadwalIndex++;

            var newRow = `
            <tr class="jadwal-item">
                <td>
                    <select name="jadwal[${jadwalIndex}][nomor_bus]" class="form-select">
                        @foreach ($buses as $bus)
                        <option value="{{ $bus }}">Bus {{ $bus }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="jadwal[${jadwalIndex}][nomor_rute]" class="form-select">
                        @foreach ($rutes as $rute)
                        <option value="{{ $rute }}">Rute {{ $rute }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="time" name="jadwal[${jadwalIndex}][waktu]" class="form-control">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-remove-jadwal">
                        <i data-feather="trash-2" class="icon-xs"></i>
                    </button>
                </td>
            </tr>
        `;

            document.getElementById('jadwalContainer').insertAdjacentHTML('beforeend', newRow);

            // Inisialisasi ulang feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }

        // Fungsi untuk menghapus jadwal (menggunakan event delegation)
        document.addEventListener('click', function(e) {
            if (e.target && (e.target.classList.contains('btn-remove-jadwal') ||
                    (e.target.parentElement && e.target.parentElement.classList.contains('btn-remove-jadwal')))) {
                // Temukan tombol hapus
                var btn = e.target.classList.contains('btn-remove-jadwal') ? e.target : e.target.parentElement;

                // Cek apakah tombol disabled
                if (!btn.hasAttribute('disabled')) {
                    // Hapus baris jadwal
                    var row = btn.closest('.jadwal-item');
                    if (row) {
                        row.remove();
                    }
                }
            }
        });
    </script>
@endsection
