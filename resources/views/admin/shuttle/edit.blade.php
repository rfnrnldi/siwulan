@extends('admin.dashboard')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Edit Data Shuttle Travel</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('shuttle.index') }}">Shuttle Travel</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('shuttle.show', $shuttle->id) }}">{{ $shuttle->nama_shuttle }}</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="mdi mdi-block-helper me-2"></i>
                <strong>Terjadi Kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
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

        <!-- Form Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Form Edit Data Shuttle Travel</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('shuttle.update', $shuttle->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_shuttle" class="form-label">Nama Shuttle <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_shuttle') is-invalid @enderror"
                                    id="nama_shuttle" name="nama_shuttle"
                                    value="{{ old('nama_shuttle', $shuttle->nama_shuttle) }}"
                                    placeholder="Contoh: Bhineka, Sahabat, Connex" required>
                                @error('nama_shuttle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tujuan" class="form-label">Tujuan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('tujuan') is-invalid @enderror"
                                    id="tujuan" name="tujuan" value="{{ old('tujuan', $shuttle->tujuan) }}"
                                    placeholder="Contoh: Cirebon - Jakarta, Cirebon - Bandung" required>
                                @error('tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="harga_tiket" class="form-label">Harga Tiket (Rp) <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('harga_tiket') is-invalid @enderror"
                                    id="harga_tiket" name="harga_tiket"
                                    value="{{ old('harga_tiket', $shuttle->harga_tiket) }}" placeholder="Contoh: 120000"
                                    min="0" required>
                                @error('harga_tiket')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kontak_po" class="form-label">Kontak PO</label>
                                <input type="text" class="form-control @error('kontak_po') is-invalid @enderror"
                                    id="kontak_po" name="kontak_po" value="{{ old('kontak_po', $shuttle->kontak_po) }}"
                                    placeholder="Contoh: 082120416800">
                                @error('kontak_po')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="waktu_keberangkatan" class="form-label">Waktu Keberangkatan <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('waktu_keberangkatan') is-invalid @enderror" id="waktu_keberangkatan"
                                    name="waktu_keberangkatan" rows="3" placeholder="Contoh: 05.00 - 10.00 - 14.00 - 16.00 - 21.00" required>{{ old('waktu_keberangkatan', $shuttle->waktu_keberangkatan) }}</textarea>
                                <small class="form-text text-muted">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    Format: pisahkan waktu dengan tanda " - " (spasi-dash-spasi). Contoh: 05.00 - 10.00 -
                                    14.00
                                </small>
                                @error('waktu_keberangkatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ket" class="form-label">Keterangan</label>
                                <input type="text" class="form-control @error('ket') is-invalid @enderror"
                                    id="ket" name="ket" value="{{ old('ket', $shuttle->ket) }}"
                                    placeholder="Contoh: *setiap 1 jam sekali, *Jadwal sewaktu-waktu dapat berubah">
                                @error('ket')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
                                    placeholder="Contoh: Jl. Pilang Raya No.587, Cirebon">{{ old('alamat', $shuttle->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Info Update -->
                    <div class="alert alert-info">
                        <i class="mdi mdi-information me-2"></i>
                        <strong>Info:</strong> Data ini terakhir diperbarui pada
                        {{ $shuttle->updated_at ? $shuttle->updated_at->format('d/m/Y H:i') : 'belum pernah diperbarui' }}
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('shuttle.index') }}" class="btn btn-secondary me-2">
                                <i class="mdi mdi-arrow-left me-1"></i>Kembali ke Daftar
                            </a>
                            <a href="{{ route('shuttle.show', $shuttle->id) }}" class="btn btn-info">
                                <i class="mdi mdi-eye me-1"></i>Lihat Detail
                            </a>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="mdi mdi-content-save me-1"></i>Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
