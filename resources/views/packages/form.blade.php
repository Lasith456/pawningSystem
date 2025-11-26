<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Package Name --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Package Name *</label>
        <input type="text" name="name"
               value="{{ old('name', $package->name ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Package Type --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Package Type *</label>
        <select name="type"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                       text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                       focus:ring-2 focus:ring-blue-600 focus:outline-none">

            <option value="gold" {{ old('type', $package->type ?? '') == 'gold' ? 'selected' : '' }}>Gold Pawning Package</option>
            <option value="vehicle" {{ old('type', $package->type ?? '') == 'vehicle' ? 'selected' : '' }}>Vehicle Pawning Package</option>
            <option value="money" {{ old('type', $package->type ?? '') == 'money' ? 'selected' : '' }}>Money Loan Package</option>
            <option value="both" {{ old('type', $package->type ?? '') == 'both' ? 'selected' : '' }}>Gold + Vehicle Pawning Package</option>

        </select>
    </div>

    {{-- Interest Percentage --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Interest Percentage (%) *</label>
        <input type="number" step="0.01" name="percentage"
               value="{{ old('percentage', $package->percentage ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Months --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Months *</label>
        <input type="number" name="months"
               value="{{ old('months', $package->months ?? '') }}"
               class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                      text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                      focus:ring-2 focus:ring-blue-600 focus:outline-none">
    </div>

    {{-- Status --}}
    <div>
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Status *</label>
        <select name="status"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                       text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm
                       focus:ring-2 focus:ring-blue-600 focus:outline-none">

            <option value="1" {{ old('status', $package->status ?? '') == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $package->status ?? '') == 0 ? 'selected' : '' }}>Inactive</option>

        </select>
    </div>

    {{-- Description --}}
    <div class="md:col-span-2">
        <label class="block text-gray-700 dark:text-gray-300 mb-1 font-medium">Description</label>
        <textarea name="description"
                  class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
                         text-gray-800 dark:text-white rounded-lg px-3 py-2 shadow-sm h-28
                         focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('description', $package->description ?? '') }}</textarea>
    </div>

</div>

{{-- Buttons --}}
<div class="mt-6 flex gap-3">
    <button type="submit"
        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-md transition">
        <i class="fa-solid fa-floppy-disk mr-1"></i> Save Package
    </button>

    <a href="{{ route('packages.index') }}"
       class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg shadow-md transition">
        Cancel
    </a>
</div>
