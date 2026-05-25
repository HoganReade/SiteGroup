@extends('themes.blog-default.layout')
@section('content')
<div class="card"><h2>{{ $post->title }}</h2>{!! $post->content !!}</div>
@endsection
