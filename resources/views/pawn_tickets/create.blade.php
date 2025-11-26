@extends('layouts.app')

@section('content')
<div x-data="pawnTicketForm()" x-init="init()" class="max-w-6xl mx-auto px-6 py-8 space-y-8">

    {{-- PAGE TITLE --}}
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-file-invoice text-blue-600"></i> Create Pawn Ticket
        </h2>
    </div>

    @include('layouts.alerts')

    {{-- CUSTOMER SEARCH --}}
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3 flex items-center gap-2">
            <i class="fa-solid fa-user-search text-indigo-500"></i> Select Customer
        </h3>

        <input type="text"
               x-model="search"
               @keyup="searchCustomer"
               placeholder="Search by NIC or Name..."
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-900 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">

        {{-- DROPDOWN SUGGESTIONS --}}
        <div x-show="suggestions.length > 0"
             class="mt-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                    rounded-lg shadow-lg max-h-48 overflow-y-auto">

            <template x-for="item in suggestions" :key="item.id">
                <div @click="selectCustomer(item)"
                     class="px-3 py-2 cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    <span class="font-semibold text-gray-800 dark:text-gray-100" x-text="item.name"></span>
                    <span class="text-gray-500 dark:text-gray-300"> — </span>
                    <span class="text-gray-600 dark:text-gray-300" x-text="item.nic"></span>
                </div>
            </template>
        </div>

        <button @click="showCustomerModal = true"
                type="button"
                class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow transition">
            <i class="fa-solid fa-user-plus"></i> Add New Customer
        </button>
    </div>


    {{-- MAIN FORM --}}
    <form action="{{ route('pawn_tickets.store') }}" method="POST" class="space-y-8">
        @csrf

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg shadow-sm">
                <strong class="font-bold">Please fix the following errors:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <input type="hidden" name="customer_id" x-model="customer_id">


        {{-- PACKAGE SELECTION --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-box-open text-indigo-500"></i> Package & Service Charge
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- SELECT PACKAGE --}}
                <div>
                    <label class="font-semibold text-gray-700 dark:text-gray-300">Select Package *</label>
                    <select name="package_id" x-model="package_id" @change="updateDueDate"
                            class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                   rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">

                        <option value="">-- Select --</option>

                        @foreach($packages as $p)
                        <option value="{{ $p->id }}"
                                data-months="{{ $p->months }}"
                                data-percentage="{{ $p->percentage }}">
                            {{ $p->name }} ({{ $p->percentage }}% / {{ $p->months }} months)
                        </option>
                        @endforeach
                    </select>

                    <button type="button" @click="showPackageModal = true"
                            class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition text-sm">
                        <i class="fa-solid fa-plus"></i> Add Package
                    </button>
                </div>

                {{-- SERVICE CHARGE --}}
                <div>
                    <label class="font-semibold text-gray-700 dark:text-gray-300">Service Charge (optional)</label>
                    <select name="service_charge_id"
                            class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                   rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">

                        <option value="">-- None --</option>
                        @foreach($serviceCharges as $sc)
                        <option value="{{ $sc->id }}">{{ $sc->name }} ({{ $sc->percentage }}%)</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>


        {{-- GOLD SECTION --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-ring text-yellow-500"></i> Gold Details
            </h3>

            <div class="space-y-4">

                {{-- GOLD NAME --}}
                <div>
                    <label class="font-semibold text-gray-700 dark:text-gray-300">Gold Item Name *</label>
                    <input type="text" name="gold_name"
                           class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                  rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>

                {{-- GOLD FIELDS --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- Karat --}}
                    <div>
                        <label class="font-semibold text-gray-700 dark:text-gray-300">Karat *</label>
                        <select name="gold_karat_id" x-model="karat_id" @change="calculateGold"
                                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                       rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">

                            <option value="">-- Select --</option>

                            @foreach($karats as $k)
                            <option value="{{ $k->id }}" data-price="{{ $k->price_per_gram }}">
                                {{ $k->name }} - Rs. {{ $k->price_per_gram }}/g
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Weight --}}
                    <div>
                        <label class="font-semibold text-gray-700 dark:text-gray-300">Weight (grams)</label>
                        <input type="number" step="0.01" name="weight_grams" x-model="weight_grams" @input="calculateGold"
                               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                      rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    </div>

                    {{-- Damage --}}
                    <div>
                        <label class="font-semibold text-gray-700 dark:text-gray-300">Damage Amount (Rs)</label>
                        <input type="number" step="0.01" name="damage_amount" x-model="damage" @input="calculateGold"
                               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                      rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    </div>

                </div>

                {{-- CALCULATED VALUES --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <label class="font-semibold">Market Value</label>
                        <div class="bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-3 py-2 mt-1">
                            Rs <span x-text="market_value.toFixed(2)"></span>
                        </div>
                    </div>

                    <div>
                        <label class="font-semibold">Net Value</label>
                        <div class="bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-3 py-2 mt-1">
                            Rs <span x-text="net_value.toFixed(2)"></span>
                        </div>
                    </div>

                    <div>
                        <label class="font-semibold">Loan Amount *</label>
                        <input type="number" step="0.01" name="loan_amount"
                               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                      rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    </div>

                </div>

            </div>
        </div>


        {{-- DATE SECTION --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-pink-500"></i> Dates
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="font-semibold text-gray-700 dark:text-gray-300">Start Date</label>
                    <input type="date" name="start_date" x-model="start_date" @change="updateDueDate"
                           class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                                  rounded-lg px-3 py-2 mt-1 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>

                <div>
                    <label class="font-semibold text-gray-700 dark:text-gray-300">Due Date</label>
                    <div class="bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-3 py-2 mt-1">
                        <span x-text="due_date"></span>
                    </div>
                    <input type="hidden" name="due_date" x-model="due_date">
                </div>

            </div>
        </div>


        {{-- SUBMIT BUTTON --}}
        <button class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700
                       text-white rounded-lg shadow-lg transition">
            <i class="fa-solid fa-check-circle"></i> Create Pawn Ticket
        </button>

    </form>

    {{-- MODALS --}}
    @include('pawn_tickets.modals.add-customer')
    @include('pawn_tickets.modals.add-package')

</div>


{{-- ALPINE.JS LOGIC --}}
<script>
function pawnTicketForm() {
    return {

        search: '',
        suggestions: [],
        customer_id: '',
        showCustomerModal: false,
        showPackageModal: false,

        package_id: '',
        karat_id: '',
        weight_grams: 0,
        damage: 0,
        market_value: 0,
        net_value: 0,

        start_date: '{{ now()->toDateString() }}',
        due_date: '',

        init() {},

        searchCustomer() {
            if (this.search.length < 1) {
                this.suggestions = [];
                return;
            }

            fetch("{{ route('customers.search') }}?term=" + encodeURIComponent(this.search))
                .then(res => res.json())
                .then(data => this.suggestions = data)
                .catch(() => this.suggestions = []);
        },

        selectCustomer(item) {
            this.customer_id = item.id;
            this.search = `${item.name} (${item.nic})`;
            this.suggestions = [];
        },

        calculateGold() {
            if (!this.karat_id) return;

            let select = document.querySelector('select[name="gold_karat_id"]');
            let option = select.querySelector(`option[value="${this.karat_id}"]`);

            if (!option) {
                this.market_value = 0;
                this.net_value = 0;
                return;
            }

            let price = parseFloat(option.dataset.price || 0);
            let w = parseFloat(this.weight_grams || 0);
            let d = parseFloat(this.damage || 0);

            this.market_value = w * price;
            this.net_value = this.market_value - d;

            if (this.net_value < 0) this.net_value = 0;
        },

        updateDueDate() {
            let option = document.querySelector(`option[value="${this.package_id}"]`);
            if (!option) return;

            let months = parseInt(option.dataset.months);
            let date = new Date(this.start_date);

            date.setMonth(date.getMonth() + months);

            this.due_date = date.toISOString().split('T')[0];
        }
    }
}
</script>

@endsection
