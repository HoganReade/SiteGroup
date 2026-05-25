@extends('themes.blog-default.layout')
@section('content')
<div class="card"><h2>分类：{{ $category->name }}</h2></div>
@foreach($posts as $post)
<div class="card"><a href="/post/{{ $post->slug }}">{{ $post->title }}</a></div>
@endforeach
{{ $posts->links() }}
@endsection
