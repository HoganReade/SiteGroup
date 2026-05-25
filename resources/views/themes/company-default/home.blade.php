@extends('themes.company-default.layout')
@section('content')
<div class="card"><h2>公司介绍</h2><p>{{ $site->description }}</p></div>
<div class="card"><h3>新闻动态</h3>@foreach($posts as $post)<p><a href="/post/{{ $post->slug }}">{{ $post->title }}</a></p>@endforeach</div>
@endsection
