@extends('admin.dashboard')

@section('content')
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Edit Artikel</h4>
            </div>
        </div>

        <form action="{{ route('blog.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Konten Artikel</h5>
                        </div>
                        <div class="card-body">

                            <!-- Title - XSS FIXED -->
                            <div class="mb-3">
                                <label class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                                <input type="text" name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $article->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Excerpt - XSS FIXED -->
                            <div class="mb-3">
                                <label class="form-label">Ringkasan <span class="text-danger">*</span></label>
                                <textarea name="excerpt" class="form-control @error('excerpt') is-invalid @enderror" rows="3" required>{{ old('excerpt', $article->excerpt) }}</textarea>
                                @error('excerpt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content - XSS FIXED -->
                            <div class="mb-3">
                                <label class="form-label">Konten <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="15" required>{{ old('content', $article->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">HTML tags yang diizinkan: p, br, strong, b, em, i, u, ul, ol, li,
                                    h3, h4, h5, h6, blockquote, a</small>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">

                    <!-- Publish Settings -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Pengaturan</h5>
                        </div>
                        <div class="card-body">

                            <!-- Status -->
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="draft"
                                        {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published"
                                        {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published
                                    </option>
                                    <option value="archived"
                                        {{ old('status', $article->status) == 'archived' ? 'selected' : '' }}>Archived
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tags -->
                            <div class="mb-3">
                                <label class="form-label">Tags</label>
                                <select name="tags[]" class="form-select" multiple>
                                    @foreach ($tags as $tag)
                                        <option value="{{ $tag->id }}"
                                            {{ in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
                                            {{ $tag->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Ctrl+click untuk pilih multiple</small>
                            </div>

                            <!-- Featured -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                                        id="is_featured" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">
                                        Artikel Unggulan
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Featured Image -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Gambar Utama</h5>
                        </div>
                        <div class="card-body">

                            @if ($article->featured_image)
                                <div class="mb-3">
                                    <label class="form-label">Gambar Saat Ini</label>
                                    <div class="text-center">
                                        <img src="{{ Storage::url($article->featured_image) }}" class="img-fluid rounded"
                                            style="max-height: 200px;" alt="{{ $article->title }}">
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label
                                    class="form-label">{{ $article->featured_image ? 'Ganti Gambar' : 'Upload Gambar' }}</label>
                                <input type="file" name="featured_image"
                                    class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                                @error('featured_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG, PNG, WebP. Max: 2MB</small>
                            </div>

                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Update Artikel
                                </button>
                                <a href="{{ route('blog.articles.index') }}" class="btn btn-secondary">
                                    <i data-feather="arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

    </div>
@endsection
