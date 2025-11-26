@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Alerts --}}
    @include('layouts.alerts')

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-file-invoice-dollar text-blue-600"></i> Pawn Tickets
        </h2>

        @can('ticket-create')
        <a href="{{ route('pawn_tickets.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700
                  text-white text-sm font-semibold rounded-lg shadow transition transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> New Ticket
        </a>
        @endcan
    </div>

    {{-- Search --}}
    <div class="mb-4">
        <form method="GET" action="{{ route('pawn_tickets.index') }}"
              class="flex gap-3">

            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Search by Ticket No / Barcode / NIC / Name"
                class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700
                       text-gray-900 dark:text-gray-200 rounded-lg px-4 py-2 shadow-sm
                       focus:ring-2 focus:ring-blue-600 focus:outline-none">

            <button class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-2xl shadow-lg
                border border-gray-200 dark:border-gray-700">

        <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-100 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Ticket No</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Loan Amount</th>
                    <th class="px-6 py-3">Remaining Loan</th>
                    <th class="px-6 py-3">Interest Due</th>
                    <th class="px-6 py-3">Start</th>
                    <th class="px-6 py-3">Due</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center w-56">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                @foreach ($tickets as $t)

                    @php
                        $today = \Carbon\Carbon::today();
                        $dueDate = \Carbon\Carbon::parse($t->due_date);

                        $interest = $t->calculateInterest();
                        $remaining = $t->loan_amount - ($t->total_paid ?? 0);

                        if ($remaining <= 0)       $payStatus = 'paid';
                        elseif ($t->total_paid > 0) $payStatus = 'partial';
                        else                        $payStatus = 'unpaid';

                        $rowDanger = $dueDate < $today ? 'bg-red-50 dark:bg-red-900/30' : '';
                    @endphp

                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ $rowDanger }}">

                    <td class="px-6 py-3 font-medium">{{ $t->ticket_no }}</td>
                    <td class="px-6 py-3">{{ $t->customer->name }}</td>

                    <td class="px-6 py-3">Rs {{ number_format($t->loan_amount, 2) }}</td>

                    <td class="px-6 py-3 font-semibold text-yellow-600 dark:text-yellow-400">
                        Rs {{ number_format($remaining, 2) }}
                    </td>

                    <td class="px-6 py-3 text-blue-600 dark:text-blue-300">
                        Rs {{ number_format($interest, 2) }}
                    </td>

                    <td class="px-6 py-3">{{ $t->start_date }}</td>
                    <td class="px-6 py-3">{{ $t->due_date }}</td>

                    {{-- Status Badge --}}
                    <td class="px-6 py-3">
                        @if ($payStatus === 'paid')
                            <span class="px-2 py-1 rounded-md bg-green-200 text-green-800 text-xs font-semibold">Paid</span>
                        @elseif ($payStatus === 'partial')
                            <span class="px-2 py-1 rounded-md bg-yellow-200 text-yellow-800 text-xs font-semibold">Partially Paid</span>
                        @else
                            <span class="px-2 py-1 rounded-md bg-red-200 text-red-800 text-xs font-semibold">Unpaid</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-3 text-center flex justify-center gap-3 flex-wrap">

                        {{-- View --}}
                        <a href="{{ route('pawn_tickets.show', $t->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-100 hover:bg-blue-200
                                  text-blue-700 rounded-md font-medium text-xs transition">
                           <i class="fa-solid fa-eye"></i> View
                        </a>

                        {{-- Pay --}}
                        <a href="{{ route('payments.create', $t->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-100 hover:bg-green-200
                                  text-green-700 rounded-md font-medium text-xs transition">
                           <i class="fa-solid fa-coins"></i> Pay
                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $tickets->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
