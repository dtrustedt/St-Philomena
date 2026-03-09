@extends('layouts.app')
@section('content')
<h1>Apply</h1>
<form method="post" action="/portal/applicant/apply" enctype="multipart/form-data">@csrf
<div class="row g-2">
<div class="col-md-6"><input name="surname" class="form-control" placeholder="Surname"></div>
<div class="col-md-6"><input name="first_name" class="form-control" placeholder="First name"></div>
<div class="col-md-6"><input name="email" class="form-control" placeholder="Email"></div>
<div class="col-md-6"><input name="phone" class="form-control" placeholder="Phone"></div>
<div class="col-md-6"><select name="gender" class="form-select"><option value="male">Male</option><option value="female">Female</option></select></div>
<div class="col-md-6"><select name="programme_id" class="form-select">@foreach($programmes as $programme)<option value="{{ $programme->id }}">{{ $programme->name }}</option>@endforeach</select></div>
<div class="col-md-6"><input name="session_id" class="form-control" value="1"></div>
<div class="col-md-6"><select name="application_path" class="form-select"><option value="standard">Standard Entry (4 years / 12 terms)</option><option value="prior_qualification">Prior Qualification Path</option></select></div>
<div class="col-md-6"><select name="prior_qualification_type" class="form-select"><option value="none">None</option><option value="nursing_completed">Nursing completed</option><option value="midwifery_completed">Midwifery completed</option></select></div>
<div class="col-md-6"><input name="awarding_institution" class="form-control" placeholder="Awarding Institution"></div>
<div class="col-md-6"><input name="qualification_year" class="form-control" placeholder="Qualification Year"></div>
<div class="col-md-6"><input name="certificate_reference" class="form-control" placeholder="Certificate Number/Reference"></div>
<div class="col-md-6"><input name="prior_qualification_proof" type="file" class="form-control"></div>
<div class="col-12"><textarea name="supporting_remarks" class="form-control" placeholder="Supporting remarks"></textarea></div>
</div>
<button class="btn btn-success mt-3">Save & Continue</button></form>
@endsection
