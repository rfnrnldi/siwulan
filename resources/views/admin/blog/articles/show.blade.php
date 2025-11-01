@extends('admin.dashboard')

@section('content')
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Detail Artikel</h4>
            </div>
            <div class="text-end">
                <a href="{{ route('blog.articles.edit', $article) }}" class="btn btn-warning">
                    <i data-feather="edit"></i> Edit
                </a>
                <a href="{{ route('blog.articles.index') }}" class="btn btn-secondary">
                    <i data-feather="arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">

                        <!-- Featured Image -->
                        @if ($article->featured_image)
                            <div class="mb-4 text-center">
                                <img src="{{ Storage::url($article->featured_image) }}" class="img-fluid rounded"
                                    style="max-height: 400px;">
                            </div>
                        @endif

                        <!-- Title -->
                        <h2 class="mb-3">{{ $article->title }}</h2>

                        <!-- Meta Info -->
                        <div class="mb-4 text-muted">
                            <div class="row">
                                <div class="col-md-6">
                                    <small><i data-feather="user" class="me-1"></i>
                                        {{ $article->author->name }}</small><br>
                                    <small><i data-feather="calendar" class="me-1"></i>
                                        {{ $article->created_at->format('d F Y H:i') }}</small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <small><i data-feather="eye" class="me-1"></i>
                                        {{ number_format($article->views_count) }} views</small><br>
                                    <small><i data-feather="clock" class="me-1"></i> {{ $article->reading_time ?? 5 }}
                                        menit baca</small>
                                </div>
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div class="alert alert-light mb-4">
                            <h6>Ringkasan:</h6>
                            <p class="mb-0">{{ $article->excerpt }}</p>
                        </div>

                        <!-- Content -->
                        <div class="article-content">
                            {{ nl2br($article->content) }}
                        </div>

                        <!-- Tags -->
                        @if ($article->tags->count() > 0)
                            <div class="mt-4">
                                <h6>Tags:</h6>
                                @foreach ($article->tags as $tag)
                                    <span class="badge bg-secondary me-1">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            <div class="col-lg-4">

                <!-- Article Info -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informasi Artikel</h5>
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label"><strong>Status</strong></label>
                            <div>
                                @if ($article->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($article->status == 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @else
                                    <span class="badge bg-danger">Archived</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Kategori</strong></label>
                            <div>
                                <span class="badge"
                                    style="background-color: {{ $article->category->color }}; color: white;">
                                    {{ $article->category->name }}
                                </span>
                            </div>
                        </div>

                        @if ($article->is_featured)
                            <div class="mb-3">
                                <span class="badge bg-warning">
                                    <i data-feather="star" class="me-1"></i> Artikel Unggulan
                                </span>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label"><strong>Slug</strong></label>
                            <div><code>{{ $article->slug }}</code></div>
                        </div>

                        @if ($article->published_at)
                            <div class="mb-3">
                                <label class="form-label"><strong>Tanggal Publish</strong></label>
                                <div>{{ $article->published_at->format('d F Y H:i') }}</div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label"><strong>Terakhir Update</strong></label>
                            <div>{{ $article->updated_at->format('d F Y H:i') }}</div>
                        </div>

                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Aksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('blog.articles.edit', $article) }}" class="btn btn-warning">
                                <i data-feather="edit"></i> Edit Artikel
                            </a>
                            <form action="{{ route('blog.articles.destroy', $article) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Yakin hapus artikel ini?')">
                                    <i data-feather="trash-2"></i> Hapus Artikel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
