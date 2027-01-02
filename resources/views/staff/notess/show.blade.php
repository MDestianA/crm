@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Note Details')" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ $note->title }}</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $note->customer?->name }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('karyawan.notes.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Back to notes') }}</a>
                <a href="{{ route('karyawan.notes.edit', $note) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ __('Edit Note') }}</a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 border-t border-gray-100 pt-6 sm:grid-cols-2 dark:border-gray-800">
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $note->customer?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('User') }}</dt>
                <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $note->user?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Content') }}</dt>
                <dd class="mt-1 whitespace-pre-line text-sm font-medium text-gray-800 dark:text-white/90">{{ $note->content ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
