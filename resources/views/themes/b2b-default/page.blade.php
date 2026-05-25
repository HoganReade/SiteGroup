@extends('themes.b2b-default.layout')
@section('content')
<div class="card"><h2>{{ $page->title }}</h2>{!! $page->content !!}</div>
@endsection
