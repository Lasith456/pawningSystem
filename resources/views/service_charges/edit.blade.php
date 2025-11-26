@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-6">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square text-blue-600"></i>
            Edit Service Charge
        </h2>

        <a href="{{ route('service_charges.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2
                  bg-gray-200 hover:bg-gray-300 text-gray-700
                  dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-200
                  text-sm font-semibold rounded-lg shadow transition">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 p-4 
                    bg-red-100 border border-red-300 text-red-800
                    dark:bg-red-900/60 dark:border-red-700 dark:text-red-200
                    rounded-lg shadow-sm">
            <h4 class="font-semibold mb-2">Please fix the following:</h4>
            <ul class="list-disc pl-6 space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 
                rounded-xl shadow-lg p-6">

        <form method="POST" action="{{ route('service_charges.update', $serviceCharge->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Name --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">
                        Service Charge Name *
                    </label>
                    <input type="text" name="name"
                        value="{{ old('name', $serviceCharge->name) }}"
                        class="w-full px-4 py-2 bg-white dark:bg-gray-700
                               border border-gray-300 dark:border-gray-600
                               rounded-lg text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                {{-- Percentage --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">
                        Percentage (%) *
                    </label>
                    <input type="number" step="0.01" name="percentage"
                        value="{{ old('percentage', $serviceCharge->percentage) }}"
                        class="w-full px-4 py-2 bg-white dark:bg-gray-700
                               border border-gray-300 dark:border-gray-600
                               rounded-lg text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                {{-- Grace Days --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">
                        Grace Days *
                    </label>
                    <input type="number" name="grace_days"
                        value="{{ old('grace_days', $serviceCharge->grace_days) }}"
                        class="w-full px-4 py-2 bg-white dark:bg-gray-700
                               border border-gray-300 dark:border-gray-600
                               rounded-lg text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">
                        Status
                    </label>
                    <select name="active"
                        class="w-full px-4 py-2 bg-white dark:bg-gray-700
                               border border-gray-300 dark:border-gray-600
                               rounded-lg text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="1" {{ $serviceCharge->active == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $serviceCharge->active == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            {{-- Submit --}}
            <div class="mt-8 flex justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2
                               bg-blue-600 hover:bg-blue-700
                               dark:bg-blue-700 dark:hover:bg-blue-800
                               text-white font-semibold rounded-lg shadow transition">
                    <i class="fa-solid fa-check-circle"></i> Update
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
