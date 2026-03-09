@extends('layouts.app')
@section('content')
<h1>News & Announcements</h1>
@foreach($posts as $post)
<article class="mb-3 border-bottom pb-2"><h5>{{ $post->title }}</h5></article>
@endforeach
{{ $posts->links() }}
@endsection
