@extends('admin.dashboard')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('angkot.index') }}">Angkot</a></li>
                            <li class="breadcrumb-item active">Tambah Data</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Tambah Data Angkot</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('angkot.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode_trayek" class="form-label">Kode Trayek <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('kode_trayek') is-invalid @enderror" id="kode_trayek"
                                            name="kode_trayek" value="{{ old('kode_trayek') }}" required
                                            placeholder="Contoh: D1, D2, D3...">
                                        @error('kode_trayek')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jumlah_angkot" class="form-label">Jumlah Angkot <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('jumlah_angkot') is-invalid @enderror"
                                            id="jumlah_angkot" name="jumlah_angkot" value="{{ old('jumlah_angkot') }}"
                                            required placeholder="Contoh: 112">
                                        @error('jumlah_angkot')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="jalur_trayek" class="form-label">Jalur Trayek <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('jalur_trayek') is-invalid @enderror" id="jalur_trayek" name="jalur_trayek"
                                    rows="6" required placeholder="Masukkan jalur trayek lengkap dari awal hingga akhir">{{ old('jalur_trayek') }}</textarea>
                                @error('jalur_trayek')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text text-muted">
                                    Format: Term. [Terminal Awal] - Jl. [Nama Jalan] - Jl. [Nama Jalan] - ... - Term.
                                    [Terminal Akhir]
                                </div>
                            </div>

                            <div class="text-end">
                                <a href="{{ route('angkot.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                                <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            </div>
                        </form>
                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
        <!-- end row-->
    </div>
@endsection

@push('scripts')
    <script>
        // Script tambahan jika diperlukan
    </script>
@endpush
