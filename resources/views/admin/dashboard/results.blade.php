@extends('layouts.app')
@section('content')
<h1>Result Approval Workflow</h1>
<table class="table table-sm">
<tr><th>ID</th><th>Student</th><th>Status</th><th>Locked</th><th>Action</th></tr>
@foreach($results as $result)
<tr>
<td>{{ $result->id }}</td><td>{{ $result->student_id }}</td><td>{{ $result->status }}</td><td>{{ $result->is_locked ? 'Yes' : 'No' }}</td>
<td>
<form method="post" action="/admin/results/{{ $result->id }}/review">@csrf
<input type="hidden" name="status" value="approved">
<select name="stage" class="form-select form-select-sm"><option value="hod">HOD</option><option value="exam_officer">Exam Officer</option><option value="registrar">Registrar</option></select>
<button class="btn btn-success btn-sm mt-1">Approve</button>
</form>
</td>
</tr>
@endforeach
</table>
@endsection
