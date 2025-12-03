@extends('templates.app')

@section('content')
<div class="container my-5">
    <h2>Status Pendaftaran Beasiswa</h2>

    <p><strong>Nama:</strong> {{ $registrant->name }}</p>
    <p><strong>Beasiswa:</strong> {{ $registrant->scholarship->name ?? '-' }}</p>
    <p><strong>Status:</strong>
        @if($registrant->status == 'menunggu')
            Menunggu Konfirmasi
        @elseif($registrant->status == 'diterima')
            Diterima
        @elseif($registrant->status == 'ditolak')
            Ditolak
        @endif
    </p>

    <a href="{{ route('user.categories.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
