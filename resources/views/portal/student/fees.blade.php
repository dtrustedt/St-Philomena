@extends('layouts.app')
@section('content')<h1>Invoices</h1>@foreach($invoices as $invoice)<div>{{ $invoice->invoice_number }} - {{ $invoice->balance }}</div>@endforeach@endsection
