@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-8 space-y-8">

    {{-- PAGE HEADER --}}
    <div class="flex items-center justify-between print:hidden">
        <h2 class="text-2xl font-bold text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-receipt text-blue-500"></i>
            Pawn Ticket — {{ $ticket->ticket_no }}
        </h2>

        <div class="flex gap-3">
            <a href="{{ route('pawn_tickets.pdf', $ticket->id) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700
                      text-white rounded-lg shadow transition">
               <i class="fa-solid fa-file-pdf"></i> Download PDF
            </a>

            <button onclick="printTicket()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700
                       text-white rounded-lg shadow transition">
                <i class="fa-solid fa-print"></i> Print
            </button>
        </div>
    </div>

    {{-- PRINT LETTERHEAD --}}
    <div class="text-center mb-4 hidden print:block">
        <h2 class="text-xl font-bold">🟡 NSOFT PAWN CENTER</h2>
        <p>No 25, Main Street, Colombo</p>
        <p>Tel: 011-2345678</p>
        <hr class="border-gray-500 mt-2">
    </div>

    {{-- BARCODE --}}
    <div class="flex justify-center mt-6 print:mt-2">
        <svg id="barcode"></svg>
    </div>

    {{-- MAIN CONTENT --}}
    <div id="print-area"
         class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

        {{-- CUSTOMER --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <i class="fa-solid fa-user text-yellow-500"></i> Customer Details
            </h3>
            <p><strong>Name:</strong> {{ $ticket->customer->name }}</p>
            <p><strong>NIC:</strong> {{ $ticket->customer->nic }}</p>
            <p><strong>Mobile:</strong> {{ $ticket->customer->mobile }}</p>
        </div>

        {{-- PACKAGE --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <i class="fa-solid fa-box text-blue-500"></i> Package Details
            </h3>

            <p><strong>{{ $ticket->package->name }}</strong></p>
            <p>Interest Rate: {{ $ticket->package->percentage }}%</p>
            <p>Duration: {{ $ticket->package->months }} months</p>

            @if($ticket->serviceCharge)
                <p class="mt-3"><strong>Service Charge:</strong> {{ $ticket->serviceCharge->percentage }}%</p>
                <p><strong>Grace Days:</strong> {{ $ticket->serviceCharge->grace_days }}</p>
            @endif
        </div>

        {{-- GOLD --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <i class="fa-solid fa-ring text-yellow-500"></i> Gold Item
            </h3>

            <p><strong>Name:</strong> {{ $ticket->goldItem->name }}</p>
            <p><strong>Karat:</strong> {{ $ticket->goldItem->karat->name }}</p>
            <p><strong>Weight:</strong> {{ $ticket->goldItem->weight_grams }} g</p>

            <p class="mt-2">Market Value: Rs {{ number_format($ticket->goldItem->market_value, 2) }}</p>
            <p>Damage Amount: Rs {{ number_format($ticket->goldItem->damage_amount, 2) }}</p>

            <p class="font-bold mt-1 text-green-500">
                Net Value: Rs {{ number_format($ticket->goldItem->net_value, 2) }}
            </p>
        </div>

        {{-- FINANCIAL --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <i class="fa-solid fa-coins text-green-500"></i> Financial Details
            </h3>

            <p>Loan Amount: <strong>Rs {{ number_format($ticket->loan_amount, 2) }}</strong></p>
            <p>Interest Rate: {{ $ticket->interest_rate }}%</p>
            <p>Interest (Today): Rs {{ number_format($currentInterest, 2) }}</p>

            <p class="font-bold text-blue-500 mt-2">
                Total Payable: Rs {{ number_format($ticket->loan_amount + $currentInterest + $ticket->service_charge_amount, 2) }}
            </p>
        </div>

        {{-- DATES --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl border border-gray-200 dark:border-gray-700 p-6 md:col-span-2">
            <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <i class="fa-solid fa-calendar-days text-pink-500"></i> Dates
            </h3>

            <p>Start Date: {{ $ticket->start_date }}</p>
            <p>Due Date: {{ $ticket->due_date }}</p>

            <p class="mt-2">
                Status:
                <span class="px-3 py-1 rounded-md text-sm font-semibold
                    {{ $ticket->status == 'active'
                        ? 'bg-green-200 text-green-800'
                        : 'bg-red-200 text-red-800' }}">
                    {{ ucfirst($ticket->status) }}
                </span>
            </p>
        </div>

        {{-- PAYMENT HISTORY --}}
        <div class="md:col-span-2">
            <h2 class="text-xl font-bold text-gray-100 mt-6 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-orange-400"></i> Payment History
            </h2>

            <div class="overflow-x-auto rounded-lg shadow bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
                    <thead class="bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-100 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Paid</th>
                            <th class="px-4 py-3">Interest</th>
                            <th class="px-4 py-3">Principal</th>
                            <th class="px-4 py-3">Balance</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @foreach ($ticket->payments as $payment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3">{{ $payment->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">Rs {{ number_format($payment->amount_paid, 2) }}</td>
                            <td class="px-4 py-3">Rs {{ number_format($payment->interest_paid, 2) }}</td>
                            <td class="px-4 py-3">Rs {{ number_format($payment->principal_paid, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-yellow-600 dark:text-yellow-400">
                                Rs {{ number_format($payment->remaining_loan, 2) }}
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ACTION BUTTONS --}}
    <div class="flex gap-3 mt-6 print:hidden">
        <a href="{{ route('payments.create', $ticket->id) }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700
                  text-white rounded-lg shadow transition">
           <i class="fa-solid fa-coins"></i> Make Payment
        </a>

        <a href="{{ route('payments.history', $ticket->id) }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 hover:bg-gray-600
                  text-white rounded-lg shadow transition">
           <i class="fa-solid fa-list"></i> Full Payment History
        </a>

        <a href="{{ route('pawn_tickets.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500
                  text-white rounded-lg shadow transition">
           <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

</div>

{{-- BARCODE SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        JsBarcode("#barcode", "{{ $ticket->ticket_no }}", {
            format: "CODE128",
            width: 2,
            height: 60,
            displayValue: true,
            fontSize: 14
        });
    });

    function printTicket() {
        window.print();
    }
</script>

{{-- PRINT MODE STYLING --}}
<style>
@media print {

    nav, header, footer, .print\:hidden, .sidebar, .lg\:fixed {
        display: none !important;
    }

    body {
        background: #fff !important;
    }

    #print-area > div {
        background: #fff !important;
        color: #000 !important;
        border: 1px solid #ccc !important;
        box-shadow: none !important;
    }
}
</style>

@endsection
