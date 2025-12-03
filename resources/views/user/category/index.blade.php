@extends('templates.app')

@section('content')
<div class="container my-5">
    @csrf
    <h3>Daftar Beasiswa Tersedia</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Beasiswa</th>
                <th>Kategori</th>
                <th>Timeline</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->category }}</td>
                    <td>{{ $category->timeline }}</td>
                    <td>
                        @if($category->actived)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('user.category.show', $category->id) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
