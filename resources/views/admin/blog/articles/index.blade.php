@extends('admin.dashboard')

@section('content')
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Artikel Berita</h4>
            </div>
            <div class="text-end">
                <a href="{{ route('blog.articles.create') }}" class="btn btn-primary">
                    <i data-feather="plus" class="me-1"></i> Tambah Artikel
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daftar Artikel</h5>
                    </div>
                    <div class="card-body">

                        <!-- Filter Form -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <form method="GET">
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <select name="status" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                                    Draft</option>
                                                <option value="published"
                                                    {{ request('status') == 'published' ? 'selected' : '' }}>Published
                                                </option>
                                                <option value="archived"
                                                    {{ request('status') == 'archived' ? 'selected' : '' }}>Archived
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select name="category_id" class="form-select">
                                                <option value="">Semua Kategori</option>
                                                @if (isset($categories))
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <!-- XSS FIXED: Search input -->
                                            <input type="text" name="search" class="form-control"
                                                placeholder="Cari artikel..."
                                                value="{{ old('search', htmlspecialchars(request('search', ''), ENT_QUOTES, 'UTF-8')) }}">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th width="80">Gambar</th>
                                        <th>Judul</th>
                                        <th width="120">Kategori</th>
                                        <th width="100">Status</th>
                                        <th width="80">Views</th>
                                        <th width="100">Tanggal</th>
                                        <th width="150">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($articles as $article)
                                        <tr>
                                            <td>
                                                @if ($article->featured_image && Storage::disk('public')->exists($article->featured_image))
                                                    <img src="{{ Storage::url($article->featured_image) }}"
                                                        class="img-thumbnail"
                                                        style="width: 60px; height: 60px; object-fit: cover;"
                                                        alt="{{ $article->title }}">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center border rounded"
                                                        style="width: 60px; height: 60px;">
                                                        <i data-feather="image" class="text-muted"
                                                            style="width: 24px; height: 24px;"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <!-- XSS FIXED: Article title -->
                                                <h6 class="mb-1">{{ Str::limit($article->title, 50) }}</h6>
                                                @if ($article->is_featured)
                                                    <span class="badge bg-warning">Featured</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($article->category)
                                                    <span class="badge"
                                                        style="background-color: {{ $article->category->color }}; color: white;">
                                                        {{ $article->category->name }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($article->status == 'published')
                                                    <span class="badge bg-success">Published</span>
                                                @elseif($article->status == 'draft')
                                                    <span class="badge bg-secondary">Draft</span>
                                                @else
                                                    <span class="badge bg-danger">Archived</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($article->views_count) }}</td>
                                            <td>{{ $article->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('blog.articles.show', $article) }}"
                                                        class="btn btn-sm btn-outline-info" title="Lihat">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                    <a href="{{ route('blog.articles.edit', $article) }}"
                                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                    <form action="{{ route('blog.articles.destroy', $article) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="Hapus"
                                                            onclick="return confirm('Yakin hapus artikel ini?')">
                                                            <i data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <p class="text-muted">Belum ada artikel</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if (isset($articles) && $articles->hasPages())
                            <div class="mt-3">
                                {{ $articles->appends(request()->query())->links() }}
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
