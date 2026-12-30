@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('User Details')" />
    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $user->name }}</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">{{ __('Role') }}: {{ $user->role }}</p>
            </div>
            <a href="{{ route('users.edit', $user) }}" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white">{{ __('Edit User') }}</a>
        </div>
        <a href="{{ route('users.index') }}" class="mt-6 inline-block text-sm font-medium text-brand-600">{{ __('Back to users') }}</a>
    </div>
@endsection
