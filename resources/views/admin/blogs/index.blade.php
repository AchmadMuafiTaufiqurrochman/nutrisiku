@extends('layouts.admin')

@section('title', 'Kelola Blog')
@section('page-title', 'Kelola Blog')

@section('page-actions')
<a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-circle me-1"></i> Buat Blog Baru
</a>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold">Daftar Blog</h6>
    </div>
    <div class="card-body">
        @if($blogs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                        <tr>
                            <td>
                                @if($blog->featured_image)
                                    <img src="{{ asset('storage/' . $blog->featured_image) }}"
                                         alt="{{ $blog->title }}"
                                         class="rounded"
                                         style="width: 60px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 40px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $blog->title }}</div>
                                <small class="text-muted">{{ Str::limit($blog->excerpt, 60) }}</small>
                            </td>
                            <td>{{ $blog->author->name }}</td>
                            <td>
                                @if($blog->is_published)
                                    <span class="badge bg-success">Published</span>
                                    <small class="d-block text-muted">{{ $blog->published_at->format('d M Y') }}</small>
                                @else
                                    <span class="badge bg-warning">Draft</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $blog->created_at->format('d M Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.blogs.show', $blog) }}"
                                       class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.blogs.edit', $blog) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.blogs.destroy', $blog) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus blog ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $blogs->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-journal-x fs-1 text-muted"></i>
                <h4 class="text-muted mt-3">Belum ada blog</h4>
                <p class="text-muted">Mulai membuat blog pertama Anda untuk berbagi informasi kesehatan.</p>
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Buat Blog Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
