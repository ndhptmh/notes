@extends('adminlte::page')

@section('title', 'Notes')
@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endsection

@section('content_header')
<h1>Notes</h1>
@endsection

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Manage List Notes</h4>
        <a href="{{ route('notes.create') }}" class="btn btn-sm btn-primary">
            + Add Note
        </a>
    </div>
    <table class="table table-bordered w-100" id="notes-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Title</th>
                <th>Type</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@section('js')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
    loadData();

    function loadData(){
        console.log('adf')
        $('#notes-table').DataTable().destroy();
        $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings)
        {
            return {
                "iStart": oSettings._iDisplayStart,
                "iEnd": oSettings.fnDisplayEnd(),
                "iLength": oSettings._iDisplayLength,
                "iTotal": oSettings.fnRecordsTotal(),
                "iFilteredTotal": oSettings.fnRecordsDisplay(),
                "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
            };
        };
        t = $("#notes-table").DataTable({
            searching: false,
            lengthChange: false,
            pageLength: 10,
            fixedHeader: true,
            fixedColumns: {
                left: 2,
            },
            scrollCollapse: true,
            scrollX: true,
            oLanguage: {
                sProcessing: "loading..."
            },
            oSearch: { "bSmart": false, "bRegex": true },
            processing: true,
            serverSide: true,
            ajax: {
                "url": "{{ route('notes.table') }}",
                "type": "GET"
            },
            columns: [
                { "data": "id", "orderable": true, "visible": true },
                { "data": "title", "name": 'title' },
                { "data": "type", "name": 'type' },
                { "data": "column_created_at", "name": 'created_at' },
                { "data": "column_action", "orderable": false, "searchable": false },
            ],
            order: [[0, 'desc']],
            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;
                var index = page * length + (iDisplayIndex + 1);
                $('td:eq(0)', row).html(index);
            }
        });
    };
</script>
@endsection
