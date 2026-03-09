@extends('layouts.app')
@section('content')
<h1>Tuition & Statement of Account</h1>
<p><strong>Total Billed:</strong> ₦{{ number_format($statement['billed'], 2) }} | <strong>Outstanding:</strong> ₦{{ number_format($statement['outstanding'], 2) }}</p>
<table class="table table-striped">
<tr><th>Invoice</th><th>Category</th><th>Session/Term</th><th>Track</th><th>Amount</th><th>Balance</th></tr>
@forelse($invoices as $invoice)
<tr>
<td>{{ $invoice->invoice_number }}</td><td>{{ $invoice->fee_category }}</td><td>{{ $invoice->session_id }}/{{ $invoice->term_id }}</td><td>{{ $invoice->track_type }}</td><td>{{ $invoice->amount }}</td><td>{{ $invoice->balance }}</td>
</tr>
@empty
<tr><td colspan="6">No invoices yet.</td></tr>
@endforelse
</table>
@endsection
