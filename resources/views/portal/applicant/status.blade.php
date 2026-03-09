@extends('layouts.app')
@section('content')
<h1>Application Status</h1>
<table class="table"><tr><th>Application No</th><th>Status</th></tr>@foreach($applications as $app)<tr><td>{{ $app->application_number }}</td><td>{{ $app->status }}</td></tr>@endforeach</table>
@endsection
