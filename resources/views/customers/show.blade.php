@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-user text-blue-600"></i> Customer Profile
        </h2>

        <a href="{{ route('customers.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow transition">
           <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- Profile Card --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Full Name</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg">
                    {{ $customer->name }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">NIC</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg">
                    {{ $customer->nic }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Mobile</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg">
                    {{ $customer->mobile }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Email</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg">
                    {{ $customer->email ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Birthday</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg">
                    {{ $customer->birthday ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Age</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg">
                    {{ $customer->age ?? 'N/A' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-gray-500 dark:text-gray-400 text-sm">Address</p>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-lg leading-relaxed">
                    {{ $customer->address }}
                </p>
            </div>

        </div>

        {{-- Buttons --}}
        <div class="mt-8 flex gap-3">

            <a href="{{ route('customers.edit', $customer->id) }}"
               class="inline-flex items-center gap-2 px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow transition">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>

            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this customer?')">
                @csrf
                @method('DELETE')
                <button
                    class="inline-flex items-center gap-2 px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </form>

        </div>

    </div>

</div>
@endsection
