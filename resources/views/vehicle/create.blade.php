@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-car-side text-blue-600"></i> Add New Vehicle
        </h2>

        <a href="{{ route('vehicles.index') }}"
           class="mt-3 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-gray-700 hover:bg-gray-800 
                  text-white text-sm font-semibold rounded-lg shadow transition transform hover:-translate-y-0.5">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-5 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-200 dark:border-gray-700">

        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Vehicle Type --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Vehicle Type *</label>
                    <input type="text" name="type"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Make --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Make *</label>
                    <input type="text" name="make"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Model --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Model *</label>
                    <input type="text" name="model"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Year --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Year *</label>
                    <input type="number" name="year"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Plate --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Number Plate *</label>
                    <input type="text" name="number_plate"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Chassis --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Chassis No</label>
                    <input type="text" name="chassis_no"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Engine --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Engine No</label>
                    <input type="text" name="engine_no"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Fuel Type --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Fuel Type</label>
                    <input type="text" name="fuel_type"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Transmission --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Transmission</label>
                    <input type="text" name="transmission"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Mileage --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Mileage</label>
                    <input type="number" name="mileage"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Color --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Color</label>
                    <input type="text" name="color"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Market Value --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Market Value *</label>
                    <input type="number" name="market_value"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Forced Sale Value --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Forced Sale Value *</label>
                    <input type="number" name="forced_sale_value"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Net Value --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Net Value *</label>
                    <input type="number" name="net_value"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600" required>
                </div>

                {{-- Storage --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Storage Location</label>
                    <input type="text" name="storage_location"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Slot --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Slot No</label>
                    <input type="text" name="slot_no"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

                {{-- Key --}}
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1 font-semibold">Key No</label>
                    <input type="text" name="key_no"
                           class="w-full px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700
                                  text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600">
                </div>

            </div>

            {{-- Submit --}}
            <div class="mt-6 flex gap-3">
                <button class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 
                               text-white font-semibold text-sm rounded-lg shadow transition">
                    <i class="fa-solid fa-check"></i> Save Vehicle
                </button>

                <a href="{{ route('vehicles.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-600 hover:bg-gray-700 
                          text-white font-semibold text-sm rounded-lg shadow transition">
                    <i class="fa-solid fa-times"></i> Cancel
                </a>
            </div>

        </form>
    </div>

    {{-- Footer --}}
    <p class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6">
        Powered By <span class="font-semibold text-blue-600">NsoftItSolutions</span>
    </p>

</div>
@endsection
