@extends('layouts.app')

@section('content')
<div class="p-4">
    <h2 class="text-xl font-bold mb-4">Vehicle Pawn Payments</h2>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="table-auto w-full">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="p-2">Ticket No</th>
                    <th class="p-2">Customer</th>
                    <th class="p-2">Vehicle</th>
                    <th class="p-2">Amount</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $pay)
                <tr class="border-b">
                    <td class="p-2">{{ $pay->ticket->ticket_no }}</td>
                    <td class="p-2">{{ $pay->ticket->customer->name }}</td>
                    <td class="p-2">{{ $pay->ticket->vehicle->number_plate }}</td>
                    <td class="p-2 text-green-600 font-bold">Rs. {{ number_format($pay->amount,2) }}</td>
                    <td class="p-2">{{ $pay->created_at->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
