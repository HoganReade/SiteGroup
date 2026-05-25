@extends('themes.blog-default.layout')
@section('content')
<div class="card"><h2>最新文章</h2></div>
@forelse($posts as $post)
<div class="card"><h3><a href="/post/{{ $post->slug }}">{{ $post->title }}</a></h3><p>{{ $post->excerpt }}</p></div>
@empty
<div class="card">暂无文章</div>
@endforelse
@endsection
