@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">

    @include('layouts.alerts')

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-box-archive text-blue-600"></i> Packages
        </h2>

        <a href="{{ route('packages.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700
                  text-white rounded-lg shadow transition transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Add Package
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow-lg rounded-2xl
                border border-gray-200 dark:border-gray-700">

        <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-100 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Interest (%)</th>
                    <th class="px-6 py-3">Months</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center w-60">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                @foreach ($packages as $package)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                    {{-- Name --}}
                    <td class="px-6 py-3 font-medium">{{ $package->name }}</td>

                    {{-- Percentage --}}
                    <td class="px-6 py-3">{{ $package->percentage }}%</td>

                    {{-- Months --}}
                    <td class="px-6 py-3">{{ $package->months }} months</td>

                    {{-- Status --}}
                    <td class="px-6 py-3">
                        @if($package->status)
                            <span class="px-2 py-1 rounded-md text-xs font-semibold bg-green-200 text-green-800">
                                Active
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-md text-xs font-semibold bg-red-200 text-red-800">
                                Inactive
                            </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-3 text-center flex justify-center gap-2 flex-wrap">

                        {{-- Edit --}}
                        <a href="{{ route('packages.edit', $package->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-100 hover:bg-yellow-200
                                  text-yellow-700 rounded-md text-xs font-medium transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>

                        {{-- Delete --}}
                        <form method="POST" action="{{ route('packages.destroy', $package->id) }}"
                              onsubmit="return confirm('Delete package?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-100 hover:bg-red-200
                                       text-red-700 rounded-md text-xs font-medium transition">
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
        {!! $packages->links('pagination::bootstrap-5') !!}
    </div>

</div>
@endsection
