@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-200 flex items-center gap-2">
            <i class="fa-solid fa-car-side text-blue-500"></i>
            Vehicle Details
        </h2>

        <a href="{{ route('vehicles.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-lg text-sm shadow transition">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- Vehicle Info Card --}}
    <div class="bg-gray-800 border border-gray-700 shadow-xl rounded-xl p-6">

        <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
            <i class="fa-solid fa-id-card-clip text-indigo-400"></i>
            {{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->year }})
        </h3>

        <div class="overflow-hidden rounded-lg border border-gray-700">
            <table class="w-full text-left text-gray-300">
                <tbody class="divide-y divide-gray-700">

                    @foreach([
                        'Type' => $vehicle->type,
                        'Number Plate' => $vehicle->number_plate,
                        'Chassis No' => $vehicle->chassis_no,
                        'Engine No' => $vehicle->engine_no,
                        'Fuel Type' => $vehicle->fuel_type,
                        'Transmission' => $vehicle->transmission,
                        'Mileage' => $vehicle->mileage,
                        'Color' => $vehicle->color,
                        'Market Value' => 'Rs. ' . number_format($vehicle->market_value,2),
                        'Forced Sale Value' => 'Rs. ' . number_format($vehicle->forced_sale_value,2),
                        'Net Value' => 'Rs. ' . number_format($vehicle->net_value,2),
                        'Storage Location' => $vehicle->storage_location,
                        'Slot No' => $vehicle->slot_no,
                        'Key No' => $vehicle->key_no,
                    ] as $label => $value)

                    <tr class="hover:bg-gray-700/40 transition">
                        <th class="px-4 py-3 font-semibold text-gray-200 w-1/3">{{ $label }}</th>
                        <td class="px-4 py-3">{{ $value }}</td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 mt-6">
            <a href="{{ route('vehicles.edit', $vehicle->id) }}"
               class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-black font-semibold rounded-lg shadow transition">
                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
            </a>

            <a href="{{ route('vehicles.index') }}"
               class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-lg shadow transition">
                <i class="fa-solid fa-list mr-1"></i> Back to List
            </a>
        </div>

    </div>
</div>
@endsection
