@extends('layouts.app')
@section('content')
<h1>Published Results</h1>
@if($results->isEmpty())
<div class="alert alert-info">Results not yet published.</div>
@else
<table class="table table-bordered">
<tr><th>Course</th><th>CA</th><th>Exam</th><th>Total</th><th>Status</th></tr>
@foreach($results as $result)
<tr><td>{{ $result->course->title ?? 'Course' }}</td><td>{{ $result->ca_score }}</td><td>{{ $result->exam_score }}</td><td>{{ $result->total_score }}</td><td>{{ $result->approval_status }}</td></tr>
@endforeach
</table>
<button class="btn btn-outline-primary" onclick="window.print()">Print Result Slip</button>
@endif
@endsection
