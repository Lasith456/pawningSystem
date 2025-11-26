<div x-show="showCustomerModal"
     x-transition.opacity
     class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 px-4">

    <div x-transition.scale
         class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-xl border border-gray-200 dark:border-gray-700 p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                <i class="fa-solid fa-user-plus text-blue-500"></i> Add New Customer
            </h2>

            <button @click="showCustomerModal = false"
                    class="text-gray-500 hover:text-gray-300 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            <div class="max-h-[65vh] overflow-y-auto pr-1">
                @include('customers.form')
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 mt-6">
                <button type="button"
                        @click="showCustomerModal = false"
                        class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow transition">
                    Cancel
                </button>

                <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                    Save Customer
                </button>
            </div>
        </form>

    </div>
</div>
