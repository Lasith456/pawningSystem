<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payment Receipt - {{ $ticket->ticket_no }}</title>

<style>
    body { font-family: sans-serif; font-size: 13px; }
    .box { border:1px solid #444; padding:10px; margin-bottom:8px; }
    .title { font-weight:bold; margin-bottom:5px; }
</style>
</head>

<body>

<h2 style="text-align:center;">NSOFT PAWN CENTER</h2>
<p style="text-align:center;">Vehicle Payment Receipt</p>
<hr>

<div style="text-align:center;">{!! $barcode !!}</div>

<div class="box">
    <div class="title">Receipt</div>
    <p>Date: {{ now()->format('Y-m-d') }}</p>
    <p>Ticket: {{ $ticket->ticket_no }}</p>
</div>

<div class="box">
    <div class="title">Customer</div>
    <p>{{ $ticket->customer->name }}</p>
    <p>NIC: {{ $ticket->customer->nic }}</p>
</div>

<div class="box">
    <div class="title">Payment</div>
    <p>Amount Paid: Rs {{ number_format($payment->amount_paid,2) }}</p>
    <p>Interest Paid: Rs {{ number_format($payment->interest_paid,2) }}</p>
    <p>Principal Paid: Rs {{ number_format($payment->principal_paid,2) }}</p>
    <p>Remaining Loan: Rs {{ number_format($payment->remaining_loan,2) }}</p>
</div>

</body>
</html>
