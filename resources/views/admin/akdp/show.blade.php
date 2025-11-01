@extends('admin.dashboard')

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Detail Data AKDP</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="header-title">Informasi AKDP</h4>
                        <div class="button-list">
                            <a href="{{ route('akdp.edit', ['akdp' => $akdp->id]) }}"
                                class="btn btn-warning waves-effect waves-light">
                                <i class="mdi mdi-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('akdp.index') }}" class="btn btn-secondary waves-effect waves-light">
                                <i class="mdi mdi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-centered mb-0">
                                <tbody>
                                    <tr>
                                        <th style="width: 35%;">Bus/Shuttle</th>
                                        <td>{{ $akdp->bus_shuttle ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tujuan</th>
                                        <td>{{ $akdp->tujuan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tarif</th>
                                        <td>{{ $akdp->tarif ? 'Rp ' . number_format($akdp->tarif, 0, ',', '.') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Waktu Keberangkatan</th>
                                        <td>{{ $akdp->waktu_keberangkatan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Waktu Kedatangan</th>
                                        <td>{{ $akdp->waktu_kedatangan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nama PO</th>
                                        <td>{{ $akdp->nama_po ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kontak PO</th>
                                        <td>{{ $akdp->kontak_po ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Keterangan</th>
                                        <td>{{ $akdp->keterangan ?: 'Tidak ada keterangan' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> <!-- end card -->

            </div><!-- end col -->
        </div>
        <!-- end row -->

    </div> <!-- container -->
@endsection

@section('scripts')
    <!-- Required datatable js -->
    <script src="{{ asset('admin/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <!-- Buttons examples -->
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/pdfmake/build/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/pdfmake/build/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
    <!-- Responsive examples -->
    <script src="{{ asset('admin/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>
@endsection
