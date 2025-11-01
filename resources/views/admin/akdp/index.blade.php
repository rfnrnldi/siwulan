@extends('admin.dashboard')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Data AKDP</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-all me-2"></i>
                {{ e(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="mdi mdi-block-helper me-2"></i>
                {{ e(session('error')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Search Form -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pencarian</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('akdp.search') }}" method="GET">
                    <div class="form-row align-items-center">
                        <div class="col-sm-6 my-1">
                            <input type="text" class="form-control" id="keyword" name="keyword"
                                placeholder="Cari tujuan, nama PO, bus/shuttle" value="{{ e(request('keyword')) }}">
                            {{-- ← TAMBAH INI --}}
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
                    <h4 class="header-title">Daftar AKDP</h4>
                    <a href="{{ route('akdp.create') }}" class="btn btn-primary waves-effect waves-light">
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
                                <th>Bus/Shuttle</th>
                                <th>Tujuan</th>
                                <th>Tarif</th>
                                <th>Waktu Kedatangan</th>
                                <th>Waktu Keberangkatan</th>
                                <th>Kontak PO</th>
                                <th>Nama PO</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($akdps as $index => $akdp)
                                <tr>
                                    <td>{{ ($akdps->currentPage() - 1) * $akdps->perPage() + $index + 1 }}</td>
                                    <td>{{ e($akdp->bus_shuttle) ?? '-' }}</td>
                                    <td>{{ e($akdp->tujuan) ?? '-' }}</td>
                                    <td>{{ $akdp->tarif ? 'Rp ' . number_format($akdp->tarif, 0, ',', '.') : '-' }}</td>
                                    <td>{{ $akdp->waktu_kedatangan ? \Carbon\Carbon::createFromFormat('H:i:s', $akdp->waktu_kedatangan)->format('H:i') : '-' }}
                                    </td>
                                    <td>{{ $akdp->waktu_keberangkatan ? \Carbon\Carbon::createFromFormat('H:i:s', $akdp->waktu_keberangkatan)->format('H:i') : '-' }}
                                    </td>
                                    <td>{{ e($akdp->kontak_po) ?? '-' }}</td>
                                    <td>{{ e($akdp->nama_po) ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('akdp.show', $akdp->id) }}" class="btn btn-info btn-sm">
                                                <i data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route('akdp.edit', $akdp->id) }}" class="btn btn-warning btn-sm">
                                                <i data-feather="edit"></i>
                                            </a>
                                            <form action="{{ route('akdp.destroy', $akdp->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $akdp->id }}">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Konfirmasi Delete - PINDAHKAN KE DALAM LOOP -->
                                <div id="deleteModal{{ $akdp->id }}" class="modal fade" tabindex="-1" role="dialog"
                                    aria-labelledby="deleteModalLabel{{ $akdp->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-danger">
                                                <h4 class="modal-title" id="deleteModalLabel{{ $akdp->id }}">Konfirmasi
                                                    Hapus</h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-hidden="true"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center">
                                                    <i class="fe-alert-triangle display-4 text-danger"></i>
                                                    <h4 class="mt-2">Apakah Anda yakin?</h4>
                                                    <p class="mt-3">Data AKDP <strong>{{ e($akdp->bus_shuttle) }} dengan
                                                            tujuan {{ e($akdp->tujuan) }}</strong>
                                                        akan dihapus dari sistem. Tindakan ini tidak dapat dibatalkan!</p>
                                                    {{-- ← UBAH INI --}}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('akdp.destroy', ['akdp' => $akdp->id]) }}"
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
                                    <td colspan="9" class="text-center">Tidak ada data AKDP</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination tetap sama -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Showing {{ $akdps->firstItem() ?? 0 }} to {{ $akdps->lastItem() ?? 0 }} of
                            {{ $akdps->total() }} results
                        </div>

                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                @if ($akdps->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $akdps->previousPageUrl() }}"
                                            aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                @endif

                                @foreach ($akdps->getUrlRange(1, $akdps->lastPage()) as $page => $url)
                                    <li class="page-item {{ $page == $akdps->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                @if ($akdps->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $akdps->nextPageUrl() }}" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">&raquo;</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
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
