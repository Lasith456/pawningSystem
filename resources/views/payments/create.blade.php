@extends('layouts.app')

@section('content')

<h1 class="text-xl font-bold text-gray-100 mb-4">
    Make Payment – {{ $ticket->ticket_no }}
</h1>

<div class="bg-gray-800 p-6 rounded text-gray-200 space-y-4">

    <div>
        <p><strong>Customer:</strong> {{ $ticket->customer->name }}</p>
        <p><strong>Loan Amount Remaining:</strong> Rs {{ number_format($remainingLoan,2) }}</p>
        <p><strong>Interest Due Today:</strong> Rs {{ number_format($currentInterest,2) }}</p>
    </div>

    <form action="{{ route('payments.store', $ticket->id) }}" method="POST">
        @csrf

        <label class="block mb-2">Enter Payment Amount</label>
        <input type="number" name="amount"
               step="0.01"
               class="w-full px-3 py-2 rounded bg-gray-700 text-white"
               required>

        @error('amount')
            <p class="text-red-400 mt-1">{{ $message }}</p>
        @enderror

        <button type="submit"
                class="mt-4 px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
            Submit Payment
        </button>
    </form>

</div>

@endsection
