
@php($editing = isset($activity))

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
                <option value="{{ $customer->id }}"
                    @selected(old('customer_id', $activity->customer_id ?? '') == $customer->id)>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>

        @error('customer_id')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Contact --}}
    <div>
        <label for="contact_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Contact') }}
        </label>

        <select id="contact_id" name="contact_id"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

            <option value="">{{ __('No Contact') }}</option>

            @foreach ($contacts as $contact)
                <option value="{{ $contact->id }}"
                    @selected(old('contact_id', $activity->contact_id ?? '') == $contact->id)>
                    {{ $contact->name }}
                </option>
            @endforeach
        </select>

        @error('contact_id')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Activity Type --}}
    <div>
        <label for="type" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Activity Type') }} <span class="text-error-500">*</span>
        </label>

        <select id="type" name="type" required
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

            <option value="">{{ __('Select Type') }}</option>
            <option value="Call" @selected(old('type', $activity->type ?? '') === 'Call')>{{ __('Call') }}</option>
            <option value="Meeting" @selected(old('type', $activity->type ?? '') === 'Meeting')>{{ __('Meeting') }}</option>
            <option value="Email" @selected(old('type', $activity->type ?? '') === 'Email')>{{ __('Email') }}</option>
        </select>

        @error('type')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Activity Date --}}
    <div>
        <label for="activity_at" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Activity Date') }} <span class="text-error-500">*</span>
        </label>

        <input id="activity_at" name="activity_at" type="datetime-local" required
            value="{{ old('activity_at', isset($activity) && $activity->activity_at ? $activity->activity_at->format('Y-m-d\TH:i') : '') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

        @error('activity_at')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Subject --}}
    <div class="sm:col-span-2">
        <label for="subject" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Subject') }} <span class="text-error-500">*</span>
        </label>

        <input id="subject" name="subject" type="text" required
            value="{{ old('subject', $activity->subject ?? '') }}"
            placeholder="{{ __('Enter activity subject') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

        @error('subject')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('Description') }}
        </label>

        <textarea id="description" name="description" rows="4"
            placeholder="{{ __('Enter activity description') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('description', $activity->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">

    <a href="{{ route('activities.index') }}"
        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
        {{ __('Cancel') }}
    </a>

    <button type="submit"
        class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
        {{ $editing ? __('Save Activity') : __('Create Activity') }}
    </button>

</div>
