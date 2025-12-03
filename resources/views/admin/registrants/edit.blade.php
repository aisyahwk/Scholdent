@extends('templates.app')

@section('content')
<div class="container my-5">
    <h3>Edit Status Pendaftar: {{ $registrant->user->name }}</h3>
    <form action="{{ route('admin.registrants.update', $registrant->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="menunggu" {{ $registrant->status=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="diterima" {{ $registrant->status=='diterima'?'selected':'' }}>Diterima</option>
                <option value="ditolak" {{ $registrant->status=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
