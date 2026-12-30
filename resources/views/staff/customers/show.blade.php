@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Customer Details')" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $customer->customer_code }}</p>
                <h3 class="mt-1 text-xl font-semibold text-gray-800 dark:text-white/90">{{ $customer->name }}</h3>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('karyawan.customers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Back to customers') }}</a>
                <a href="{{ route('karyawan.customers.edit', $customer) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ __('Edit Customer') }}</a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 border-t border-gray-100 pt-6 sm:grid-cols-2 dark:border-gray-800">
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer Type') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ __($customer->type) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer Status') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ __($customer->status) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer Email') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->email ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer Phone') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->phone ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer Address') }}</dt>
                <dd class="mt-1 whitespace-pre-line text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->address ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Created At') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</dd>
            </div>
        </dl>
    </div>
@endsection
