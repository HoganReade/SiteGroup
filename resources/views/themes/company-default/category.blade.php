@extends('themes.company-default.layout')
@section('content')
<div class="card"><h2>{{ $category->name }}</h2>@foreach($posts as $post)<p><a href="/post/{{ $post->slug }}">{{ $post->title }}</a></p>@endforeach</div>
{{ $posts->links() }}
@endsection
