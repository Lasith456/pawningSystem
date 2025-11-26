@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square text-blue-600"></i> Edit Package
        </h2>
    </div>

    @include('layouts.alerts')

    {{-- Form Card --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700">
        <form action="{{ route('packages.update', $package->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('packages.form', ['package' => $package])
        </form>
    </div>

</div>
@endsection
