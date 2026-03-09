@extends('layouts.app')
@section('content')
<h1>Tuition Setup by Programme / Session / Term</h1>
<form method="post" action="/admin/finance/tuition-setup" class="row g-2">@csrf
<div class="col"><input name="programme_id" class="form-control" placeholder="Programme ID"></div>
<div class="col"><input name="session_id" class="form-control" placeholder="Session ID"></div>
<div class="col"><input name="term_id" class="form-control" placeholder="Term ID"></div>
<div class="col"><input name="fee_category_id" class="form-control" placeholder="Fee Category ID"></div>
<div class="col"><input name="year_of_study" class="form-control" placeholder="Year"></div>
<div class="col"><select name="track_type" class="form-select"><option value="standard">standard</option><option value="advanced">advanced</option></select></div>
<div class="col"><input name="amount" class="form-control" placeholder="Amount"></div>
<div class="col"><button class="btn btn-primary">Add</button></div>
</form>
<table class="table mt-3"><tr><th>Programme</th><th>Session</th><th>Term</th><th>Year</th><th>Track</th><th>Amount</th></tr>@foreach($rows as $row)<tr><td>{{ $row->programme_id }}</td><td>{{ $row->session_id }}</td><td>{{ $row->term_id }}</td><td>{{ $row->year_of_study }}</td><td>{{ $row->track_type }}</td><td>{{ $row->amount }}</td></tr>@endforeach</table>
@endsection
