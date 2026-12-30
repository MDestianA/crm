@php($editing = isset($customer))

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    @if ($editing)
        <div>
            <label for="customer_code" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Code') }}</label>
            <input id="customer_code" type="text" value="{{ $customer->customer_code }}" readonly class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-600 shadow-theme-xs dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
        </div>
    @else
        <div>
            <span class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Code') }}</span>
            <p class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                {{ __('Customer code is generated automatically when saved.') }}
            </p>
        </div>
    @endif

    <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Name') }} <span class="text-error-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $customer->name ?? '') }}" required class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('name')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Email') }}</label>
        <input id="email" name="email" type="email" value="{{ old('email', $customer->email ?? '') }}" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('email')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Phone') }}</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone', $customer->phone ?? '') }}" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('phone')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="type" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Type') }} <span class="text-error-500">*</span></label>
        <select id="type" name="type" required class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="Company" @selected(old('type', $customer->type ?? '') === 'Company')>{{ __('Company') }}</option>
            <option value="Individual" @selected(old('type', $customer->type ?? '') === 'Individual')>{{ __('Individual') }}</option>
        </select>
        @error('type')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Status') }} <span class="text-error-500">*</span></label>
        <select id="status" name="status" required class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="Prospect" @selected(old('status', $customer->status ?? 'Prospect') === 'Prospect')>{{ __('Prospect') }}</option>
            <option value="Active" @selected(old('status', $customer->status ?? '') === 'Active')>{{ __('Active') }}</option>
            <option value="Inactive" @selected(old('status', $customer->status ?? '') === 'Inactive')>{{ __('Inactive') }}</option>
        </select>
        @error('status')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer Address') }}</label>
        <textarea id="address" name="address" rows="4" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('address', $customer->address ?? '') }}</textarea>
        @error('address')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
    <a href="{{ route('karyawan.customers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Cancel') }}</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ $editing ? __('Save Customer') : __('Create Customer') }}</button>
</div>
