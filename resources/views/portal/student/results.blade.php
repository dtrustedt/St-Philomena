@extends('layouts.app')
@section('content')<h1>Results</h1>@foreach($results as $result)<div>{{ $result->course->title ?? 'Course' }} - {{ $result->grade }}</div>@endforeach@endsection
