@extends('templates.app')

@section('content')
<div class="container my-5">
    <h2>Pendaftar Saya</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Beasiswa</th>
                <th>Status</th>
                <th>Dokumen KK</th>
                <th>Dokumen Ijazah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrants as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $r->scholarship->name ?? '-' }}</td>
                <td>{{ $r->status }}</td>
                <td><a href="{{ asset('storage/'.$r->document_kk) }}" target="_blank">Lihat</a></td>
                <td><a href="{{ asset('storage/'.$r->document_ijazah) }}" target="_blank">Lihat</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
