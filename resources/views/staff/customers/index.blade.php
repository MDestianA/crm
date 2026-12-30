@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Customers')" />

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Customers') }}</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $customers->total() }} {{ __('Customers') }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('karyawan.customers.index') }}" class="flex gap-2">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('Search customers by code or name...') }}"
                        class="w-full min-w-0 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 sm:w-64 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >
                    <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Search') }}</button>
                </form>
                <a href="{{ route('karyawan.customers.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    {{ __('Add Customer') }}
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
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Customer Code') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Customer Name') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Customer Type') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Customer Status') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($customers as $customer)
                        @php
                            $statusClasses = match ($customer->status) {
                                'Active' => 'bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400',
                                'Inactive' => 'bg-error-50 text-error-700 dark:bg-error-500/10 dark:text-error-400',
                                default => 'bg-warning-50 text-warning-700 dark:bg-warning-500/10 dark:text-warning-400',
                            };
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->customer_code }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('karyawan.customers.show', $customer) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ $customer->name }}</a>
                                @if ($customer->email)
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $customer->email }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ __($customer->type) }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses }}">{{ __($customer->status) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3 text-sm">
                                    <a href="{{ route('karyawan.customers.show', $customer) }}" class="font-medium text-gray-600 hover:text-brand-600 dark:text-gray-300">{{ __('View') }}</a>
                                    <a href="{{ route('karyawan.customers.edit', $customer) }}" class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ __('Edit') }}</a>
                                    <form method="POST" action="{{ route('karyawan.customers.destroy', $customer) }}" onsubmit="return confirm(@js(__('Are you sure you want to delete this customer?')))" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-error-600 hover:text-error-700 dark:text-error-400">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ request('search') ? __('No customers match your search.') : __('No customers have been added yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
