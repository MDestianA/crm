@php($editing = isset($contact))
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="customer_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer') }} *</label>
        <select id="customer_id" name="customer_id" required class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="">{{ __('Select customer') }}</option>
            @foreach ($customers as $customerOption)
                <option value="{{ $customerOption->id }}" @selected((string) old('customer_id', $contact->customer_id ?? '') === (string) $customerOption->id)>{{ $customerOption->name }} ({{ $customerOption->customer_code }})</option>
            @endforeach
        </select>
        @error('customer_id')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Contact Name') }} *</label>
        <input id="name" name="name" value="{{ old('name', $contact->name ?? '') }}" required class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('name')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="position" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Position') }}</label>
        <input id="position" name="position" value="{{ old('position', $contact->position ?? '') }}" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('position')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Email') }}</label>
        <input id="email" name="email" type="email" value="{{ old('email', $contact->email ?? '') }}" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('email')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Phone') }}</label>
        <input id="phone" name="phone" value="{{ old('phone', $contact->phone ?? '') }}" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
        @error('phone')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 sm:col-span-2">
        <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary', $contact->is_primary ?? false)) class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
        {{ __('Primary contact') }}
    </label>
</div>
<div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
    <a href="{{ route('contacts.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">{{ __('Cancel') }}</a>
    <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white">{{ $editing ? __('Save Contact') : __('Create Contact') }}</button>
</div>
