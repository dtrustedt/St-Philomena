@extends('layouts.app')
@section('content')
<h1>Apply</h1>
<form method="post" action="/portal/applicant/apply">@csrf
<div class="row g-2">
<div class="col-md-6"><input name="surname" class="form-control" placeholder="Surname"></div>
<div class="col-md-6"><input name="first_name" class="form-control" placeholder="First name"></div>
<div class="col-md-6"><input name="email" class="form-control" placeholder="Email"></div>
<div class="col-md-6"><input name="phone" class="form-control" placeholder="Phone"></div>
<div class="col-md-6"><select name="gender" class="form-select"><option value="male">Male</option><option value="female">Female</option></select></div>
<div class="col-md-6"><select name="programme_id" class="form-select">@foreach($programmes as $programme)<option value="{{ $programme->id }}">{{ $programme->name }}</option>@endforeach</select></div>
<div class="col-md-6"><input name="session_id" class="form-control" value="1"></div>
</div>
<button class="btn btn-success mt-3">Save & Continue</button></form>
@endsection
