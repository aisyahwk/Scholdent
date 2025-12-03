@extends('templates.app')

@section('content')
<div class="container my-5">
    <h2>Detail Pendaftar</h2>

<p><strong>Nama:</strong> {{ $registrant->user->name ?? '-' }}</p>
<p><strong>Email:</strong> {{ $registrant->user->email ?? '-' }}</p>
<p><strong>Beasiswa:</strong> {{ $registrant->scholarship->name ?? '-' }}</p>
<p><strong>Status:</strong> {{ $registrant->status }}</p>
<p><strong>Alamat:</strong> {{ $registrant->address ?? '-' }}</p>
<p><strong>NIK:</strong> {{ $registrant->nik ?? '-' }}</p>
<p><strong>Usia:</strong> {{ $registrant->age ?? '-' }}</p>
<p><strong>Kota / Provinsi:</strong> {{ $registrant->city ?? '-' }} / {{ $registrant->province ?? '-' }}</p>
<p><strong>Kode Pos:</strong> {{ $registrant->postal_code ?? '-' }}</p>
<p><strong>No HP:</strong> {{ $registrant->phone ?? '-' }}</p>
<p><strong>Asal Sekolah:</strong> {{ $registrant->school_origin ?? '-' }}</p>
<p><strong>Dokumen KK:</strong> <a href="{{ asset('storage/'.$registrant->document_kk) }}" target="_blank">Lihat</a></p>
<p><strong>Dokumen Ijazah:</strong> <a href="{{ asset('storage/'.$registrant->document_ijazah) }}" target="_blank">Lihat</a></p>

<a href="{{ route('admin.registrants.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
