@extends('admin.dashboard')

@section('content')
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Tags Blog</h4>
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
            <!-- Form Tambah Tag -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Tambah Tag</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('blog.tags.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Tag <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    required>
                                <div class="form-text">Tag akan otomatis diubah ke format slug</div>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i data-feather="plus"></i> Tambah Tag
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Daftar Tags -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="card-title mb-0">Daftar Tags</h5>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-tags" placeholder="Cari tags...">
                                    <button class="btn btn-outline-primary" type="button">
                                        <i data-feather="search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-striped" id="tags-table">
                                <thead>
                                    <tr>
                                        <th width="5%">
                                            <input type="checkbox" id="select-all-tags">
                                        </th>
                                        <th>Nama Tag</th>
                                        <th>Slug</th>
                                        <th width="80">Artikel</th>
                                        <th width="100">Tanggal</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tags as $tag)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="tag-checkbox" value="{{ $tag->id }}">
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border px-2 py-1">
                                                    {{ $tag->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <code>{{ $tag->slug }}</code>
                                            </td>
                                            <td>
                                                @if ($tag->articles_count > 0)
                                                    <span class="badge bg-info">{{ $tag->articles_count }}</span>
                                                @else
                                                    <span class="badge bg-secondary">0</span>
                                                @endif
                                            </td>
                                            <td>{{ $tag->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">

                                                    <form action="{{ route('blog.tags.destroy', $tag) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Yakin hapus tag ini?')">
                                                            <i data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <p class="text-muted">Belum ada tag</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Bulk Actions -->
                        <div class="row mt-3" id="bulk-actions" style="display: none;">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><span id="selected-count">0</span> tag dipilih</span>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-danger" id="bulk-delete">
                                                <i data-feather="trash-2"></i> Hapus Terpilih
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (isset($tags) && $tags->hasPages())
                            <div class="mt-3">
                                {{ $tags->links() }}
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Edit Tag Modal -->
    <div class="modal fade" id="editTagModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="edit-tag-form" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Nama Tag <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                            <div class="form-text">Slug akan otomatis diperbarui</div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update Tag</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Add Tags Modal -->
    <div class="modal fade" id="bulkAddModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Multiple Tags</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="bulk-add-form">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Tags <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="bulk_tags" rows="5"
                                placeholder="Masukkan tags dipisahkan dengan koma, contoh: Laravel, PHP, JavaScript, Vue.js"></textarea>
                            <div class="form-text">Pisahkan setiap tag dengan koma (,)</div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tambah Tags</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {

            // Search tags
            $('#search-tags').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('#tags-table tbody tr').each(function() {
                    const tagName = $(this).find('td:nth-child(2)').text().toLowerCase();
                    const tagSlug = $(this).find('td:nth-child(3)').text().toLowerCase();

                    if (tagName.includes(searchTerm) || tagSlug.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            // Select all tags
            $('#select-all-tags').on('change', function() {
                $('.tag-checkbox').prop('checked', this.checked);
                updateBulkActions();
            });

            // Individual checkbox
            $('.tag-checkbox').on('change', function() {
                updateBulkActions();
            });

            function updateBulkActions() {
                const selectedTags = $('.tag-checkbox:checked').length;
                $('#selected-count').text(selectedTags);

                if (selectedTags > 0) {
                    $('#bulk-actions').show();
                } else {
                    $('#bulk-actions').hide();
                }
            }

            // Edit tag
            $('.edit-tag').on('click', function() {
                const tagId = $(this).data('id');
                const name = $(this).data('name');

                $('#edit-tag-form').attr('action', `/blog/tags/${tagId}`);
                $('#edit_name').val(name);

                $('#editTagModal').modal('show');
            });

            // Bulk add tags
            $('#bulk-add-tags').on('click', function() {
                $('#bulkAddModal').modal('show');
            });

            $('#bulk-add-form').on('submit', function(e) {
                e.preventDefault();

                const tagsText = $('#bulk_tags').val().trim();
                if (!tagsText) {
                    return;
                }

                const tags = tagsText.split(',').map(tag => tag.trim()).filter(tag => tag);
                let completed = 0;
                let errors = [];

                tags.forEach(tagName => {
                    $.ajax({
                        url: '{{ route('blog.tags.store') }}',
                        method: 'POST',
                        data: {
                            name: tagName,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function() {
                            completed++;
                            checkCompletion();
                        },
                        error: function(xhr) {
                            completed++;
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                errors.push(
                                    `${tagName}: ${xhr.responseJSON.errors.name[0]}`
                                );
                            }
                            checkCompletion();
                        }
                    });
                });

                function checkCompletion() {
                    if (completed === tags.length) {
                        $('#bulkAddModal').modal('hide');
                        location.reload();
                    }
                }
            });

            // Clean unused tags
            $('#clean-unused-tags').on('click', function() {
                if (confirm('Ini akan menghapus semua tag yang tidak digunakan. Lanjutkan?')) {
                    // Get unused tags
                    const unusedTags = [];
                    $('#tags-table tbody tr').each(function() {
                        const articleCount = $(this).find('td:nth-child(4) .badge').text();
                        if (articleCount === '0') {
                            const checkbox = $(this).find('.tag-checkbox');
                            unusedTags.push(checkbox.val());
                        }
                    });

                    if (unusedTags.length === 0) {
                        alert('Tidak ada tag yang tidak terpakai');
                        return;
                    }

                    // Delete unused tags
                    let deleted = 0;
                    unusedTags.forEach(tagId => {
                        $.ajax({
                            url: `/blog/tags/${tagId}`,
                            method: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success: function() {
                                deleted++;
                                if (deleted === unusedTags.length) {
                                    location.reload();
                                }
                            }
                        });
                    });
                }
            });

            // Bulk delete
            $('#bulk-delete').on('click', function() {
                const selectedTags = $('.tag-checkbox:checked').map(function() {
                    return this.value;
                }).get();

                if (selectedTags.length === 0) return;

                if (confirm(`Apakah Anda yakin ingin menghapus ${selectedTags.length} tag terpilih?`)) {
                    let deleted = 0;
                    selectedTags.forEach(tagId => {
                        $.ajax({
                            url: `/blog/tags/${tagId}`,
                            method: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success: function() {
                                deleted++;
                                if (deleted === selectedTags.length) {
                                    location.reload();
                                }
                            }
                        });
                    });
                }
            });

        });
    </script>
@endsection
