@extends('admin.dashboard')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Data Shuttle Travel</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-all me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="mdi mdi-block-helper me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Search Form -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pencarian</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('shuttle.search') }}" method="GET">
                    <div class="form-row align-items-center">
                        <div class="col-sm-6 my-1">
                            <input type="text" class="form-control" id="keyword" name="keyword"
                                placeholder="Cari nama shuttle, tujuan, atau kontak PO" value="{{ e(request('keyword')) }}">
                        </div>
                        <div class="col-auto my-1">
                            <button type="submit" class="btn btn-primary">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="header-title">Daftar Shuttle Travel</h4>
                    <a href="{{ route('shuttle.create') }}" class="btn btn-primary waves-effect waves-light">
                        <i class="mdi mdi-plus-circle me-1"></i> Tambah Data
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Shuttle</th>
                                <th>Tujuan</th>
                                <th>Harga Tiket</th>
                                <th>Waktu Keberangkatan</th>
                                <th>Kontak PO</th>
                                <th>Keterangan</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shuttles as $index => $shuttle)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ e($shuttle->nama_shuttle) ?: '-' }}</td>
                                    <td>{{ e($shuttle->tujuan) ?: '-' }}</td>
                                    <td>{{ $shuttle->harga_tiket ? 'Rp ' . number_format($shuttle->harga_tiket, 0, ',', '.') : '-' }}
                                    </td>
                                    <td>
                                        @if ($shuttle->waktu_keberangkatan)
                                            @php
                                                $waktu = explode(' - ', $shuttle->waktu_keberangkatan);
                                                $waktuLimit = array_slice($waktu, 0, 3);
                                            @endphp

                                            @foreach ($waktuLimit as $jam)
                                                <span class="badge bg-primary me-1 mb-1">{{ e($jam) }}</span>
                                            @endforeach

                                            @if (count($waktu) > 3)
                                                <br><span class="badge bg-secondary">+{{ count($waktu) - 3 }}
                                                    lainnya</span>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ e($shuttle->kontak_po) ?: '-' }}</td>
                                    <td>{{ $shuttle->ket ? e(Str::limit($shuttle->ket, 30)) : '-' }}</td>
                                    <td>{{ $shuttle->alamat ? e(Str::limit($shuttle->alamat, 40)) : '-' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('shuttle.show', $shuttle->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route('shuttle.edit', $shuttle->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i data-feather="edit"></i>
                                            </a>
                                            <form action="{{ route('shuttle.destroy', $shuttle->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $shuttle->id }}">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Konfirmasi Delete -->
                                <div id="deleteModal{{ $shuttle->id }}" class="modal fade" tabindex="-1" role="dialog"
                                    aria-labelledby="deleteModalLabel{{ $shuttle->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-danger">
                                                <h4 class="modal-title" id="deleteModalLabel{{ $shuttle->id }}">Konfirmasi
                                                    Hapus</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-hidden="true"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center">
                                                    <i class="fe-alert-triangle display-4 text-danger"></i>
                                                    <h4 class="mt-2">Apakah Anda yakin?</h4>
                                                    <p class="mt-3">Data shuttle <strong>{{ e($shuttle->nama_shuttle) }}
                                                            dengan tujuan
                                                            {{ e($shuttle->tujuan) }}</strong>
                                                        akan dihapus dari sistem. Tindakan ini tidak dapat dibatalkan!</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('shuttle.destroy', ['shuttle' => $shuttle->id]) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Ya, Hapus Data</button>
                                                </form>
                                            </div>
                                        </div><!-- /.modal-content -->
                                    </div><!-- /.modal-dialog -->
                                </div><!-- /.modal -->
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data shuttle travel</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
@endpush
