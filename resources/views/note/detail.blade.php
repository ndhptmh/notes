@extends('adminlte::page')

@section('title', 'Note')

@section('content_header')
<h1>{{$note->title}}</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="text-decoration-none">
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
                    <span>Comment({{count($note->noteComment)}})</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-1">
                <img src="{{ asset('img/user.png') }}" style="width: 60px;float: left;">
            </div>
            <div class="col-md-11">
                <form class="form-horizontal" id="form" method="post" action="{{route('notes.comments.store', $note->id)}}"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="form-group">
                        <div class="col-md-12">
                            <textarea rows="2" class="form-control mytextarea" name="comment"></textarea>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-sm btn-info my-2">Add Comment </button>
                        </div>
                    </div>
                </form>
            </div>
            @if($note->noteComment != null)
            @foreach($note->noteComment as $item)
            <div class="col-md-1">
                <img src="{{ asset('img/user.png') }}" style="width: 60px;float: left;">
            </div>
            <div class="col-md-11">
                <div class="card mb-2" style="-moz-border-radius: 12px;-webkit-border-radius: 12px;-ie-border-radius: 12px;-opera-border-radius: 12px;-chrome-border-radius: 12px;border-radius: 12px; overflow: hidden;">
                    <div class="card-body" style="background: #dedede; border:1px solid #dedede;">
                        <p>
                            <strong>{{$item->user->name}} </strong><span class="pull-right">{{$item->created_at->diffForHumans()}}</span>
                        </p>
                        <p class="komentar">{!!$item->comment!!}</p>
                    </div>
                </div>
                <p>
                    <span>Reply({{count($item->children)}})</span>
                </p>
                <div class="row">
                    <div class="col-md-1">
                        <img src="{{ asset('img/user.png') }}" style="width: 60px;float: left;">
                    </div>
                    <div class="col-md-11">
                        <form class="form-horizontal" id="form" method="post" action="{{route('notes.comments.reply.store', $note->id)}}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            <div class="form-group">
                                <div class="col-md-12">
                                    <textarea rows="2" class="form-control mytextarea" name="comment"></textarea>
                                    <input type="hidden" name="parent_id" value="{{$item->id}}">
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-sm btn-info my-2">Reply</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @if($item->children != null)
                    @foreach($item->children as $item)
                    <div class="col-md-1">
                        <img src="{{ asset('img/user.png') }}" style="width: 60px;float: left;">
                    </div>
                    <div class="col-md-11">
                        <div class="card mb-2" style="-moz-border-radius: 12px;-webkit-border-radius: 12px;-ie-border-radius: 12px;-opera-border-radius: 12px;-chrome-border-radius: 12px;border-radius: 12px; overflow: hidden;">
                            <div class="card-body" style="background: #dedede; border:1px solid #dedede;">
                                <p>
                                    <strong>{{$item->user->name}} </strong><span class="pull-right">{{$item->created_at->diffForHumans()}}</span>
                                </p>
                                <p class="komentar">{!!$item->comment!!}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
    
</div>

@endsection

@section('js')
<script src="https://cdn.tiny.cloud/1/3p4k8vysm6fxza79bi3a5d0e57k74yc647h2yfqqr3un6rou/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    $('.komentar').each(function() { 
        $(this).text(($(this).text().replace(/\\u([0-9A-F]{4})/ig, (_, g) => String.fromCharCode(`0x${g}`))))
    });

    tinymce.init({
        selector: ".mytextarea",
        plugins: "emoticons autoresize",
        toolbar: "emoticons",
        toolbar_location: "bottom",
        menubar: false,
        statusbar: false
    });
</script>
@endsection