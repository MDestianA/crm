@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Task Details')" />
    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div><p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Task') }} #{{ $task->id }}</p><h3 class="mt-1 text-xl font-semibold text-gray-800 dark:text-white/90">{{ $task->title }}</h3></div>
            <div class="flex gap-3"><a href="{{ route('karyawan.tasks.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Back to tasks') }}</a><a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ __('Edit Task') }}</a></div>
        </div>
        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 border-t border-gray-100 pt-6 sm:grid-cols-2 dark:border-gray-800">
            <div><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Customer') }}</dt><dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $task->customer?->name ?? '—' }}</dd></div>
            <div><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Assignee') }}</dt><dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $task->assignee?->name ?? '—' }}</dd></div>
            <div><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Priority') }}</dt><dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ __($task->priority) }}</dd></div>
            <div><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Status') }}</dt><dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ __($task->status) }}</dd></div>
            <div><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Due Date') }}</dt><dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $task->due_date?->locale('id')->translatedFormat('d F Y, H:i') ?? '—' }}</dd></div>
            <div><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Created By') }}</dt><dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $task->creator?->name ?? '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-sm text-gray-500 dark:text-gray-400">{{ __('Description') }}</dt><dd class="mt-1 whitespace-pre-line text-sm font-medium text-gray-800 dark:text-white/90">{{ $task->description ?: '—' }}</dd></div>
        </dl>
    </div>
@endsection
