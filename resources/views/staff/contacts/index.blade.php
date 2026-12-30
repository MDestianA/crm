@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Contacts')" />

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Contacts') }}</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $contacts->total() }} {{ __('Contacts') }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('karyawan.contacts.index') }}" class="flex gap-2">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('Search contacts by name, email, phone, or customer...') }}"
                        class="w-full min-w-0 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 sm:w-64 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >
                    <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Search') }}</button>
                </form>
                <a href="{{ route('karyawan.contacts.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    {{ __('Create Contact') }}
                </a>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="mx-5 mt-4 rounded-lg bg-success-50 px-4 py-3 text-sm text-success-700 dark:bg-success-500/10 dark:text-success-400">
                {{ session('status') }}
            </div>
        @endif

        <div class="max-w-full overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-white/[0.02]">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Contact Name') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Customer') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Position') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Email') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Phone') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4"><a href="{{ route('contacts.show', $contact) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ $contact->name }}</a>@if ($contact->is_primary)<span class="ms-2 rounded-full bg-success-50 px-2 py-1 text-xs text-success-700 dark:bg-success-500/10 dark:text-success-400">{{ __('Primary') }}</span>@endif</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 dark:text-gray-300">{{ $contact->customer?->name ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $contact->position ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $contact->email ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $contact->phone ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3 text-sm">
                                    <a href="{{ route('karyawan.contacts.show', $contact) }}" class="font-medium text-gray-600 hover:text-brand-600 dark:text-gray-300">{{ __('View') }}</a>
                                    <a href="{{ route('karyawan.contacts.edit', $contact) }}" class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ __('Edit') }}</a>
                                    <form method="POST" action="{{ route('karyawan.contacts.destroy', $contact) }}" onsubmit="return confirm(@js(__('Are you sure you want to delete this contact?')))" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-error-600 hover:text-error-700 dark:text-error-400">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ request('search') ? __('No contacts match your search.') : __('No contacts have been added yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($contacts->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
@endsection
