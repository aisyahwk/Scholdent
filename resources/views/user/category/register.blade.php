@extends('templates.app')

@section('content')
<div class="container my-5">
    <h2>Daftar Beasiswa: {{ $category->name }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('user.category.store', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <h2 class="mb-4">Formulir Pendaftaran Beasiswa</h2>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" name="address" rows="2" required></textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">NIK</label>
                <input type="text" class="form-control" name="nik" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Usia</label>
                <input type="number" class="form-control" name="age" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Kota</label>
                <input type="text" class="form-control" name="city" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Provinsi</label>
                <input type="text" class="form-control" name="province" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Kode Pos</label>
                <input type="text" class="form-control" name="postal_code" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">No HP</label>
                <input type="tel" class="form-control" name="phone" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Asal Sekolah</label>
            <input type="text" class="form-control" name="school_origin" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Dokumen KK</label>
                <input type="file" class="form-control" name="document_kk" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Dokumen Ijazah</label>
                <input type="file" class="form-control" name="document_ijazah" required>
            </div>
        </div>

        <button type="submit" class="btn btn-success mt-3" href="{{ route('user.announcements') }}">Daftar Sekarang</button>
    </form>
</div>
@endsection
