@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Dashboard</h1>
@endsection

@section('content')
<div class="row">
    @foreach($notes as $note)
    <div class="col-md-4">
        <a href="{{ route('notes.show', $note->slug) }}" class="text-decoration-none">
            <div class="card border-primary mb-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    {{ $note->title }}
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <small>Created by : {{ $note->user->name }}</small><br>
                        <p>{{ Str::limit($note->content, 30) }}</p>
                    </div>
                    <span class="btn btn-xs pull-right 
                        @if($note->type == 'public') btn-success
                        @elseif($note->type == 'shared') btn-warning
                        @else btn-secondary @endif">
                        {{ ucfirst($note->type) }}
                    </span>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

@endsection