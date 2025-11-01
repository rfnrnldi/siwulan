@extends('admin.dashboard')
@section('content')
    <div class="container-xxl">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Manajemen Data BRT</h4>
            </div>
            <div class="mt-3 mt-sm-0">
                <a href="{{ route('brt.create') }}" class="btn btn-primary">
                    <i data-feather="plus-circle" class="icon-xs me-1"></i> Tambah Data
                </a>
            </div>
        </div>

        <!-- start row -->
        <div class="row">
            <div class="col-md-12 col-xl-12">
                <div class="card overflow-hidden">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                                <i data-feather="map-pin" class="widgets-icons"></i>
                            </div>
                            <h5 class="card-title mb-0">DINAS PERHUBUNGAN KOTA CIREBON</h5>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Pesan Sukses -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Form Pencarian -->
                        <form action="{{ route('brt.search') }}" method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control"
                                    placeholder="Cari lokasi, jalan..." value="{{ request('keyword') ?? '' }}">
                                <button class="btn btn-primary" type="submit">
                                    <i data-feather="search" class="icon-xs"></i> Cari
                                </button>
                            </div>
                        </form>

                        <!-- Tabel BRT -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" style="font-size: 0.85rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th rowspan="2" class="text-center align-middle">id</th>
                                        <th rowspan="2" class="text-center align-middle">Nama Jalan</th>
                                        <th rowspan="2" class="text-center align-middle">Lokasi Pemberhentian_bus</th>
                                        <th rowspan="2" class="text-center align-middle">Titik Bus Stop Halte</th>
                                        <th rowspan="2" class="text-center align-middle">Jenis Prasarana</th>
                                        <th colspan="18" class="text-center">Jadwal</th>
                                        <th rowspan="2" class="text-center align-middle" style="width: 100px">Aksi</th>
                                    </tr>
                                    <tr>
                                        <!-- Header untuk rtt -->
                                        <th colspan="3" class="text-center border-bottom-0">rit_1</th>
                                        <th colspan="3" class="text-center border-bottom-0">rit_2</th>
                                        <th colspan="3" class="text-center border-bottom-0">rit_3</th>
                                        <th colspan="3" class="text-center border-bottom-0">rit_4</th>
                                        <th colspan="3" class="text-center border-bottom-0">rit_5</th>
                                        <th colspan="3" class="text-center border-bottom-0">rit_6</th>
                                    </tr>
                                    <tr>
                                        <th colspan="5" class="border-0"></th>
                                        <!-- Bus headers -->
                                        @for ($i = 0; $i < 6; $i++)
                                            <th class="text-center">bus_1</th>
                                            <th class="text-center">bus_2</th>
                                            <th class="text-center">bus_3</th>
                                        @endfor
                                        <th class="border-0"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($haltes as $halte)
                                        <tr>
                                            <td class="text-center">{{ $halte->id }}</td>
                                            <td>{{ $halte->nama_jalan }}</td>
                                            <td>{{ $halte->lokasi_pemberhentian_bus }}</td>
                                            <td>{{ $halte->titik_bus_stop_halte }}</td>
                                            <td class="text-center">{{ $halte->jenis_prasarana }}</td>

                                            @php
                                                $jadwalMatrix = $halte->getJadwalMatrix();
                                            @endphp

                                            <!-- Rute 1 -->
                                            @for ($bus = 1; $bus <= 3; $bus++)
                                                <td class="text-center">
                                                    @if (isset($jadwalMatrix[$bus][1]))
                                                        {{ \Carbon\Carbon::parse($jadwalMatrix[$bus][1])->format('H:i') }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </td>
                                            @endfor

                                            <!-- Rute 2 -->
                                            @for ($bus = 1; $bus <= 3; $bus++)
                                                <td class="text-center">
                                                    @if (isset($jadwalMatrix[$bus][2]))
                                                        {{ \Carbon\Carbon::parse($jadwalMatrix[$bus][2])->format('H:i') }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </td>
                                            @endfor

                                            <!-- Rute 3 -->
                                            @for ($bus = 1; $bus <= 3; $bus++)
                                                <td class="text-center">
                                                    @if (isset($jadwalMatrix[$bus][3]))
                                                        {{ \Carbon\Carbon::parse($jadwalMatrix[$bus][3])->format('H:i') }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </td>
                                            @endfor

                                            <!-- Rute 4 -->
                                            @for ($bus = 1; $bus <= 3; $bus++)
                                                <td class="text-center">
                                                    @if (isset($jadwalMatrix[$bus][4]))
                                                        {{ \Carbon\Carbon::parse($jadwalMatrix[$bus][4])->format('H:i') }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </td>
                                            @endfor

                                            <!-- Rute 5 -->
                                            @for ($bus = 1; $bus <= 3; $bus++)
                                                <td class="text-center">
                                                    @if (isset($jadwalMatrix[$bus][5]))
                                                        {{ \Carbon\Carbon::parse($jadwalMatrix[$bus][5])->format('H:i') }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </td>
                                            @endfor

                                            <!-- Rute 6 -->
                                            @for ($bus = 1; $bus <= 3; $bus++)
                                                <td class="text-center">
                                                    @if (isset($jadwalMatrix[$bus][6]))
                                                        {{ \Carbon\Carbon::parse($jadwalMatrix[$bus][6])->format('H:i') }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </td>
                                            @endfor

                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ route('brt.edit', $halte->id) }}"
                                                        class="btn btn-sm btn-warning me-1" title="Edit">
                                                        <i data-feather="edit" class="icon-xs"></i>
                                                    </a>
                                                    <form action="{{ route('brt.destroy', $halte->id) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                            title="Hapus">
                                                            <i data-feather="trash-2" class="icon-xs"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="24" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-xxl -->
@endsection

@section('css')
    <style>
        .table thead th {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .table tbody td {
            padding: 0.5rem;
            vertical-align: middle;
        }

        .table {
            width: 100%;
            white-space: nowrap;
        }
    </style>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // Feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>
@endsection
