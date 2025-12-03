@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.scholarships.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.scholarships.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.scholarships.exportPdf') }}" class="btn btn-danger me-2">Export PDF</a>
            <a href="{{ route('admin.scholarships.create')}}" class="btn btn-success me-2">Tambah Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
        @endif
        <h5 class="mt-3">Data Beasiswa Tersedia</h5>
        <table class="table table-bordered" id="scholarshipTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Beasiswa</th>
                    <th>Kategori</th>
                    <th>Timeline</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#scholarshipTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.scholarships.datatables') }}",
                columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable:false },
                { data: 'name', name: 'name', orderable: true, searchable:true },
                { data: 'category', name: 'category', orderable: true, searchable:true },
                { data: 'timeline', name: 'timeline', orderable: true, searchable:true },
                { data: 'description', name: 'description', orderable: true, searchable:true },
                { data: 'activedBadge', name: 'activedBadge', orderable: true, searchable:true },
                { data: 'buttons', name: 'buttons', orderable: false, searchable:false }
                ]
            })
        })
    </script>
@endpush
