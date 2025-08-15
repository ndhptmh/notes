@extends('adminlte::page')

@section('title', 'Edit Note')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content_header')
<h1>Edit Note</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form id="noteForm">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" name="title" id="title" required maxlength="255"
                    value="{{ old('title', $note->title) }}">
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea class="form-control" name="content" id="content" rows="5"
                    required>{{ old('content', $note->content) }}</textarea>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select class="form-control" name="type" id="type" required>
                    <option value="private" {{ old('type', $note->type) == "private" ? 'selected' : '' }}>Private
                    </option>
                    <option value="share" {{ old('type', $note->type) == "share" ? 'selected' : '' }}>Share</option>
                    <option value="public" {{ old('type', $note->type) == "public" ? 'selected' : '' }}>Public</option>
                </select>
            </div>
            <div class="form-group" id="shareUsersDiv"
                style="display: {{ old('type', $note->type) == 'share' ? 'block' : 'none' }};">
                <label for="share_users">Share With Users</label>
                <select class="form-control" name="share_users[]" id="share_users" multiple="multiple">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ in_array($user->id, old('share_users', $sharedUserIds)) ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Note</button>
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi awal select2
        $('#share_users').select2({
            placeholder: "Select user",
            allowClear: true,
            width: '100%'
        });

        // Toggle share users saat type berubah
        $('#type').on('change', function() {
            if ($(this).val() === 'share') {
                $('#shareUsersDiv').show();
                $('#share_users').select2({
                    placeholder: "Select user",
                    allowClear: true,
                    width: '100%'
                });
            } else {
                $('#shareUsersDiv').hide();
                $('#share_users').val(null).trigger('change');
            }
        });

        $('#noteForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('notes.update', $note->id) }}",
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