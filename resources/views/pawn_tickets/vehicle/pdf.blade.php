<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Vehicle Pawn Ticket - {{ $ticket->ticket_no }}</title>

<style>
    body { font-family: Arial, sans-serif; font-size: 13px; color:#000; }
    .box { border:1px solid #444; padding:10px; margin-bottom:10px; border-radius:6px; }
    .title { font-weight:bold; margin-bottom:6px; font-size:14px; text-transform:uppercase; }
    .header { text-align:center; margin-bottom:15px; }
    .header h2 { margin:0; font-size:20px; }
    .header p { margin:2px 0; }
    hr { border:none; border-top:1px solid #555; margin:10px 0; }
</style>
</head>

<body>

<div class="header">
    <h2>NSOFT PAWN CENTER</h2>
    <p>Vehicle Pawn Ticket</p>
    <p>Ticket No: <strong>{{ $ticket->ticket_no }}</strong></p>
    <hr>
</div>

<div style="text-align:center; margin-bottom:10px;">
    {!! $barcode !!}
</div>

<div class="box">
    <div class="title">Customer</div>
    <p><strong>Name:</strong> {{ $ticket->customer->name }}</p>
    <p><strong>NIC:</strong> {{ $ticket->customer->nic }}</p>
</div>

<div class="box">
    <div class="title">Vehicle Details</div>
    <p><strong>Plate:</strong> {{ $ticket->vehicle->number_plate }}</p>
    <p><strong>Make:</strong> {{ $ticket->vehicle->make }}</p>
    <p><strong>Model:</strong> {{ $ticket->vehicle->model }}</p>
    <p><strong>Year:</strong> {{ $ticket->vehicle->year }}</p>
    <p><strong>Market Value:</strong> Rs {{ number_format($ticket->vehicle->market_value,2) }}</p>
    <p><strong>Net Value:</strong> Rs {{ number_format($ticket->vehicle->net_value,2) }}</p>
</div>

<div class="box">
    <div class="title">Financial Details</div>
    <p><strong>Loan Amount:</strong> Rs {{ number_format($ticket->loan_amount,2) }}</p>
    <p><strong>Interest Today:</strong> Rs {{ number_format($currentInterest,2) }}</p>
    <p><strong>Total Payable:</strong> Rs {{ number_format($ticket->totalPayableToday(),2) }}</p>
</div>

</body>
</html>
