@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square text-blue-600"></i> Edit Gold Carats
        </h2>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg shadow-sm">
            <ul class="list-disc ml-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700">

        <form action="{{ route('karats.update', $karat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Carat Name --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Carat Name *</label>
                    <input type="text" name="name"
                           value="{{ old('name', $karat->name) }}"
                           class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                  text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                                  focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>

                {{-- Price Per Gram --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Price per Gram (Rs) *</label>
                    <input type="number" step="0.01" name="price_per_gram"
                           value="{{ old('price_per_gram', $karat->price_per_gram) }}"
                           class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                  text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                                  focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Status *</label>
                    <select name="active"
                            class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                   text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                                   focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <option value="1" {{ old('active', $karat->active) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('active', $karat->active) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            {{-- Buttons --}}
            <div class="mt-6">
                <button type="submit"
                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-md transition">
                    <i class="fa-solid fa-circle-check mr-1"></i> Update Carat
                </button>

                <a href="{{ route('karats.index') }}"
                   class="ml-2 px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow-md transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>
@endsection
