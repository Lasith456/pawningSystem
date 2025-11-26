@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-coins text-blue-600"></i> Gold Carat Settings
        </h2>

        <a href="{{ route('karats.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition transform hover:-translate-y-0.5">
           <i class="fa-solid fa-plus"></i> Add Gold Carat
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-lg shadow-sm">
            <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700">
        <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-100 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Carat</th>
                    <th class="px-6 py-3">Price per Gram (Rs)</th>
                    <th class="px-6 py-3">Active</th>
                    <th class="px-6 py-3 text-center w-60">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($karats as $karat)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                    <td class="px-6 py-3 font-medium">{{ $karat->name }}</td>
                    <td class="px-6 py-3">Rs {{ number_format($karat->price_per_gram, 2) }}</td>

                    <td class="px-6 py-3">
                        @if($karat->active)
                            <span class="px-2 py-1 bg-green-200 text-green-800 rounded-md text-xs font-semibold">Active</span>
                        @else
                            <span class="px-2 py-1 bg-red-200 text-red-800 rounded-md text-xs font-semibold">Inactive</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-3 text-center flex justify-center gap-2 flex-wrap">

                        {{-- Edit --}}
                        <a href="{{ route('karats.edit', $karat->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded-md text-xs font-medium transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('karats.destroy', $karat->id) }}" method="POST"
                              onsubmit="return confirm('Delete this carat?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded-md text-xs font-medium transition">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
