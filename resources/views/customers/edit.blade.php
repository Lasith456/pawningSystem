@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Page Title --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-user-pen text-blue-600"></i> Edit Customer
        </h2>
    </div>

    @include('layouts.alerts')

    {{-- Form Card --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700">
        <form action="{{ route('customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('customers.form', ['customer' => $customer])
        </form>
    </div>

</div>
@endsection
