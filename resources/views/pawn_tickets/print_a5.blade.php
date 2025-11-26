<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pawn Ticket - {{ $ticket->ticket_no }}</title>

    <style>
        @page {
            size: A5;
            margin: 10mm;
        }

        body {
            font-family: Arial, sans-serif;
            color: #111;
            font-size: 13px;
        }

        /* Remove UI when printing */
        @media print {
            .no-print { display: none !important; }
        }

        .ticket-wrapper {
            width: 100%;
            padding: 10px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 22px;
            margin: 0;
            letter-spacing: 1px;
        }

        .header p {
            margin: 2px 0;
            font-size: 12px;
        }

        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .box {
            border: 1px solid #000;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 12px;
            background: #fafafa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        td {
            padding: 3px 0;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Barcode */
        .barcode {
            text-align: center;
            margin-top: 12px;
        }

        /* Print Button */
        .btn-print {
            padding: 8px 14px;
            background: #2563eb;
            color: #fff;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            border: none;
        }
    </style>

    <!-- JSBarcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>

<body>

{{-- PRINT BUTTON --}}
<div class="no-print" style="margin-bottom: 10px;">
    <button onclick="window.print()" class="btn-print">
        🖨 Print Ticket
    </button>
</div>

<div class="ticket-wrapper">

    {{-- LETTERHEAD --}}
    <div class="header">
        <h1>NSOFT PAWNING CENTER</h1>
        <p>No. 123, Main Street, Colombo</p>
        <p>Tel: 011-2345678 • Email: info@nsoft.lk</p>
        <hr style="margin-top: 8px;">
    </div>

    {{-- TITLE --}}
    <h2 style="margin-bottom:10px; font-size:17px; border-bottom:1px solid #000; padding-bottom:4px;">
        Pawn Ticket
    </h2>

    {{-- CUSTOMER + PACKAGE --}}
    <div class="grid-2">
        <div class="box">
            <div class="section-title">Customer Details</div>
            <table>
                <tr><td>Name:</td><td>{{ $ticket->customer->name }}</td></tr>
                <tr><td>NIC:</td><td>{{ $ticket->customer->nic }}</td></tr>
                <tr><td>Mobile:</td><td>{{ $ticket->customer->mobile }}</td></tr>
            </table>
        </div>

        <div class="box">
            <div class="section-title">Package</div>
            <table>
                <tr><td>Name:</td><td>{{ $ticket->package->name }}</td></tr>
                <tr><td>Rate:</td><td>{{ $ticket->package->percentage }}%</td></tr>
                <tr><td>Months:</td><td>{{ $ticket->package->months }}</td></tr>
            </table>
        </div>
    </div>

    {{-- GOLD DETAILS --}}
    <div class="box">
        <div class="section-title">Gold Item</div>
        <table>
            <tr><td>Item:</td><td>{{ $ticket->goldItem->name }}</td></tr>
            <tr><td>Karat:</td><td>{{ $ticket->goldItem->karat->name }}</td></tr>
            <tr><td>Weight:</td><td>{{ $ticket->goldItem->weight_grams }} g</td></tr>
            <tr><td>Market Value:</td><td>Rs {{ number_format($ticket->goldItem->market_value, 2) }}</td></tr>
            <tr><td>Damage:</td><td>Rs {{ number_format($ticket->goldItem->damage_amount, 2) }}</td></tr>
            <tr><td><strong>Net Value:</strong></td>
                <td><strong>Rs {{ number_format($ticket->goldItem->net_value, 2) }}</strong></td></tr>
        </table>
    </div>

    {{-- FINANCIAL DETAILS --}}
    <div class="box">
        <div class="section-title">Loan Details</div>
        <table>
            <tr><td>Loan Amount:</td><td>Rs {{ number_format($ticket->loan_amount, 2) }}</td></tr>
            <tr><td>Interest Rate:</td><td>{{ $ticket->interest_rate }}%</td></tr>
            <tr><td>Interest to Date:</td><td>Rs {{ number_format($currentInterest, 2) }}</td></tr>
            <tr>
                <td><strong>Total Payable:</strong></td>
                <td>
                    <strong>
                        Rs {{ number_format($ticket->loan_amount + $currentInterest + $ticket->service_charge_amount, 2) }}
                    </strong>
                </td>
            </tr>
        </table>
    </div>

    {{-- DATES --}}
    <div class="box">
        <div class="section-title">Dates</div>
        <table>
            <tr><td>Start Date:</td><td>{{ $ticket->start_date }}</td></tr>
            <tr><td>Due Date:</td><td>{{ $ticket->due_date }}</td></tr>
            <tr><td>Status:</td><td>{{ ucfirst($ticket->status) }}</td></tr>
        </table>
    </div>

    {{-- BARCODE --}}
    <div class="barcode">
        <svg id="barcode"></svg>
    </div>

</div>

<script>
    JsBarcode("#barcode", "{{ $ticket->ticket_no }}", {
        format: "CODE128",
        width: 2,
        height: 55,
        displayValue: true
    });
</script>

</body>
</html>
