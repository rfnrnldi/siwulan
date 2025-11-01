@extends('admin.dashboard')

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Edit Informasi Angkutan</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-4">Form Edit Informasi Angkutan</h4>

                        <form action="{{ route('jenis-angkutan.update', ['jenisAngkutan' => $jenisAngkutan->id]) }}"
                            method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="kode_jenis" class="col-sm-2 col-form-label">Kode Jenis <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('kode_jenis') is-invalid @enderror"
                                        id="kode_jenis" name="kode_jenis"
                                        value="{{ old('kode_jenis', $jenisAngkutan->kode_jenis) }}"
                                        placeholder="Contoh: AKAP, AKDP" maxlength="10" required>
                                    @error('kode_jenis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <span class="form-text text-muted">Kode Informasi Angkutan maksimal 10 karakter.</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="nama_jenis" class="col-sm-2 col-form-label">Nama Jenis <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('nama_jenis') is-invalid @enderror"
                                        id="nama_jenis" name="nama_jenis"
                                        value="{{ old('nama_jenis', $jenisAngkutan->nama_jenis) }}"
                                        placeholder="Contoh: Antar Kota Antar Provinsi" maxlength="50" required>
                                    @error('nama_jenis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <span class="form-text text-muted">Nama Informasi Angkutan maksimal 50 karakter.</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3"
                                        placeholder="Deskripsi Informasi Angkutan...">{{ old('deskripsi', $jenisAngkutan->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <span class="form-text text-muted">Berikan deskripsi singkat tentang jenis
                                        angkutan.</span>
                                </div>
                            </div>

                            <div class="justify-content-end row">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                                        <i class="mdi mdi-content-save me-1"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('jenis-angkutan.index') }}"
                                        class="btn btn-secondary waves-effect waves-light">
                                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card -->
            </div><!-- end col -->
        </div>
        <!-- end row -->

    </div> <!-- container -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Auto uppercase untuk kode jenis
            $('#kode_jenis').on('input', function() {
                $(this).val($(this).val().toUpperCase());
            });
        });
    </script>
@endsection
