@php($editing = isset($note))

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

    {{-- Customer --}}
    <div>
        <label for="customer_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Customer') }} <span class="text-error-500">*</span>
        </label>

        <select id="customer_id" name="customer_id" required
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

            <option value="">{{ __('Select Customer') }}</option>

            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected(old('customer_id', $note->customer_id ?? '') == $customer->id)>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>

        @error('customer_id')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
    {{-- Title --}}
    <div>
        <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Title') }} <span class="text-error-500">*</span>
        </label>

        <input id="title" name="title" type="text" required value="{{ old('title', $note->title ?? '') }}"
            placeholder="{{ __('Enter note title') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

        @error('title')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>
    

    {{-- Content --}}
    <div class="sm:col-span-2">
        <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Content') }}
        </label>

        <textarea id="content" name="content" rows="4" required placeholder="{{ __('Enter note content') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('content', $note->content ?? '') }}</textarea>

        @error('content')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">

    <a href="{{ route('notes.index') }}"
        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
        {{ __('Cancel') }}
    </a>

    <button type="submit"
        class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
        {{ $editing ? __('Save Note') : __('Create Note') }}
    </button>

</div>
