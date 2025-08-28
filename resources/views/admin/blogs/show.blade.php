@extends('layouts.admin')

@section('title', 'Preview Blog')
@section('page-title', 'Preview Blog')

@section('page-actions')
<a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
<a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-primary">
    <i class="bi bi-pencil me-1"></i> Edit
</a>
@if($blog->is_published)
    <a href="#" class="btn btn-success">
        <i class="bi bi-eye me-1"></i> Lihat di Website
    </a>
@endif
@endsection

@push('styles')
<style>
    .blog-content {
        line-height: 1.8;
        font-size: 16px;
    }
    
    .blog-content h1, .blog-content h2, .blog-content h3, .blog-content h4, .blog-content h5, .blog-content h6 {
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }
    
    .blog-content p {
        margin-bottom: 1rem;
        text-align: justify;
    }
    
    .blog-content ul, .blog-content ol {
        margin-bottom: 1rem;
        padding-left: 2rem;
    }
    
    .blog-content blockquote {
        border-left: 4px solid #667eea;
        padding-left: 1rem;
        margin: 1.5rem 0;
        font-style: italic;
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 0.375rem;
    }
    
    .blog-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
        margin: 1rem 0;
    }
    
    .blog-content table {
        width: 100%;
        margin: 1rem 0;
        border-collapse: collapse;
    }
    
    .blog-content table th,
    .blog-content table td {
        border: 1px solid #dee2e6;
        padding: 0.75rem;
        text-align: left;
    }
    
    .blog-content table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body">
                <!-- Blog Header -->
                <div class="mb-4">
                    @if($blog->featured_image)
                        <img src="{{ asset('storage/' . $blog->featured_image) }}"
                             alt="{{ $blog->title }}"
                             class="img-fluid rounded mb-3"
                             style="width: 100%; max-height: 400px; object-fit: cover;">
                    @endif

                    <h1 class="display-6 fw-bold mb-3">{{ $blog->title }}</h1>

                    <div class="d-flex align-items-center text-muted mb-3">
                        <i class="bi bi-person me-2"></i>
                        <span class="me-3">{{ $blog->author->name }}</span>

                        <i class="bi bi-calendar me-2"></i>
                        @if($blog->is_published)
                            <span class="me-3">{{ $blog->published_at->format('d F Y') }}</span>
                        @else
                            <span class="me-3">{{ $blog->created_at->format('d F Y') }} (Draft)</span>
                        @endif

                        <span class="badge {{ $blog->is_published ? 'bg-success' : 'bg-warning' }}">
                            {{ $blog->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>

                    @if($blog->excerpt)
                        <p class="lead text-muted">{{ $blog->excerpt }}</p>
                        <hr>
                    @endif
                </div>

                <!-- Blog Content -->
                <div class="blog-content">
                    {!! $blog->content !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Blog Info -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Informasi Blog</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span class="badge {{ $blog->is_published ? 'bg-success' : 'bg-warning' }}">
                                {{ $blog->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Author:</strong></td>
                        <td>{{ $blog->author->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat:</strong></td>
                        <td>{{ $blog->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Diupdate:</strong></td>
                        <td>{{ $blog->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                    @if($blog->is_published)
                    <tr>
                        <td><strong>Dipublikasi:</strong></td>
                        <td>{{ $blog->published_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Slug:</strong></td>
                        <td><code>{{ $blog->slug }}</code></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Actions -->
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Aksi</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i> Edit Blog
                    </a>

                    @if($blog->is_published)
                        <a href="#" class="btn btn-success">
                            <i class="bi bi-eye me-2"></i> Lihat di Website
                        </a>
                    @else
                        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $blog->title }}">
                            <input type="hidden" name="content" value="{{ $blog->content }}">
                            <input type="hidden" name="excerpt" value="{{ $blog->excerpt }}">
                            <input type="hidden" name="is_published" value="1">
                            <button type="submit" class="btn btn-success w-100"
                                    onclick="return confirm('Publikasikan blog ini sekarang?')">
                                <i class="bi bi-upload me-2"></i> Publikasikan
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus blog ini? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash me-2"></i> Hapus Blog
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.blog-content {
    font-size: 1.1rem;
    line-height: 1.8;
}

.blog-content p {
    margin-bottom: 1.5rem;
}

.blog-content h1, .blog-content h2, .blog-content h3,
.blog-content h4, .blog-content h5, .blog-content h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.blog-content ul, .blog-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.blog-content blockquote {
    border-left: 4px solid #667eea;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
}
</style>
@endsection
