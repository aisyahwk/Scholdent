@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.registrants.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah Pendaftar Beasiswa</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Email</th>
                <th>Beasiswa</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($registrantTrash as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->email ?? '-' }}</td>
                    <td>{{ $item->scholarship->name ?? '-' }}</td>
                    <td><span class="badge bg-secondary">Terhapus</span></td>
                    <td class="d-flex align-items-center">
                        <form action="{{ route('admin.registrants.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form class="ms-2" action="{{ route('admin.registrants.delete_permanent', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
