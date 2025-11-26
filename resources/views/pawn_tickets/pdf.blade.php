<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pawn Ticket - {{ $ticket->ticket_no }}</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        body {
            margin: 10px;
            font-size: 11px;
        }

        .ticket-wrapper {
            border: 1px solid #000;
            padding: 8px;
            height: 100%;
        }

        .row {
            display: table;
            width: 100%;
        }
        .col-6 {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        h1, h2, h3, h4 {
            margin: 0;
            padding: 0;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .mt-5 { margin-top: 5px; }
        .mt-10 { margin-top: 10px; }
        .mb-5 { margin-bottom: 5px; }
        .mb-10 { margin-bottom: 10px; }
        .underline { text-decoration: underline; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 3px 4px;
        }

        .no-border td,
        .no-border th {
            border: none;
        }

        .small { font-size: 9px; }

        .sign-line {
            border-top: 1px solid #000;
            margin-top: 18px;
            padding-top: 2px;
            text-align: center;
            font-size: 9px;
        }

        .barcode {
            margin-top: 4px;
            text-align: right;
        }
    </style>
</head>
<body>

<div class="ticket-wrapper">

    {{-- HEADER --}}
    <div class="row">
        <div class="col-6">
            {{-- YOUR LOGO (optional) --}}
            {{-- <img src="{{ public_path('logo.png') }}" height="40"> --}}
            <h2>YOUR PAWN SHOP NAME</h2>
            <div class="small">
                Address line 1<br>
                Address line 2<br>
                Tel: 0XX-XXXXXXX
            </div>
        </div>

        <div class="col-6 text-right">
            <h3 class="underline">PAWN TICKET</h3>
            <div class="mt-5">
                <strong>Ticket No:</strong> {{ $ticket->ticket_no }}<br>
                <strong>Date:</strong> {{ \Carbon\Carbon::parse($ticket->start_date)->format('Y-m-d') }}<br>
                <strong>Maturity:</strong> {{ \Carbon\Carbon::parse($ticket->due_date)->format('Y-m-d') }}
            </div>
            <div class="barcode">
                {{-- barcode SVG from controller --}}
                {!! $barcode !!}
            </div>
        </div>
    </div>

    {{-- CUSTOMER SECTION --}}
    <table class="mt-10">
        <tr>
            <th style="width:18%;">Customer</th>
            <td style="width:32%;">{{ $ticket->customer->name ?? '-' }}</td>

            <th style="width:15%;">NIC</th>
            <td style="width:35%;">{{ $ticket->customer->nic ?? '-' }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td colspan="3">
                {{ $ticket->customer->address ?? '-' }}
            </td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $ticket->customer->phone ?? '-' }}</td>

            <th>Account No</th>
            <td>{{ $ticket->customer->account_no ?? '-' }}</td>
        </tr>
    </table>

    {{-- GOLD / ITEM DETAILS --}}
    @php
        $gold = $ticket->goldItem;
    @endphp

    <table class="mt-10">
        <tr>
            <th colspan="4" class="text-center">Article Details</th>
        </tr>
        <tr>
            <th style="width:20%;">Description</th>
            <td style="width:30%;">{{ $gold->name ?? '-' }}</td>

            <th style="width:20%;">Carat</th>
            <td style="width:30%;">{{ $gold && $gold->karat ? $gold->karat->name : ($ticket->gold_karat_id ?? '-') }}</td>
        </tr>
        <tr>
            <th>Total Weight (g)</th>
            <td>{{ number_format($gold->weight_grams ?? 0, 2) }}</td>

            <th>Market Value (Rs)</th>
            <td>{{ number_format($gold->market_value ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Damage (Rs)</th>
            <td>{{ number_format($gold->damage_amount ?? 0, 2) }}</td>

            <th>Net Value (Rs)</th>
            <td>{{ number_format($gold->net_value ?? 0, 2) }}</td>
        </tr>
    </table>

    {{-- LOAN & INTEREST --}}
    <table class="mt-10">
        <tr>
            <th style="width:40%;">Loan / Advance (Rs)</th>
            <td style="width:20%;" class="text-right">{{ number_format($ticket->loan_amount, 2) }}</td>

            <th style="width:20%;">Interest (per month)</th>
            <td style="width:20%;" class="text-right">
                {{ number_format($ticket->interest_rate, 2) }} %
            </td>
        </tr>
        <tr>
            <th>Service Charge</th>
            <td class="text-right">
                {{ $ticket->serviceCharge ? number_format($ticket->service_charge_amount, 2) : '0.00' }}
            </td>

            <th>Current Interest Due</th>
            <td class="text-right">{{ number_format($currentInterest, 2) }}</td>
        </tr>
        <tr>
            <th>Total Payable at Redemption*</th>
            @php
                $total = $ticket->loan_amount + $currentInterest + ($ticket->service_charge_amount ?? 0);
            @endphp
            <td colspan="3" class="text-right">{{ number_format($total, 2) }}</td>
        </tr>
    </table>

    {{-- TERMS (SHORT) --}}
    <div class="mt-10 small">
        I hereby pawn and hand over to the above pawn shop the article(s) described here. I confirm that I am
        the rightful owner of the article(s) and agree to the terms and conditions of this contract of pawn.
    </div>

    {{-- SIGNATURES --}}
    <div class="row mt-10">
        <div class="col-6">
            <div class="sign-line">Pawner / Customer Signature</div>
        </div>
        <div class="col-6">
            <div class="sign-line">Authorised Officer</div>
        </div>
    </div>

    <div class="mt-5 small text-right">
        *Approximate amount. Interest recalculated on payment date.
    </div>

</div>

</body>
</html>
