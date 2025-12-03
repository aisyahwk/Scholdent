@extends('templates.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 p-4">
        <div class="card-body">
            <h2 class="card-title mb-3 text-primary">{{ $category->name }}</h2>

            <p><strong>Kategori:</strong> <span class="badge bg-success">{{ $category->category }}</span></p>
            <p><strong>Timeline:</strong> <span class="text-secondary">{{ $category->timeline }}</span></p>
            <p><strong>Status:</strong>
                @if($category->actived)
                    <span class="badge bg-primary">Aktif</span>
                @else
                    <span class="badge bg-danger">Tidak Aktif</span>
                @endif
            </p>
            <hr>
            <p><strong>Deskripsi:</strong></p>
            <p class="text-muted">{{ $category->description }}</p>

            <a href="{{ route('user.category.register.form', $category->id) }}" class="btn btn-primary mt-3">
                <i class="bi bi-pencil-square me-1"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
