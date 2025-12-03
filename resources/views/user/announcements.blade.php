@extends('templates.app')

@section('content')
<div class="container my-5">
    <h3>Pengumuman Pendaftaran Beasiswa</h3>

    @if(session('success'))
        <div class="alert alert-info">{{ session('success') }}</div>
    @endif

    @forelse($registrants as $r)

        {{-- Notif khusus untuk status menunggu --}}
        @if($r->status == 'menunggu')
            <div class="alert alert-warning">
                ⏳ Pendaftaran kamu sedang diproses.
                Hasil akan diumumkan sekitar tanggal
                <strong>{{ $r->created_at->addDays(7)->format('d F Y') }}</strong>.
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $r->scholarship->name ?? '-' }}</strong>
                <span class="badge
                    @if($r->status == 'menunggu') bg-warning
                    @elseif($r->status == 'diterima') bg-success
                    @elseif($r->status == 'ditolak') bg-danger
                    @else bg-secondary @endif">
                    {{ ucfirst($r->status) }}
                </span>
            </div>
            <div class="card-body">
                <p><strong>Tanggal Daftar:</strong> {{ $r->created_at->format('d-m-Y H:i') }}</p>
                <p><strong>Alamat:</strong> {{ $r->address }}</p>
                <p><strong>Usia:</strong> {{ $r->age }} tahun</p>
                <p><strong>Sekolah Asal:</strong> {{ $r->school_origin }}</p>
                <p><strong>Dokumen:</strong>
                    <a href="{{ asset('storage/' . $r->document_ijazah) }}" target="_blank">Ijazah</a> |
                    <a href="{{ asset('storage/' . $r->document_kk) }}" target="_blank">KK</a>
                </p>
            </div>
        </div>

    @empty
        <p>Belum ada pendaftaran beasiswa yang dilakukan.</p>
    @endforelse
</div>
@endsection
