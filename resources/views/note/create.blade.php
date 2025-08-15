@extends('adminlte::page')

@section('title', 'Add Note')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content_header')
<h1>Add Note</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form id="noteForm">
            @csrf
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" name="title" id="title" required maxlength="255" value="{{ old('title')}}">
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea class="form-control" name="content" id="content" rows="5" required>{{ old('content')}}</textarea>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select class="form-control" name="type" id="type" required>
                    <option value="private" {{ old('title') == "private" ? 'selected' : ''}}>Private</option>
                    <option value="share" {{ old('title') == "share" ? 'selected' : ''}}>Share</option>
                    <option value="public" {{ old('title') == "public" ? 'selected' : ''}}>Public</option>
                </select>
            </div>
            <div class="form-group" id="shareUsersDiv" style="display: none;">
                <label for="share_users">Share With Users</label>
                <select class="form-control" name="share_users[]" id="share_users" multiple="multiple">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Note</button>
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#type').on('change', function() {
            if ($(this).val() === 'share') {
                $('#shareUsersDiv').show();
                
                $('#share_users').select2('destroy').select2({
                    placeholder: "Select user",
                    allowClear: true,
                    width: '100%'
                });
            } else {
                $('#shareUsersDiv').hide();
                $('#share_users').select2('destroy');
            }
        });

        $('#share_users').select2({
            placeholder: "Select user",
            allowClear: true
        });

        $('#noteForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('notes.store') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    window.location.href = "{{ route('notes.index') }}";
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    let message = '';
                    for (let key in errors) {
                        message += errors[key][0] + '\n';
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: message
                    });
                }
            });
        });
    });
</script>
@endsection