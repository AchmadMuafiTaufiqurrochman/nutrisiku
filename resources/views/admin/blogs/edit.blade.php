@extends('layouts.admin')

@section('title', 'Edit Blog')
@section('page-title', 'Edit Blog')

@section('page-actions')
<a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
<a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-info">
    <i class="bi bi-eye me-1"></i> Preview
</a>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold">Edit Blog: {{ $blog->title }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Blog <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="title"
                               name="title"
                               value="{{ old('title', $blog->title) }}"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Ringkasan/Excerpt</label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                  id="excerpt"
                                  name="excerpt"
                                  rows="3"
                                  placeholder="Ringkasan singkat tentang blog ini...">{{ old('excerpt', $blog->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Konten Blog <span class="text-danger">*</span></label>
                        <textarea class="form-control rich-text-editor @error('content') is-invalid @enderror"
                                  id="content"
                                  name="content"
                                  required>{{ old('content', $blog->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="featured_image" class="form-label">Gambar Utama</label>

                        @if($blog->featured_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $blog->featured_image) }}"
                                     alt="{{ $blog->title }}"
                                     class="img-fluid rounded"
                                     style="max-height: 200px;">
                                <div class="form-text">Gambar saat ini</div>
                            </div>
                        @endif

                        <input type="file"
                               class="form-control @error('featured_image') is-invalid @enderror"
                               id="featured_image"
                               name="featured_image"
                               accept="image/*">
                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: JPG, PNG, GIF. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="is_published"
                                   name="is_published"
                                   value="1"
                                   {{ old('is_published', $blog->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">
                                Publish Blog
                            </label>
                        </div>
                        <small class="text-muted">
                            @if($blog->is_published)
                                Blog ini sudah dipublikasikan pada {{ $blog->published_at->format('d M Y H:i') }}
                            @else
                                Blog ini masih dalam status draft
                            @endif
                        </small>
                    </div>

                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title">Informasi Blog</h6>
                            <ul class="small text-muted mb-0">
                                <li><strong>Dibuat:</strong> {{ $blog->created_at->format('d M Y H:i') }}</li>
                                <li><strong>Diupdate:</strong> {{ $blog->updated_at->format('d M Y H:i') }}</li>
                                <li><strong>Author:</strong> {{ $blog->author->name }}</li>
                                <li><strong>Slug:</strong> {{ $blog->slug }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Update Blog
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        @if($blog->is_published)
                            <a href="#" class="btn btn-success">
                                <i class="bi bi-eye me-1"></i> Lihat di Website
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Preview new image
    document.getElementById('featured_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Create or update preview
                let preview = document.getElementById('new-image-preview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.id = 'new-image-preview';
                    preview.innerHTML = '<div class="mt-2"><strong>Preview gambar baru:</strong></div>';

                    const img = document.createElement('img');
                    img.className = 'img-fluid rounded mt-1';
                    img.style.maxHeight = '200px';
                    preview.appendChild(img);

                    document.getElementById('featured_image').parentNode.appendChild(preview);
                }
                preview.querySelector('img').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
