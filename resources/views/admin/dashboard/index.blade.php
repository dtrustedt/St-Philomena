@extends('layouts.app')
@section('content')
<h1>Admin Dashboard</h1>
<div class="row">@foreach($stats as $k => $v)<div class="col-md-3"><div class="card"><div class="card-body"><strong>{{ ucwords(str_replace('_',' ',$k)) }}</strong><div>{{ $v }}</div></div></div></div>@endforeach</div>
@endsection
