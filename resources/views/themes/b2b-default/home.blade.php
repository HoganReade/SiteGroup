@extends('themes.b2b-default.layout')
@section('content')
<div class="card"><h2>解决方案</h2><p>面向企业客户的服务页面。</p></div>
<div class="card"><h3>案例内容</h3>@foreach($posts as $post)<p><a href="/post/{{ $post->slug }}">{{ $post->title }}</a></p>@endforeach</div>
@endsection
