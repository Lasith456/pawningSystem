@extends('layouts.app')

@section('content')

<div class="bg-gray-900 p-8 rounded-xl shadow-lg text-gray-200">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold flex items-center gap-2">
            <i class="fa-solid fa-car-side text-blue-400"></i>
            Vehicle Pawn Ticket — {{ $ticket->ticket_no }}
        </h2>

        <div class="flex gap-2">
            <a href="{{ route('vehicle_tickets.print', $ticket->id) }}"
               class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 rounded-lg text-black font-semibold shadow">
                🖨 Print A5
            </a>

            <a href="{{ route('vehicle_tickets.pdf', $ticket->id) }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-lg text-white shadow">
                ⬇ PDF
            </a>

            <a href="{{ route('payments.create', $ticket->id) }}"
               class="px-4 py-2 bg-green-600 hover:bg-green-700 rounded-lg text-white shadow">
                ➕ Add Payment
            </a>
        </div>
    </div>

    {{-- BARCODE --}}
    <div class="flex justify-center mb-6">
        <div class="bg-gray-800 p-3 rounded-lg shadow-md">
            {!! $barcode !!}
        </div>
    </div>


    {{-- MAIN GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- CUSTOMER --}}
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-3 border-b border-gray-700 pb-1">Customer Details</h3>
            <p><strong>Name:</strong> {{ $ticket->customer->name }}</p>
            <p><strong>NIC:</strong> {{ $ticket->customer->nic }}</p>
            <p><strong>Mobile:</strong> {{ $ticket->customer->mobile }}</p>
        </div>

        {{-- VEHICLE --}}
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-3 border-b border-gray-700 pb-1">Vehicle Details</h3>
            <p><strong>Plate:</strong> {{ $ticket->vehicle->number_plate }}</p>
            <p><strong>Make:</strong> {{ $ticket->vehicle->make }}</p>
            <p><strong>Model:</strong> {{ $ticket->vehicle->model }}</p>
            <p><strong>Year:</strong> {{ $ticket->vehicle->year }}</p>

            <p><strong>Market Value:</strong>
                Rs {{ number_format($ticket->vehicle->market_value,2) }}
            </p>

            <p class="font-bold text-blue-300"><strong>Net Value:</strong>
                Rs {{ number_format($ticket->vehicle->net_value,2) }}
            </p>
        </div>

        {{-- FINANCIAL --}}
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-3 border-b border-gray-700 pb-1">Financial Details</h3>

            <p><strong>Loan Amount:</strong> Rs {{ number_format($ticket->loan_amount,2) }}</p>
            <p><strong>Interest Rate:</strong> {{ $ticket->interest_rate }}%</p>

            <p><strong>Interest Due Today:</strong>
                Rs {{ number_format($currentInterest,2) }}
            </p>

            <p class="mt-2 text-yellow-300 font-semibold">
                Remaining Loan:
                Rs {{ number_format($ticket->remainingLoan(),2) }}
            </p>

            <p class="mt-1 text-yellow-300 font-semibold">
                Remaining Interest:
                Rs {{ number_format($ticket->remainingInterest(),2) }}
            </p>

            <p class="mt-3 text-green-400 font-bold text-lg">
                Total Payable Today:
                Rs {{ number_format($ticket->totalPayableToday(),2) }}
            </p>
        </div>

        {{-- DATES --}}
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-3 border-b border-gray-700 pb-1">Dates & Status</h3>
            <p><strong>Start:</strong> {{ $ticket->start_date->format('Y-m-d') }}</p>
            <p><strong>Due:</strong> {{ $ticket->due_date->format('Y-m-d') }}</p>

            <p class="mt-2">
                <strong>Status:</strong>
                @if($ticket->status === 'active')
                    <span class="px-2 py-1 bg-green-700 text-white rounded text-xs">Active</span>
                @else
                    <span class="px-2 py-1 bg-red-700 text-white rounded text-xs">Closed</span>
                @endif
            </p>
        </div>

    </div>


    {{-- PAYMENT HISTORY --}}
    <div class="mt-10">
        <h3 class="text-lg font-bold mb-3">Payment History</h3>

        <div class="overflow-x-auto rounded-lg shadow">
            <table class="w-full text-left bg-gray-800 text-gray-300 rounded">
                <thead class="bg-gray-700 text-gray-100">
                    <tr>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Amount</th>
                        <th class="px-4 py-2">Interest</th>
                        <th class="px-4 py-2">Principal</th>
                        <th class="px-4 py-2">Remaining</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($payments as $p)
                    <tr class="border-t border-gray-700 hover:bg-gray-700/50 transition">
                        <td class="px-4 py-2">{{ $p->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2">Rs {{ number_format($p->amount_paid,2) }}</td>
                        <td class="px-4 py-2">Rs {{ number_format($p->interest_paid,2) }}</td>
                        <td class="px-4 py-2">Rs {{ number_format($p->principal_paid,2) }}</td>
                        <td class="px-4 py-2 font-semibold">
                            Rs {{ number_format($p->remaining_loan,2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
