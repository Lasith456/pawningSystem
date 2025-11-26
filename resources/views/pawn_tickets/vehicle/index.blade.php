@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-100 flex items-center gap-2">
        <i class="fa-solid fa-car text-blue-400"></i>
        Vehicle Pawn Tickets
    </h1>

    @can('ticket-create')
    <a href="{{ route('vehicle_pawn.create') }}"
       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-lg text-white shadow">
        + New Vehicle Ticket
    </a>
    @endcan
</div>

<div class="bg-gray-800 p-6 rounded-xl shadow-lg text-gray-200">

    {{-- SEARCH --}}
    <form method="GET" action="{{ route('vehicle_pawn.index') }}" class="mb-6">
        <input type="text" name="search"
               placeholder="Search: Ticket No, NIC, Plate, Barcode"
               value="{{ request('search') }}"
               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600">
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-700 text-gray-300 text-sm">
                    <th class="py-2">Ticket No</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Loan</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="text-gray-200">
                @foreach($tickets as $t)
                <tr class="border-b border-gray-700 hover:bg-gray-700/40 transition">

                    <td class="py-3 font-semibold">{{ $t->ticket_no }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>{{ $t->vehicle->number_plate }} ({{ $t->vehicle->make }})</td>
                    <td>Rs {{ number_format($t->loan_amount, 2) }}</td>
                    <td>{{ $t->due_date->format('Y-m-d') }}</td>

                    <td>
                        @php
                            $status = $t->remainingLoan() == 0 ? 'Paid'
                                : ($t->totalPrincipalPaid() > 0 ? 'Partially Paid' : 'Unpaid');

                            $color = $status === 'Paid' ? 'green'
                                : ($status === 'Partially Paid' ? 'yellow' : 'red');
                        @endphp

                        <span class="px-2 py-1 text-xs rounded bg-{{ $color }}-700 text-white">
                            {{ $status }}
                        </span>
                    </td>

                    <td class="text-right">
                        <a href="{{ route('vehicle_tickets.show', $t->id) }}"
                           class="text-indigo-400 hover:underline">View</a>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tickets->links() }}</div>

</div>

@endsection
