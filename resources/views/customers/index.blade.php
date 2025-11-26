@extends('layouts.app')

@section('content')

@include('layouts.alerts')

<div class="max-w-6xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-users text-blue-600"></i> Customers
        </h2>

        <a href="{{ route('customers.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow transition transform hover:-translate-y-0.5">
           <i class="fa fa-plus"></i> Add Customer
        </a>
    </div>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('customers.index') }}" class="mb-6">
        <div class="flex gap-3">
            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by name, NIC, mobile"
                   class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">

            <button class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700">
        <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-100 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">NIC</th>
                    <th class="px-6 py-3">Mobile</th>
                    <th class="px-6 py-3 text-center w-60">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($customers as $customer)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="px-6 py-3 font-medium text-gray-800 dark:text-gray-100">{{ ++$i }}</td>
                    <td class="px-6 py-3">{{ $customer->name }}</td>
                    <td class="px-6 py-3">{{ $customer->nic }}</td>
                    <td class="px-6 py-3">{{ $customer->mobile }}</td>

                    <td class="px-6 py-3 text-center flex justify-center gap-2 flex-wrap">

                        {{-- View --}}
                        <a href="{{ route('customers.show', $customer->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-md font-medium text-xs transition">
                            <i class="fa-solid fa-eye"></i> View
                        </a>

                        {{-- Edit --}}
                        <a href="{{ route('customers.edit', $customer->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded-md font-medium text-xs transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this customer?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded-md font-medium text-xs transition">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {!! $customers->links('pagination::bootstrap-5') !!}
    </div>

    {{-- Footer --}}
    <p class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6">
        Powered By <span class="font-semibold text-blue-600">NsoftItSolutions</span>
    </p>

</div>

@endsection
