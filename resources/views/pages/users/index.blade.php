@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Users')" />

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Users') }}</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $users->total() }} {{ __('Users') }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('users.index') }}" class="flex gap-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('Search users...') }}" class="w-full min-w-0 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 sm:w-64 dark:border-gray-700 dark:text-white/90">
                    <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">{{ __('Search') }}</button>
                </form>
                <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white">{{ __('Add User') }}</a>
            </div>
        </div>
        @if (session('status'))
            <div role="status" class="mx-5 mt-4 rounded-lg bg-success-50 px-4 py-3 text-sm text-success-700">{{ session('status') }}</div>
        @endif
        <div class="max-w-full overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-white/[0.02]"><tr>
                    <th class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Name') }}</th>
                    <th class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Email') }}</th>
                    <th class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Role') }}</th>
                    <th class="px-5 py-3 text-start text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Actions') }}</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-5 py-4 text-sm font-medium text-gray-800 dark:text-white/90"><a href="{{ route('users.show', $user) }}" class="text-brand-600">{{ $user->name }}</a></td>
                            <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $user->role }}</td>
                            <td class="px-5 py-4"><div class="flex items-center gap-3 text-sm">
                                <a href="{{ route('users.edit', $user) }}" class="font-medium text-brand-600">{{ __('Edit') }}</a>
                                @if ($user->isNot(auth()->user()))
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm(@js(__('Are you sure you want to delete this user?')))" class="inline">@csrf @method('DELETE')<button type="submit" class="font-medium text-error-600">{{ __('Delete') }}</button></form>
                                @endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-gray-500">{{ __('No users found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages()) <div class="border-t border-gray-100 px-5 py-4">{{ $users->links() }}</div> @endif
    </div>
@endsection
