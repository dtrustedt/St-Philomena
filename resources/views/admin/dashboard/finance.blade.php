@extends('layouts.app')
@section('content')<h1>Finance Reports</h1><pre>{{ json_encode($report, JSON_PRETTY_PRINT) }}</pre>@endsection
