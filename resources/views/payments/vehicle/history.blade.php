@extends('layouts.app')

@section('content')
<div class="bg-gray-900 p-6 rounded text-gray-200">

    <h2 class="text-xl font-bold mb-4">Payment History — {{ $ticket->ticket_no }}</h2>

    <div class="mb-4">
        <a href="{{ route('vehicle_tickets.show', $ticket->id) }}"
           class="px-3 py-1 bg-gray-700 hover:bg-gray-600 rounded">
            ← Back to Ticket
        </a>
    </div>

    <table class="w-full text-left table-auto">
        <thead>
            <tr class="border-b border-gray-700">
                <th class="py-2">Date</th>
                <th>Amount Paid</th>
                <th>Interest Paid</th>
                <th>Principal Paid</th>
                <th>Remaining Loan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($payments as $p)
            <tr class="border-b border-gray-700">
                <td class="py-2">{{ $p->created_at->format('Y-m-d') }}</td>
                <td>Rs {{ number_format($p->amount_paid,2) }}</td>
                <td>Rs {{ number_format($p->interest_paid,2) }}</td>
                <td>Rs {{ number_format($p->principal_paid,2) }}</td>
                <td>Rs {{ number_format($p->remaining_loan,2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
