@extends('templates.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.registrants.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.registrants.exportPdf') }}" class="btn btn-danger me-2">Export PDF</a>
        <a href="{{ route('admin.registrants.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
    </div>

    @if (Session::get('success'))
        <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
    @endif

    <h5 class="mt-3">Data Pendaftar Beasiswa</h5>
    <table class="table table-bordered" id="registrantsTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Email</th>
                <th>Beasiswa</th>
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
        $('#registrantsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.registrants.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable:false },
                { data: 'user_name', name: 'user_name' },
                { data: 'user_email', name: 'user_email' },
                { data: 'scholarship_name', name: 'scholarship_name' },
                { data: 'status_badge', name: 'status_badge', orderable: false, searchable:false },
                { data: 'action', name: 'action', orderable: false, searchable:false }
            ]
        });
    });
</script>
@endpush
