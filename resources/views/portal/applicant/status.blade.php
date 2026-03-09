@extends('layouts.app')
@section('content')
<h1>Application Status</h1>
<table class="table">
<tr><th>Application No</th><th>Path</th><th>Status</th><th>Admission Track</th></tr>
@foreach($applications as $app)
<tr>
<td>{{ $app->application_number }}</td>
<td>{{ $app->application_path }}</td>
<td>{{ $app->status }}</td>
<td>{{ $app->admission->approved_track ?? 'Pending Review' }}</td>
</tr>
@endforeach
</table>
@endsection
