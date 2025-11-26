@extends('layouts.app')

@section('content')
<div class="p-6">

    <h2 class="text-xl font-bold mb-4">Vehicle Pawn Payments</h2>

    <div class="bg-white rounded shadow p-4">
        @if($payments->count() == 0)
            <p class="text-gray-600">No payments found.</p>
        @else
        <table class="table-auto w-full border">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="p-2 border">Ticket No</th>
                    <th class="p-2 border">Customer</th>
                    <th class="p-2 border">Vehicle</th>
                    <th class="p-2 border">Amount</th>
                    <th class="p-2 border">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td class="p-2 border">{{ $payment->ticket->ticket_no }}</td>
                    <td class="p-2 border">{{ $payment->ticket->customer->name }}</td>
                    <td class="p-2 border">{{ $payment->ticket->vehicle->number_plate }}</td>
                    <td class="p-2 border text-green-700 font-bold">
                        Rs {{ number_format($payment->amount_paid, 2) }}
                    </td>
                    <td class="p-2 border">{{ $payment->created_at->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $payments->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
