@extends('layouts.app')
@section('content')<h1>Admissions Review</h1>@foreach($admissions as $adm)<div>{{ $adm->application->application_number ?? '' }} - {{ $adm->status }}</div>@endforeach@endsection
