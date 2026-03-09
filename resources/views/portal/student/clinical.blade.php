@extends('layouts.app')
@section('content')<h1>Clinical Competencies</h1>@foreach($competencies as $item)<div>{{ $item->competency->title ?? '' }} - {{ $item->completed_count }}</div>@endforeach@endsection
