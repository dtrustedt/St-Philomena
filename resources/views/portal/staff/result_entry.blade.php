@extends('layouts.app')
@section('content')
<h1>Result Entry (Tutor/Lecturer)</h1>
<p>Assigned courses only. Save draft first, then submit for moderation workflow.</p>
@if($courses->isEmpty())
<div class="alert alert-warning">No courses are assigned to your account for this term/session.</div>
@else
<ul>
@foreach($courses as $course)
<li>{{ $course->code }} - {{ $course->title }}</li>
@endforeach
</ul>
@endif
<form method="post" action="/portal/staff/results">@csrf
<div class="row g-2">
<div class="col-md-3"><input name="result_id" class="form-control" placeholder="Result ID"></div>
<div class="col-md-3"><input name="ca_score" class="form-control" placeholder="CA Score"></div>
<div class="col-md-3"><input name="exam_score" class="form-control" placeholder="Exam Score"></div>
<div class="col-md-3"><select name="submit" class="form-select"><option value="0">Save Draft</option><option value="1">Submit for Review</option></select></div>
</div>
<button class="btn btn-primary mt-3">Save</button>
</form>
@endsection
