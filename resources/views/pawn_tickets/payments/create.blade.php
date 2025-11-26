@extends('layouts.app')

@section('content')

<div class="max-w-lg mx-auto px-6 py-8">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-coins text-yellow-500"></i>
            Make Payment
        </h2>

        <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full shadow">
            Ticket #{{ $ticket->ticket_no }}
        </span>
    </div>

    {{-- Ticket Summary --}}
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 p-6 mb-6">

        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3 flex items-center gap-2">
            <i class="fa-solid fa-file-invoice-dollar text-blue-500"></i>
            Payment Summary
        </h3>

        <div class="space-y-1 text-gray-700 dark:text-gray-300 text-sm">
            <p><strong>Loan Amount:</strong> Rs {{ number_format($ticket->loan_amount, 2) }}</p>
            <p><strong>Interest Due Today:</strong> Rs {{ number_format($currentInterest, 2) }}</p>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg shadow-sm mb-4">
            <strong class="font-semibold">Error:</strong>
            <ul class="mt-2 text-sm list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Payment Form --}}
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 p-6">

        <form method="POST" action="{{ route('pawn_tickets.payments.store', $ticket->id) }}">
            @csrf

            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                Amount to Pay
            </label>

            <input type="number"
                   name="amount"
                   step="0.01"
                   placeholder="Enter payment amount"
                   class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 
                          text-gray-900 dark:text-white rounded-lg px-3 py-2 shadow-sm
                          focus:ring-2 focus:ring-blue-600 focus:outline-none"
                   required>

            <p class="text-sm text-yellow-500 mt-2 flex items-center gap-1">
                <i class="fa-solid fa-circle-exclamation"></i>
                Must be greater than interest (Rs {{ number_format($currentInterest, 2) }})
            </p>

            {{-- Buttons --}}
            <div class="flex items-center gap-3 mt-6">

                <button class="inline-flex items-center gap-2 px-5 py-2 bg-green-600 hover:bg-green-700
                                text-white font-semibold rounded-lg shadow transition">
                    <i class="fa-solid fa-check-circle"></i> Submit Payment
                </button>

                <a href="{{ route('pawn_tickets.show', $ticket->id) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 hover:bg-gray-600 
                          text-white rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left"></i> Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
