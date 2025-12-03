@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto mt-3 p-4">
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <h5 class="text-center mb-3">Data Beasiswa</h5>

        <form method="POST" action="{{ route('admin.scholarships.update', $scholarship->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Beasiswa</label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $scholarship->name) }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Kategori</label>
                <input type="text" name="category" id="category"
                    class="form-control @error('category') is-invalid @enderror"
                    value="{{ old('category', $scholarship->category) }}">
                @error('category')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="timeline" class="form-label">Timeline Beasiswa</label>
                <textarea name="timeline" id="timeline" rows="5"
                    class="form-control @error('timeline') is-invalid @enderror">{{ old('timeline', $scholarship->timeline) }}</textarea>
                @error('timeline')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="5"
                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $scholarship->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
    </div>
@endsection
