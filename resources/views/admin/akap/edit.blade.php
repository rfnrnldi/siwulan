@extends('admin.dashboard')

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Edit Data AKAP</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="header-title">Form Edit Data AKAP</h4>
                            <a href="{{ route('akap.index') }}" class="btn btn-sm btn-soft-secondary">
                                <i class="ri-arrow-left-line"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('akap.update', $akap->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="bus_shuttle" class="form-label">Bus/Shuttle <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('bus_shuttle') is-invalid @enderror" id="bus_shuttle"
                                            name="bus_shuttle" value="{{ old('bus_shuttle', $akap->bus_shuttle) }}"
                                            required>
                                        @error('bus_shuttle')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="tujuan" class="form-label">Tujuan <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('tujuan') is-invalid @enderror"
                                            id="tujuan" name="tujuan" value="{{ old('tujuan', $akap->tujuan) }}"
                                            required>
                                        @error('tujuan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="tarif" class="form-label">Tarif (Rp) <span
                                                class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('tarif') is-invalid @enderror"
                                            id="tarif" name="tarif" value="{{ old('tarif', $akap->tarif) }}" required>
                                        @error('tarif')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="kelas_bus" class="form-label">Kelas Bus <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('kelas_bus') is-invalid @enderror"
                                            id="kelas_bus" name="kelas_bus" value="{{ old('kelas_bus', $akap->kelas_bus) }}"
                                            required>
                                        @error('kelas_bus')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="waktu_kedatangan" class="form-label">Waktu Kedatangan <span
                                                class="text-danger">*</span></label>
                                        <input type="time"
                                            class="form-control @error('waktu_kedatangan') is-invalid @enderror"
                                            id="waktu_kedatangan" name="waktu_kedatangan"
                                            value="{{ old('waktu_kedatangan', $akap->waktu_kedatangan ? substr($akap->waktu_kedatangan, 0, 5) : '') }}"
                                            required>
                                        @error('waktu_kedatangan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="waktu_keberangkatan" class="form-label">Waktu Keberangkatan <span
                                                class="text-danger">*</span></label>
                                        <input type="time"
                                            class="form-control @error('waktu_keberangkatan') is-invalid @enderror"
                                            id="waktu_keberangkatan" name="waktu_keberangkatan"
                                            value="{{ old('waktu_keberangkatan', $akap->waktu_keberangkatan ? substr($akap->waktu_keberangkatan, 0, 5) : '') }}"
                                            required>
                                        @error('waktu_keberangkatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="nama_po" class="form-label">Nama PO <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nama_po') is-invalid @enderror"
                                            id="nama_po" name="nama_po" value="{{ old('nama_po', $akap->nama_po) }}"
                                            required>
                                        @error('nama_po')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="kontak_po" class="form-label">Kontak PO <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('kontak_po') is-invalid @enderror"
                                            id="kontak_po" name="kontak_po"
                                            value="{{ old('kontak_po', $akap->kontak_po) }}" required>
                                        @error('kontak_po')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                    rows="3">{{ old('keterangan', $akap->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Perbarui
                                </button>
                                <a href="{{ route('akap.index') }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- container -->
@endsection
