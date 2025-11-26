@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto bg-gray-900 p-8 rounded-xl shadow-lg text-gray-200">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i class="fa-solid fa-car-side text-blue-400"></i>
            Create Vehicle Pawn Ticket
        </h1>

        <a href="{{ route('vehicle_pawn.index') }}"
           class="px-3 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg">
           Back
        </a>
    </div>

    <form method="POST" action="{{ route('vehicle_pawn.store') }}" class="space-y-6">
        @csrf

        <div class="grid md:grid-cols-3 gap-6">

            {{-- CUSTOMER --}}
            <div>
                <label class="font-semibold text-gray-300">Customer *</label>
                <select name="customer_id"
                        class="w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-600">
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} — {{ $c->nic }}</option>
                    @endforeach
                </select>
            </div>

            {{-- VEHICLE --}}
            <div>
                <label class="font-semibold text-gray-300">Vehicle *</label>
                <select name="vehicle_id"
                        class="w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-600">
                    @foreach($vehicles as $v)
                    <option value="{{ $v->id }}">
                        {{ $v->number_plate }} — {{ $v->make }} {{ $v->model }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- PACKAGE --}}
            <div>
                <label class="font-semibold text-gray-300">Package *</label>
                <select name="package_id"
                        class="w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-purple-600">
                    @foreach($packages as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->percentage }}%)</option>
                    @endforeach
                </select>
            </div>

            {{-- LOAN --}}
            <div>
                <label class="font-semibold text-gray-300">Loan Amount *</label>
                <input type="number" step="0.01" name="loan_amount"
                       class="w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-600 text-gray-200"
                       placeholder="Enter loan amount" required>
            </div>

            {{-- SERVICE CHARGE --}}
            <div>
                <label class="font-semibold text-gray-300">Service Charge</label>
                <input type="number" step="0.01" name="service_charge_amount"
                       class="w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-200"
                       placeholder="Optional">
            </div>

            {{-- START DATE --}}
            <div>
                <label class="font-semibold text-gray-300">Start Date *</label>
                <input type="date" name="start_date"
                       class="w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-200"
                       required>
            </div>

        </div>

        <button type="submit"
                class="w-full md:w-auto px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-lg mt-4">
            Create Ticket
        </button>

    </form>

</div>

@endsection
