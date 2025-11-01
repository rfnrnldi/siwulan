@extends('admin.dashboard')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Detail Shuttle Travel</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Detail Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Informasi Shuttle Travel</h6>
                    <div class="btn-group">
                        <a href="{{ route('shuttle.edit', $shuttle->id) }}" class="btn btn-warning btn-sm">
                            <i class="mdi mdi-pencil me-1"></i>Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#deleteModal">
                            <i class="mdi mdi-delete me-1"></i>Hapus
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td style="width: 40%"><strong>Nama Shuttle</strong></td>
                                <td>: {{ $shuttle->nama_shuttle }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tujuan</strong></td>
                                <td>: {{ $shuttle->tujuan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga Tiket</strong></td>
                                <td>: <span class="badge bg-success fs-6">Rp
                                        {{ number_format($shuttle->harga_tiket, 0, ',', '.') }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Kontak PO</strong></td>
                                <td>: {{ $shuttle->kontak_po ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td style="width: 40%"><strong>Waktu Keberangkatan</strong></td>
                                <td>:
                                    @if ($shuttle->waktu_keberangkatan)
                                        @php
                                            $waktu = explode(' - ', $shuttle->waktu_keberangkatan);
                                        @endphp
                                        <div class="mt-1">
                                            @foreach ($waktu as $jam)
                                                <span class="badge bg-primary me-1 mb-1">{{ $jam }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Keterangan</strong></td>
                                <td>: {{ $shuttle->ket ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Alamat</strong></td>
                                <td>: {{ $shuttle->alamat ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                @if ($shuttle->alamat)
                    <div class="mt-4">
                        <h5 class="border-bottom pb-2">Lokasi</h5>
                        <div class="alert alert-info">
                            <i class="mdi mdi-map-marker me-2"></i>
                            {{ $shuttle->alamat }}
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-start mt-4">
                    <a href="{{ route('shuttle.index') }}" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Delete -->
        <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header modal-colored-header bg-danger">
                        <h4 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center">
                            <i class="fe-alert-triangle display-4 text-danger"></i>
                            <h4 class="mt-2">Apakah Anda yakin?</h4>
                            <p class="mt-3">Data shuttle <strong>{{ $shuttle->nama_shuttle }} dengan tujuan
                                    {{ $shuttle->tujuan }}</strong>
                                akan dihapus dari sistem. Tindakan ini tidak dapat dibatalkan!</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('shuttle.destroy', $shuttle->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Ya, Hapus Data</button>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
    </div>
@endsection
