@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Activity Details')" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ $activity->subject }}</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $activity->customer?->name }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('activities.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Back to activities') }}</a>
                <a href="{{ route('activities.edit', $activity) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ __('Edit Activity') }}</a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 border-t border-gray-100 pt-6 sm:grid-cols-2 dark:border-gray-800">
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->customer?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Contact') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->contact?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Type') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->type ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Date') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->activity_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Subject') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->subject ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Description') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->description ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Staff Name') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $activity->user?->name ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
