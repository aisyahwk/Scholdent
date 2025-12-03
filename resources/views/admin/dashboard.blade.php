@extends('templates.app')

@section('content')

<div class="container-fluid">

    {{-- Judul --}}
    <h4 class="fw-bold mb-4 text-primary" style="color:#10316B;">Dashboard Admin</h4>

    {{-- CARD STATISTIK --}}
    <div class="row g-4">

        @php
            $stats = [
                ['label' => 'Pengguna', 'value' => $totalUsers],
                ['label' => 'Beasiswa', 'value' => $totalScholarship],
                ['label' => 'Pendaftar', 'value' => $totalRegistrants],
                ['label' => 'Pesan Masuk', 'value' => $totalMessages],
            ];
        @endphp

        @foreach($stats as $s)
        <div class="col-md-3">
            <div class="p-4 shadow-sm rounded text-center" style="background:#F0F5FD;">
                <h4 class="fw-bold mb-1" style="color:#10316B;">{{ $s['value'] }}</h4>
                <p class="m-0 text-secondary">{{ $s['label'] }}</p>
            </div>
        </div>
        @endforeach

    </div>

    {{-- 2 KOLOM: TABEL KIRI & PESAN KANAN --}}
    <div class="row mt-5 g-4">

        {{-- KIRI: PENDAFTAR TERBARU --}}
        <div class="col-lg-8 col-md-7">
            <div class="p-4 shadow-sm rounded bg-white">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0" style="color:#10316B;">Pendaftar Terbaru</h5>
                    <a href="{{ route('admin.registrants.index') }}" class="text-primary small">Lihat semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Beasiswa</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestRegistrants as $r)
                            <tr class="text-center">
                                <td>{{ $r->user->name ?? 'User tidak ditemukan' }}</td>
                                <td>{{ $r->user->email ?? '-' }}</td>
                                <td>{{ $r->scholarship->name ?? 'Beasiswa tidak ditemukan' }}</td>
                                <td>
                                    <span class="badge
                                        @if($r->status=='diterima') bg-success
                                        @elseif($r->status=='ditolak') bg-danger
                                        @else bg-warning text-dark @endif">
                                        {{ ucfirst($r->status) }}
                                    </span>
                                </td>
                                <td>{{ $r->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada pendaftar</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        {{-- KANAN: PESAN TERBARU --}}
        <div class="col-lg-4 col-md-5">
            <div class="p-4 shadow-sm rounded bg-white h-100">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0" style="color:#10316B;">Pesan Terbaru</h5>
                    <a href="{{ route('admin.contacts.index') }}" class="text-primary small">Lihat semua</a>
                </div>

                <ul class="list-group" style="max-height: 520px; overflow-y: auto;">
                    @forelse($latestMessages as $msg)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold">{{ $msg->user->name ?? 'User tidak ditemukan' }}</div>
                                <small class="text-muted">{{ $msg->subject }}</small>
                            </div>
                            <small>{{ $msg->created_at->format('d/m/Y') }}</small>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-3">Tidak ada pesan</li>
                    @endforelse
                </ul>

            </div>
        </div>

    </div>

</div>

@endsection
