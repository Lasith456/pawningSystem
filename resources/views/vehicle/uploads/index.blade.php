@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-100 mb-4">
    Uploads for Vehicle {{ $vehicle->number_plate }}
</h2>

{{-- SUCCESS --}}
@if(session('success'))
<div class="mb-4 p-3 bg-green-700 text-white rounded">
    {{ session('success') }}
</div>
@endif


{{-- PHOTO UPLOAD --}}
<div class="bg-gray-900 p-6 rounded mb-8">
    <h3 class="text-xl font-semibold text-gray-200 mb-4">Upload Photos</h3>

    <form action="{{ route('vehicle.photos.upload', $vehicle->id) }}" 
          method="POST" enctype="multipart/form-data" class="space-y-3">
        @csrf

        <label class="block text-gray-300">Photo *</label>
        <input type="file" name="photo" class="p-2 w-full bg-gray-800 border border-gray-700 rounded">

        <label class="block text-gray-300">Angle *</label>
        <select name="angle" class="p-2 w-full bg-gray-800 border border-gray-700 rounded">
            <option value="Front">Front</option>
            <option value="Back">Back</option>
            <option value="Left Side">Left Side</option>
            <option value="Right Side">Right Side</option>
            <option value="Interior">Interior</option>
            <option value="Engine Bay">Engine Bay</option>
        </select>

        <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded text-white">
            Upload Photo
        </button>
    </form>

    {{-- PHOTO GALLERY --}}
    <h4 class="text-lg font-semibold text-gray-200 mt-6 mb-2">Photos</h4>

    <div class="grid grid-cols-4 gap-4">
        @foreach($photos as $p)
        <div class="bg-gray-800 p-2 rounded shadow">
            <img src="{{ asset('storage/' . $p->file_path) }}" class="rounded mb-2">

            <div class="text-sm text-gray-300">{{ $p->angle }}</div>

            <form action="{{ route('vehicle.photos.delete', $p->id) }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 px-2 py-1 rounded text-white text-xs">Delete</button>
            </form>
        </div>
        @endforeach
    </div>
</div>


{{-- DOCUMENT UPLOAD --}}
<div class="bg-gray-900 p-6 rounded">
    <h3 class="text-xl font-semibold text-gray-200 mb-4">Upload Documents</h3>

    <form action="{{ route('vehicle.documents.upload', $vehicle->id) }}"
          method="POST" enctype="multipart/form-data" class="space-y-3">
        @csrf

        <label class="block text-gray-300">Document (PDF/JPG/PNG) *</label>
        <input type="file" name="document" class="p-2 w-full bg-gray-800 border border-gray-700 rounded">

        <label class="block text-gray-300">Document Type *</label>
        <select name="type" class="p-2 w-full bg-gray-800 border border-gray-700 rounded">
            <option value="CR Book">CR Book</option>
            <option value="Revenue Licence">Revenue Licence</option>
            <option value="Insurance">Insurance</option>
            <option value="Emission Test">Emission Test</option>
            <option value="Other">Other</option>
        </select>

        <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded text-white">
            Upload Document
        </button>
    </form>


    {{-- DOCUMENT LIST --}}
    <h4 class="text-lg font-semibold text-gray-200 mt-6 mb-3">Documents</h4>

    <table class="w-full text-left text-gray-300">
        <thead>
            <tr class="border-b border-gray-700">
                <th class="py-2">Type</th>
                <th>File</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
        @foreach ($documents as $d)
            <tr class="border-b border-gray-800">
                <td class="py-2">{{ $d->type }}</td>
                <td>
                    <a href="{{ asset('storage/' . $d->file_path) }}" 
                       target="_blank" class="text-indigo-400 hover:underline">
                        View Document
                    </a>
                </td>
                <td class="text-right">
                    <form action="{{ route('vehicle.documents.delete', $d->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 px-2 py-1 rounded text-white text-xs">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@endsection
