<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- Full Name --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Full Name *</label>
        <input type="text" name="name"
               value="{{ old('name', $customer->name ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- NIC --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">NIC *</label>
        <input type="text" name="nic"
               value="{{ old('nic', $customer->nic ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Address --}}
    <div class="md:col-span-2">
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Address *</label>
        <textarea name="address"
                  class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                         text-gray-800 dark:text-white rounded-lg px-3 py-2 h-24 shadow-sm
                         focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>

    {{-- Mobile --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Mobile *</label>
        <input type="text" name="mobile"
               value="{{ old('mobile', $customer->mobile ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Email --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Email (optional)</label>
        <input type="email" name="email"
               value="{{ old('email', $customer->email ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Birthday --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Birthday</label>
        <input type="date" name="birthday" id="birthday"
               value="{{ old('birthday', $customer->birthday ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Age --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Age *</label>
        <input type="number" name="age" id="age"
               value="{{ old('age', $customer->age ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

</div>

{{-- Auto Calculate Age Script --}}
<script>
document.getElementById('birthday')?.addEventListener('change', function () {
    if (this.value) {
        const birthDate = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();

        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        document.getElementById('age').value = age;
        document.getElementById('age').readOnly = true;
    } else {
        document.getElementById('age').readOnly = false;
        document.getElementById('age').value = "";
    }
});
</script>

{{-- Buttons --}}
<div class="mt-6 flex gap-3">
    <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-md transition">
        <i class="fa-solid fa-floppy-disk mr-1"></i> Save Customer
    </button>

    <a href="{{ route('customers.index') }}"
       class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow-md transition">
        Cancel
    </a>
</div>
