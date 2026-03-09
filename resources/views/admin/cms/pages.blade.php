@extends('layouts.app')
@section('content')<h1>CMS Pages</h1>@foreach($pages as $page)<div>{{ $page->title }}</div>@endforeach@endsection
