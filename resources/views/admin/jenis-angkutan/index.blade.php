@extends('admin.dashboard')

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Informasi Angkutan</h4>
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

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="header-title">Daftar Informasi Angkutan</h4>
                            <a href="{{ route('jenis-angkutan.create') }}" class="btn btn-primary waves-effect waves-light">
                                <i class="mdi mdi-plus-circle me-1"></i> Tambah Informasi Angkutan
                            </a>
                        </div>

                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Kode</th>
                                    <th style="width: 25%;">Nama Jenis</th>
                                    <th style="width: 40%;">Deskripsi</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jenisAngkutan as $index => $jenis)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="badge bg-primary">{{ e($jenis->kode_jenis) }}</span></td>
                                        <td>{{ e($jenis->nama_jenis) }}</td>
                                        <td>{{ e($jenis->deskripsi) ?: 'Tidak ada deskripsi' }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('jenis-angkutan.show', ['jenisAngkutan' => $jenis->id]) }}"
                                                    class="btn btn-info btn-sm waves-effect waves-light"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Detail">
                                                    <i data-feather="eye"></i>
                                                </a>
                                                <a href="{{ route('jenis-angkutan.edit', ['jenisAngkutan' => $jenis->id]) }}"
                                                    class="btn btn-warning btn-sm waves-effect waves-light"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <button type="button"
                                                    class="btn btn-danger btn-sm waves-effect waves-light"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal{{ $jenis->id }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal Konfirmasi Delete - Pindah ke dalam loop -->
                                    <div id="deleteModal{{ $jenis->id }}" class="modal fade" tabindex="-1"
                                        role="dialog" aria-labelledby="deleteModalLabel{{ $jenis->id }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header modal-colored-header bg-danger">
                                                    <h4 class="modal-title" id="deleteModalLabel{{ $jenis->id }}">
                                                        Konfirmasi Hapus</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-hidden="true"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="text-center">
                                                        <i class="fe-alert-triangle display-4 text-danger"></i>
                                                        <h4 class="mt-2">Apakah Anda yakin?</h4>
                                                        <p class="mt-3">Informasi angkutan
                                                            <strong>{{ e($jenis->nama_jenis) }}
                                                                ({{ e($jenis->kode_jenis) }})
                                                            </strong> akan dihapus dari sistem. Tindakan ini tidak
                                                            dapat dibatalkan!</p>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <form
                                                        action="{{ route('jenis-angkutan.destroy', ['jenisAngkutan' => $jenis->id]) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Ya, Hapus
                                                            Data</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada data Informasi angkutan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- DataTable scripts tetap sama -->
    <script src="{{ asset('admin/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <!-- ... script lainnya ... -->

    <script>
        $(document).ready(function() {
            // Datatable configuration
            var table = $('#datatable-buttons').DataTable({
                lengthChange: false,
                buttons: ['copy', 'excel', 'pdf', 'colvis'],
                language: {
                    paginate: {
                        previous: "<i class='mdi mdi-chevron-left'>",
                        next: "<i class='mdi mdi-chevron-right'>"
                    }
                },
                drawCallback: function() {
                    $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
                }
            });

            table.buttons().container().appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
        });
    </script>
@endsection
