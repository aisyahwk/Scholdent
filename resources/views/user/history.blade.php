@extends('templates.app')

@section('title', 'Riwayat Pesan')

@section('content')
<div class="container my-5">

    <h3 class="mb-4 fw-bold">Riwayat Pesan Anda</h3>

    @if($contacts->isEmpty())
        <div class="alert alert-info">
            Anda belum pernah mengirim pesan.
        </div>
    @else

    <div class="card shadow border-0 rounded-4">
        <div class="card-body">

            @foreach($contacts as $contact)
                <div class="p-3 mb-4 border rounded-3">
                    <p class="mb-1"><strong>Pesan:</strong></p>
                    <p class="text-muted">{{ $contact->message }}</p>

                    <p class="mb-1"><strong>Balasan Admin:</strong></p>
                    @if($contact->reply)
                        <p class="text-success">{{ $contact->reply }}</p>
                    @else
                        <p class="text-danger">Belum ada balasan.</p>
                    @endif

                    <small class="text-end d-block text-secondary">
                        Tanggal: {{ $contact->created_at->format('d M Y H:i') }}
                    </small>
                </div>
            @endforeach

        </div>
    </div>

    @endif
</div>
@endsection
