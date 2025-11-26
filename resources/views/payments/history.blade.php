@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold text-gray-100 mb-6">
    Payment History – {{ $ticket->ticket_no }}
</h1>

<div class="bg-gray-800 p-6 rounded-lg text-gray-200 space-y-4">

    {{-- Ticket Details --}}
    <div class="border-b border-gray-700 pb-4">
        <p><strong>Customer:</strong> {{ $ticket->customer->name }}</p>
        <p><strong>Loan Remaining:</strong> Rs {{ number_format($ticket->loan_amount,2) }}</p>
        <p><strong>Interest Rate:</strong> {{ $ticket->interest_rate }}%</p>
        <p><strong>Due Date:</strong> {{ $ticket->due_date }}</p>
    </div>

    <h2 class="text-xl font-semibold mt-4 mb-2">Payment Records</h2>

    @if($payments->count() === 0)
        <p class="text-gray-400">No payments recorded.</p>
    @else
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-700">
                    <th class="py-2">Date</th>
                    <th>Paid Amount</th>
                    <th>Interest Paid</th>
                    <th>Principal Paid</th>
                    <th>Remaining Loan</th>
                </tr>
            </thead>

            <tbody>
                @foreach($payments as $p)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $p->created_at->format('Y-m-d H:i') }}</td>

                    <td class="text-green-400">
                        Rs {{ number_format($p->amount_paid,2) }}
                    </td>

                    <td class="text-yellow-400">
                        Rs {{ number_format($p->interest_paid,2) }}
                    </td>

                    <td class="text-indigo-400">
                        Rs {{ number_format($p->principal_paid,2) }}
                    </td>

                    <td class="text-red-400 font-semibold">
                        Rs {{ number_format($p->remaining_loan,2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="mt-6">
        <a href="{{ route('pawn_tickets.show', $ticket->id) }}"
           class="px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded text-white">
            Back to Ticket
        </a>
    </div>

</div>

@endsection
