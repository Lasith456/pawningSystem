@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-receipt text-indigo-600"></i>
            Service Charges
        </h2>

        <a href="{{ route('service_charges.create') }}"
           class="mt-3 sm:mt-0 inline-flex items-center gap-2 px-4 py-2
                  bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold
                  rounded-lg shadow transition transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Add Service Charge
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-5 p-4 rounded-lg 
                    bg-green-100 border border-green-300 text-green-800
                    dark:bg-green-900/60 dark:border-green-700 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table Container --}}
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden
                border border-gray-200 dark:border-gray-700">

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Name</th>
                        <th class="px-6 py-3 text-left font-semibold">Percentage (%)</th>
                        <th class="px-6 py-3 text-left font-semibold">Grace Days</th>
                        <th class="px-6 py-3 text-left font-semibold">Status</th>
                        <th class="px-6 py-3 text-center font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">

                @foreach ($serviceCharges as $charge)
                    <tr class="hover:bg-blue-50 dark:hover:bg-gray-700 transition">

                        <td class="px-6 py-3 font-medium">
                            {{ $charge->name }}
                        </td>

                        <td class="px-6 py-3">
                            {{ $charge->percentage }}%
                        </td>

                        <td class="px-6 py-3">
                            {{ $charge->grace_days }}
                        </td>

                        <td class="px-6 py-3">
                            @if($charge->active)
                                <span class="px-2 py-1 rounded-md text-xs font-semibold
                                             bg-green-100 text-green-700 border border-green-300
                                             dark:bg-green-800 dark:text-green-200 dark:border-green-600">
                                    Active
                                </span>
                            @else
                                <span class="px-2 py-1 rounded-md text-xs font-semibold
                                             bg-red-100 text-red-700 border border-red-300
                                             dark:bg-red-800 dark:text-red-200 dark:border-red-600">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-3 text-center space-x-2">

                            {{-- Edit --}}
                            <a href="{{ route('service_charges.edit', $charge->id) }}"
                               class="inline-flex items-center gap-1
                                      text-blue-600 hover:text-blue-700
                                      dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium transition">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('service_charges.destroy', $charge->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Are you sure you want to delete this service charge?')"
                                        class="inline-flex items-center gap-1
                                               text-red-600 hover:text-red-700
                                               dark:text-red-400 dark:hover:text-red-300
                                               text-sm font-medium transition">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach

                @if ($serviceCharges->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500 dark:text-gray-400">
                            No service charges found.
                        </td>
                    </tr>
                @endif

                </tbody>
            </table>
        </div>

    </div>

    {{-- Footer --}}
    <p class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6">
        Powered By <span class="font-semibold text-indigo-600">NsoftItSolutions</span>
    </p>

</div>
@endsection
