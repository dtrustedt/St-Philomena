@extends('layouts.app')
@section('content')
<div class="p-5 mb-4 bg-light rounded-3">
    <h1>St. Philomena Catholic Hospital, Benin City</h1>
    <p>Private Catholic healthcare and health-training institution focused on healing, dignity, and excellence.</p>
</div>
<h3>Latest Announcements</h3>
<ul>
@foreach($announcements as $announcement)
<li>{{ $announcement->title }}</li>
@endforeach
</ul>
@endsection
