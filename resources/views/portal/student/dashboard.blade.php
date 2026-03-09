@extends('layouts.app')
@section('content')
<h1>Student Dashboard</h1>
@if($student)
<div class="row g-3">
  <div class="col-md-3"><div class="card"><div class="card-body"><small>Track</small><div>{{ $student->track_type }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><small>Current Year/Term</small><div>{{ $student->current_year }}/{{ $student->current_term }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><small>Published Results</small><div>{{ $publishedResults }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><small>Outstanding Balance</small><div>₦{{ number_format($outstanding, 2) }}</div></div></div></div>
</div>
@endif
@endsection
