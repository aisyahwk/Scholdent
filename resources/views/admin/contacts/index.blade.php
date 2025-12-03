@extends('templates.app')

@section('content')
<div class="container my-5">
    <h3>Pesan dari User</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Pesan</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $key => $c)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->number }}</td>
                <td>{{ $c->message }}</td>
                <td>{{ $c->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <!-- Dropdown Balas -->
                    <details>
                        <summary class="btn btn-primary btn-sm">Balas</summary>
                        <form action="{{ route('admin.contacts.reply', $c->id) }}" method="POST" class="mt-2">
                            @csrf
                            <textarea name="reply" class="form-control mb-2" rows="3" placeholder="Tulis balasan...">{{ $c->reply }}</textarea>
                            <button type="submit" class="btn btn-success btn-sm">Kirim</button>
                        </form>
                    </details>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('admin.contacts.destroy', $c->id) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
