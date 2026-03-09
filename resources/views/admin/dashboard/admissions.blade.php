@extends('layouts.app')
@section('content')
<h1>Admissions Review</h1>
@foreach($admissions as $adm)
<div class="card mb-2"><div class="card-body">
<div><strong>{{ $adm->application->application_number ?? '' }}</strong> | Path: {{ $adm->application->application_path ?? '' }} | Prior: {{ $adm->application->applicant->prior_qualification_type ?? 'none' }}</div>
<div>Status: {{ $adm->status }} | Track: {{ $adm->approved_track ?? 'pending' }}</div>
<form method="post" action="/admin/admissions/{{ $adm->id }}/status" class="row g-2 mt-2">@csrf
<div class="col"><select name="status" class="form-select"><option>pending</option><option>shortlisted</option><option>interview</option><option>admitted</option><option>rejected</option></select></div>
<div class="col"><select name="advanced_approved" class="form-select"><option value="0">Standard</option><option value="1">Advanced Standing</option></select></div>
<div class="col"><input name="comment" class="form-control" placeholder="Remark"></div>
<div class="col"><button class="btn btn-sm btn-success">Update</button></div>
</form>
</div></div>
@endforeach
@endsection
