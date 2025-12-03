@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.scholarships.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Beasiswa</th>
                <th>Kategori</th>
                <th>Timeline</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($scholarshipTrash as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['category'] }}</td>
                    <td>{{ $item['timeline'] }}</td>
                    <td>
                    @if ($item['actived'] == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-warning">Non Aktif</span>
                    @endif
                </td>
                    <td class="d-flex align-items-center">
                        <form action="{{ route('admin.scholarships.restore', $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form class="ms-2" action="{{ route('admin.scholarships.delete_permanent', $item['id']) }}" method="POST">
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
